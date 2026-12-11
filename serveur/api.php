<?php
// Miftâh : API des comptes (pseudo + code secret), sauvegarde de la progression, classement de la semaine.
declare(strict_types=1);
// Le fichier de configuration est cherché d'abord hors du dossier public (plus sûr), puis à côté de ce fichier.
$cfgOut = dirname(__DIR__, 2) . '/miftah-config.php';
$cfgIn = __DIR__ . '/config.php';
if (!is_file($cfgOut) && !is_file($cfgIn)) { header('Content-Type: application/json; charset=utf-8'); http_response_code(503); echo '{"ok":false,"err":"Réglages absents"}'; exit; }
$cfg = require (is_file($cfgOut) ? $cfgOut : $cfgIn);
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if (in_array($origin, $cfg['origins'], true)) {
  header('Access-Control-Allow-Origin: ' . $origin);
  header('Vary: Origin');
  header('Access-Control-Allow-Headers: Content-Type, Authorization');
  header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
  header('Access-Control-Max-Age: 86400');
}
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') { http_response_code(204); exit; }

function out(array $d, int $c = 200): never { http_response_code($c); echo json_encode($d, JSON_UNESCAPED_UNICODE); exit; }
function fail(string $m, int $c = 400): never { out(['ok' => false, 'err' => $m], $c); }

try {
  $pdo = new PDO($cfg['dsn'], $cfg['user'], $cfg['pass'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
} catch (Throwable $e) { fail('Serveur indisponible', 503); }

// Première mise en route : crée les tables si elles n'existent pas encore (schema.sql)
try {
  if (!$pdo->query("SHOW TABLES LIKE 'mf_hits'")->fetch()) {
    $sql = preg_replace('/^--.*$/m', '', (string) file_get_contents(__DIR__ . '/schema.sql'));
    foreach (array_filter(array_map('trim', explode(';', $sql))) as $q) $pdo->exec($q);
  }
} catch (Throwable $e) { fail('Base de données non prête', 503); }

$a = $_GET['a'] ?? '';
$raw = file_get_contents('php://input', false, null, 0, 600000) ?: '';
$in = $raw !== '' ? (json_decode($raw, true) ?: []) : [];

// Limite d'appels par adresse IP (hachée, jamais stockée en clair)
function limit(PDO $pdo, string $k, int $max, int $win): void {
  $now = time();
  $h = hash('sha256', $k . '|' . ($_SERVER['REMOTE_ADDR'] ?? '') . '|' . intdiv($now, $win));
  if (random_int(1, 50) === 1) $pdo->prepare('DELETE FROM mf_hits WHERE exp < ?')->execute([$now]);
  $pdo->prepare('INSERT INTO mf_hits (h, n, exp) VALUES (?, 1, ?) ON DUPLICATE KEY UPDATE n = n + 1')->execute([$h, $now + $win]);
  $s = $pdo->prepare('SELECT n FROM mf_hits WHERE h = ?'); $s->execute([$h]);
  if ((int)$s->fetchColumn() > $max) fail('Trop de tentatives, réessaie plus tard', 429);
}
function week(): string { return gmdate('o') . '-W' . gmdate('W'); }
function newToken(PDO $pdo, int $uid): string {
  $t = bin2hex(random_bytes(32));
  $pdo->prepare('INSERT INTO mf_sessions (th, user_id) VALUES (?, ?)')->execute([hash('sha256', $t), $uid]);
  return $t;
}
function auth(PDO $pdo): array {
  $hd = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
  if (!preg_match('/^Bearer ([a-f0-9]{64})$/', $hd, $m)) fail('Non connecté', 401);
  $s = $pdo->prepare('SELECT u.id, u.pseudo FROM mf_sessions s JOIN mf_users u ON u.id = s.user_id WHERE s.th = ? AND s.created > (NOW() - INTERVAL 180 DAY)');
  $s->execute([hash('sha256', $m[1])]);
  $u = $s->fetch(); if (!$u) fail('Session expirée', 401);
  return $u;
}
function norm(string $p): string { return mb_strtolower(preg_replace('/[\s_\-.]+/u', '', $p)); }
const BAD = ['admin', 'moderateur', 'miftah', 'salope', 'connard', 'encule', 'enculé', 'nazi', 'hitler', 'fuck'];

switch ($a) {
case 'register': {
  limit($pdo, 'reg', 10, 3600);
  $p = trim((string)($in['pseudo'] ?? ''));
  if (!preg_match('/^[\p{L}\p{N}_ .\-]{3,20}$/u', $p)) fail('Pseudo : 3 à 20 lettres, chiffres, espace, point, tiret');
  $n = norm($p);
  foreach (BAD as $b) if (str_contains($n, $b)) fail('Ce pseudo n\'est pas accepté');
  $alpha = 'abcdefghjkmnpqrstuvwxyz23456789'; $code = '';
  for ($i = 0; $i < 12; $i++) $code .= $alpha[random_int(0, strlen($alpha) - 1)];
  try {
    $pdo->prepare('INSERT INTO mf_users (pseudo, pseudo_n, code_hash) VALUES (?, ?, ?)')->execute([$p, $n, password_hash($code, PASSWORD_DEFAULT)]);
  } catch (PDOException $e) { fail('Ce pseudo est déjà pris'); }
  $uid = (int)$pdo->lastInsertId();
  out(['ok' => true, 'pseudo' => $p, 'code' => $code, 'token' => newToken($pdo, $uid)]);
}
case 'login': {
  limit($pdo, 'login', 10, 900);
  $n = norm((string)($in['pseudo'] ?? '')); $code = strtolower(preg_replace('/[^a-z0-9]/i', '', (string)($in['code'] ?? '')));
  $s = $pdo->prepare('SELECT id, pseudo, code_hash FROM mf_users WHERE pseudo_n = ?'); $s->execute([$n]);
  $u = $s->fetch();
  if (!$u || !password_verify($code, $u['code_hash'])) fail('Pseudo ou code incorrect', 403);
  out(['ok' => true, 'pseudo' => $u['pseudo'], 'token' => newToken($pdo, (int)$u['id'])]);
}
case 'me': {
  $u = auth($pdo);
  $s = $pdo->prepare('SELECT state, updated FROM mf_progress WHERE user_id = ?'); $s->execute([$u['id']]);
  $r = $s->fetch();
  out(['ok' => true, 'pseudo' => $u['pseudo'], 'updated' => $r ? (int)$r['updated'] : 0, 'state' => $r ? json_decode($r['state'], true) : null]);
}
case 'save': {
  limit($pdo, 'save', 120, 3600);
  $u = auth($pdo);
  $st = $in['state'] ?? null; if (!is_array($st)) fail('Données manquantes');
  $js = json_encode($st, JSON_UNESCAPED_UNICODE); if (strlen($js) > 500000) fail('Données trop lourdes');
  $total = max(0, min((int)($in['total'] ?? 0), 10000000));
  $pdo->prepare('INSERT INTO mf_progress (user_id, state, total, updated) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE state = VALUES(state), total = GREATEST(total, VALUES(total)), updated = VALUES(updated)')
      ->execute([$u['id'], $js, $total, (int)(microtime(true) * 1000)]);
  $wk = week(); $wn = max(0, min((int)($in['week'] ?? 0), 25000));
  $pdo->prepare('INSERT INTO mf_points (user_id, wk, n) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE n = GREATEST(n, VALUES(n))')->execute([$u['id'], $wk, $wn]);
  out(['ok' => true]);
}
case 'board': {
  limit($pdo, 'board', 120, 3600);
  $all = ($_GET['scope'] ?? '') === 'all'; $wk = week();
  if ($all) {
    $s = $pdo->query('SELECT u.pseudo, g.total AS n, g.total AS t FROM mf_progress g JOIN mf_users u ON u.id = g.user_id WHERE g.total > 0 ORDER BY g.total DESC, u.id ASC LIMIT 100');
  } else {
    $s = $pdo->prepare('SELECT u.pseudo, p.n, COALESCE(g.total, 0) AS t FROM mf_points p JOIN mf_users u ON u.id = p.user_id LEFT JOIN mf_progress g ON g.user_id = p.user_id WHERE p.wk = ? AND p.n > 0 ORDER BY p.n DESC, u.id ASC LIMIT 100');
    $s->execute([$wk]);
  }
  $top = array_map(fn($r) => [$r['pseudo'], (int)$r['n'], (int)$r['t']], $s->fetchAll());
  $me = null;
  if (!empty($_SERVER['HTTP_AUTHORIZATION']) || !empty($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
    $u = auth($pdo);
    if ($all) {
      $q = $pdo->prepare('SELECT total FROM mf_progress WHERE user_id = ?'); $q->execute([$u['id']]); $n = (int)($q->fetchColumn() ?: 0);
      $r = $pdo->prepare('SELECT COUNT(*) FROM mf_progress WHERE total > ?'); $r->execute([$n]);
    } else {
      $q = $pdo->prepare('SELECT n FROM mf_points WHERE user_id = ? AND wk = ?'); $q->execute([$u['id'], $wk]); $n = (int)($q->fetchColumn() ?: 0);
      $r = $pdo->prepare('SELECT COUNT(*) FROM mf_points WHERE wk = ? AND n > ?'); $r->execute([$wk, $n]);
    }
    $me = ['pseudo' => $u['pseudo'], 'n' => $n, 'rank' => $n > 0 ? (int)$r->fetchColumn() + 1 : null];
  }
  if ($all) { $c = $pdo->query('SELECT COUNT(*) FROM mf_progress WHERE total > 0'); }
  else { $c = $pdo->prepare('SELECT COUNT(*) FROM mf_points WHERE wk = ? AND n > 0'); $c->execute([$wk]); }
  out(['ok' => true, 'scope' => $all ? 'all' : 'week', 'week' => $wk, 'count' => (int)$c->fetchColumn(), 'top' => $top, 'me' => $me]);
}
case 'logout': {
  $hd = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
  if (preg_match('/^Bearer ([a-f0-9]{64})$/', $hd, $m)) $pdo->prepare('DELETE FROM mf_sessions WHERE th = ?')->execute([hash('sha256', $m[1])]);
  out(['ok' => true]);
}
case 'delete': {
  $u = auth($pdo);
  $pdo->prepare('DELETE FROM mf_users WHERE id = ?')->execute([$u['id']]);
  out(['ok' => true]);
}
default: fail('Action inconnue', 404);
}
