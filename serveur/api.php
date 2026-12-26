<?php
// Miftâh : API des comptes (nom d'utilisateur + mot de passe), sauvegarde de la progression, classement de la semaine.
declare(strict_types=1);
// Le fichier de configuration est cherché d'abord hors du dossier public (plus sûr), puis à côté de ce fichier.
$cfgOut = dirname(__DIR__, 2) . '/miftah-config.php';
$cfgIn = __DIR__ . '/config.php';
if (!is_file($cfgOut) && !is_file($cfgIn)) { header('Content-Type: application/json; charset=utf-8'); http_response_code(503); echo '{"ok":false,"err":"Réglages absents"}'; exit; }
$cfg = require (is_file($cfgOut) ? $cfgOut : $cfgIn);
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex, nofollow');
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
// Mises à jour de la base (avatars, messages, réglages, activité, administration)
try {
  $pdo->exec("CREATE TABLE IF NOT EXISTS mf_config (k VARCHAR(40) PRIMARY KEY, v MEDIUMTEXT NOT NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
  $ver = (int)($pdo->query("SELECT v FROM mf_config WHERE k = 'schema'")->fetchColumn() ?: 1);
  if ($ver < 2) {
    $cols = array_column($pdo->query('SHOW COLUMNS FROM mf_users')->fetchAll(), 'Field');
    if (!in_array('av', $cols, true)) $pdo->exec("ALTER TABLE mf_users ADD av VARCHAR(12) NOT NULL DEFAULT ''");
    if (!in_array('hidden', $cols, true)) $pdo->exec('ALTER TABLE mf_users ADD hidden TINYINT NOT NULL DEFAULT 0');
    if (!in_array('seen', $cols, true)) $pdo->exec('ALTER TABLE mf_users ADD seen DATETIME NULL');
    $pdo->exec("CREATE TABLE IF NOT EXISTS mf_messages (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, user_id INT UNSIGNED NULL, pseudo VARCHAR(20) NOT NULL DEFAULT '', cat VARCHAR(10) NOT NULL, body TEXT NOT NULL, created DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, status VARCHAR(6) NOT NULL DEFAULT 'new', reply TEXT NULL, replied DATETIME NULL, INDEX (user_id), INDEX (status)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    $pdo->exec('CREATE TABLE IF NOT EXISTS mf_days (user_id INT UNSIGNED NOT NULL, d DATE NOT NULL, PRIMARY KEY (user_id, d), INDEX (d)) ENGINE=InnoDB');
    $pdo->exec('CREATE TABLE IF NOT EXISTS mf_adm (th CHAR(64) PRIMARY KEY, created DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB');
    $pdo->exec("REPLACE INTO mf_config (k, v) VALUES ('schema', '2')");
  }
  if ($ver < 3) {
    $cols = array_column($pdo->query('SHOW COLUMNS FROM mf_users')->fetchAll(), 'Field');
    if (!in_array('title', $cols, true)) $pdo->exec("ALTER TABLE mf_users ADD title VARCHAR(30) NOT NULL DEFAULT ''");
    $pdo->exec("CREATE TABLE IF NOT EXISTS mf_notes (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, user_id INT UNSIGNED NULL, title VARCHAR(80) NOT NULL, body TEXT NOT NULL, link VARCHAR(200) NOT NULL DEFAULT '', created DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, INDEX (user_id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    $pdo->exec("CREATE TABLE IF NOT EXISTS mf_push (eh CHAR(64) PRIMARY KEY, ep TEXT NOT NULL, p256dh VARCHAR(140) NOT NULL, auth VARCHAR(60) NOT NULL, user_id INT UNSIGNED NULL, created DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, INDEX (user_id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("REPLACE INTO mf_config (k, v) VALUES ('schema', '3')");
  }
  if ($ver < 4) {
    $cols = array_column($pdo->query('SHOW COLUMNS FROM mf_users')->fetchAll(), 'Field');
    if (!in_array('email', $cols, true)) $pdo->exec('ALTER TABLE mf_users ADD email VARCHAR(190) NULL, ADD UNIQUE KEY uq_email (email)');
    if (!in_array('email_ok', $cols, true)) $pdo->exec('ALTER TABLE mf_users ADD email_ok TINYINT NOT NULL DEFAULT 0');
    $pdo->exec("CREATE TABLE IF NOT EXISTS mf_codes (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, user_id INT UNSIGNED NOT NULL, kind VARCHAR(8) NOT NULL, email VARCHAR(190) NOT NULL, ch CHAR(64) NOT NULL, exp DATETIME NOT NULL, tries TINYINT NOT NULL DEFAULT 0, INDEX (user_id, kind)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("REPLACE INTO mf_config (k, v) VALUES ('schema', '4')");
  }
  if ($ver < 5) {
    $pdo->exec("CREATE TABLE IF NOT EXISTS mf_trend (wk CHAR(8) NOT NULL, kind CHAR(1) NOT NULL, item VARCHAR(60) NOT NULL, n INT UNSIGNED NOT NULL DEFAULT 0, PRIMARY KEY (wk, kind, item), INDEX (wk, kind, n)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("REPLACE INTO mf_config (k, v) VALUES ('schema', '5')");
  }
  if ($ver < 6) {
    $pdo->exec("CREATE TABLE IF NOT EXISTS mf_contests (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, title VARCHAR(120) NOT NULL, descr TEXT NOT NULL, surahs VARCHAR(500) NOT NULL DEFAULT '[]', opens DATETIME NOT NULL, closes DATETIME NOT NULL, status VARCHAR(8) NOT NULL DEFAULT 'draft', prize VARCHAR(300) NOT NULL DEFAULT '', maxsec INT UNSIGNED NOT NULL DEFAULT 900, results_at DATETIME NULL, created DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    $pdo->exec("CREATE TABLE IF NOT EXISTS mf_entries (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, contest_id INT UNSIGNED NOT NULL, user_id INT UNSIGNED NOT NULL, surah SMALLINT UNSIGNED NOT NULL, file VARCHAR(80) NOT NULL, mime VARCHAR(40) NOT NULL, size INT UNSIGNED NOT NULL, secs INT UNSIGNED NOT NULL DEFAULT 0, rnk SMALLINT UNSIGNED NULL, created DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, updated DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, UNIQUE KEY one_per_user (contest_id, user_id), INDEX (user_id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("CREATE TABLE IF NOT EXISTS mf_jury (contest_id INT UNSIGNED NOT NULL, user_id INT UNSIGNED NOT NULL, PRIMARY KEY (contest_id, user_id), INDEX (user_id)) ENGINE=InnoDB");
    $pdo->exec("CREATE TABLE IF NOT EXISTS mf_scores (entry_id INT UNSIGNED NOT NULL, judge INT UNSIGNED NOT NULL, m TINYINT UNSIGNED NOT NULL, t TINYINT UNSIGNED NOT NULL, p TINYINT UNSIGNED NOT NULL, f TINYINT UNSIGNED NOT NULL, note TEXT NULL, updated DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, PRIMARY KEY (entry_id, judge)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    $pdo->exec("REPLACE INTO mf_config (k, v) VALUES ('schema', '6')");
  }
  if ($ver < 7) {
    $cols = array_column($pdo->query('SHOW COLUMNS FROM mf_entries')->fetchAll(), 'Field');
    if (!in_array('code', $cols, true)) $pdo->exec("ALTER TABLE mf_entries ADD code VARCHAR(8) NOT NULL DEFAULT ''");
    $pdo->exec("REPLACE INTO mf_config (k, v) VALUES ('schema', '7')");
  }
  if ($ver < 8) {
    $cols = array_column($pdo->query('SHOW COLUMNS FROM mf_entries')->fetchAll(), 'Field');
    if (!in_array('consent', $cols, true)) $pdo->exec("ALTER TABLE mf_entries ADD consent VARCHAR(10) NOT NULL DEFAULT ''");
    $pdo->exec("REPLACE INTO mf_config (k, v) VALUES ('schema', '8')");
  }
  if ($ver < 9) {
    $pdo->exec("CREATE TABLE IF NOT EXISTS mf_pray (eh CHAR(64) PRIMARY KEY, ep TEXT NOT NULL, p256dh VARCHAR(140) NOT NULL, auth VARCHAR(60) NOT NULL, lat DOUBLE NOT NULL, lng DOUBLE NOT NULL, m VARCHAR(8) NOT NULL DEFAULT 'uoif', asr TINYINT NOT NULL DEFAULT 1, off VARCHAR(200) NOT NULL DEFAULT '{}', which VARCHAR(80) NOT NULL DEFAULT '{}', tz VARCHAR(64) NOT NULL DEFAULT 'Europe/Paris', city VARCHAR(80) NOT NULL DEFAULT '', last VARCHAR(40) NOT NULL DEFAULT '', updated DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("REPLACE INTO mf_config (k, v) VALUES ('schema', '9')");
  }
  if ($ver < 10) {
    $pdo->exec("CREATE TABLE IF NOT EXISTS mf_visits (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, dev CHAR(16) NOT NULL, t0 DATETIME NOT NULL, t1 DATETIME NOT NULL, dur INT UNSIGNED NOT NULL DEFAULT 0, pages VARCHAR(600) NOT NULL DEFAULT '', src VARCHAR(24) NOT NULL DEFAULT '', mode TINYINT NOT NULL DEFAULT 0, os VARCHAR(16) NOT NULL DEFAULT '', br VARCHAR(16) NOT NULL DEFAULT '', tz VARCHAR(40) NOT NULL DEFAULT '', lang VARCHAR(8) NOT NULL DEFAULT '', scr VARCHAR(12) NOT NULL DEFAULT '', INDEX (dev, t1), INDEX (t0), INDEX (t1)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("REPLACE INTO mf_config (k, v) VALUES ('schema', '10')");
  }
  if ($ver < 11) {
    try { $pdo->exec("ALTER TABLE mf_sessions ADD COLUMN exp DATETIME NULL"); } catch (Throwable $e) {}
    $pdo->exec("REPLACE INTO mf_config (k, v) VALUES ('schema', '11')");
  }
  if ($ver < 12) {
    // Mélodie, sourate entière : la meilleure récitation de chaque sourate, privée, liée au compte
    $pdo->exec("CREATE TABLE IF NOT EXISTS mf_recs (user_id INT UNSIGNED NOT NULL, surah SMALLINT UNSIGNED NOT NULL, sc TINYINT UNSIGNED NOT NULL, meta MEDIUMTEXT NOT NULL, file VARCHAR(80) NOT NULL, mime VARCHAR(40) NOT NULL, size INT UNSIGNED NOT NULL, updated BIGINT UNSIGNED NOT NULL, PRIMARY KEY (user_id, surah), FOREIGN KEY (user_id) REFERENCES mf_users(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("REPLACE INTO mf_config (k, v) VALUES ('schema', '12')");
  }
  if ($ver < 13) {
    // Nouvelles par e-mail : accord explicite (RGPD), date et origine de l'accord, jeton de désinscription en un clic ; journal des envois
    $cols = array_column($pdo->query('SHOW COLUMNS FROM mf_users')->fetchAll(), 'Field');
    if (!in_array('news', $cols, true)) $pdo->exec("ALTER TABLE mf_users ADD news TINYINT NOT NULL DEFAULT 0, ADD news_at DATETIME NULL, ADD news_src VARCHAR(20) NOT NULL DEFAULT '', ADD utok CHAR(32) NULL, ADD UNIQUE KEY uq_utok (utok)");
    $pdo->exec("CREATE TABLE IF NOT EXISTS mf_sendlog (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, created DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, target VARCHAR(40) NOT NULL, title VARCHAR(120) NOT NULL, chans VARCHAR(40) NOT NULL, n_push INT UNSIGNED NOT NULL DEFAULT 0, n_mail INT UNSIGNED NOT NULL DEFAULT 0, n_fail INT UNSIGNED NOT NULL DEFAULT 0) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    $pdo->exec("REPLACE INTO mf_config (k, v) VALUES ('schema', '13')");
  }
  if ($ver < 14) {
    // Inscription par numéro de mobile, confirmé par un code SMS envoyé depuis le téléphone relais de Miftâh
    $cols = array_column($pdo->query('SHOW COLUMNS FROM mf_users')->fetchAll(), 'Field');
    if (!in_array('phone', $cols, true)) $pdo->exec("ALTER TABLE mf_users ADD phone VARCHAR(16) NULL, ADD phone_ok TINYINT NOT NULL DEFAULT 0, ADD UNIQUE KEY uq_phone (phone)");
    $pdo->exec("CREATE TABLE IF NOT EXISTS mf_smslog (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, phone VARCHAR(16) NOT NULL, kind VARCHAR(8) NOT NULL, ok TINYINT NOT NULL DEFAULT 0, created DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, INDEX (phone, created), INDEX (created)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("REPLACE INTO mf_config (k, v) VALUES ('schema', '14')");
  }
} catch (Throwable $e) { fail('Mise à jour de la base impossible', 503); }

$a = PHP_SAPI === 'cli' ? (($argv[1] ?? '') === 'cron' ? 'pray_cron' : '') : ($_GET['a'] ?? '');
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
function newToken(PDO $pdo, int $uid, bool $rem = true): string {
  // « Se souvenir de moi » : session de 30 jours ; sinon 24 heures (et fermée par l'appli à la fermeture)
  $t = bin2hex(random_bytes(32));
  $pdo->prepare('INSERT INTO mf_sessions (th, user_id, exp) VALUES (?, ?, ?)')->execute([hash('sha256', $t), $uid, gmdate('Y-m-d H:i:s', time() + ($rem ? 30 * 86400 : 86400))]);
  return $t;
}
function auth(PDO $pdo): array {
  $hd = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
  if (!preg_match('/^Bearer ([a-f0-9]{64})$/', $hd, $m)) fail('Non connecté', 401);
  $s = $pdo->prepare('SELECT u.id, u.pseudo FROM mf_sessions s JOIN mf_users u ON u.id = s.user_id WHERE s.th = ? AND s.created > (NOW() - INTERVAL 180 DAY) AND (s.exp IS NULL OR s.exp > UTC_TIMESTAMP())');
  $s->execute([hash('sha256', $m[1])]);
  $u = $s->fetch(); if (!$u) fail('Session expirée', 401);
  return $u;
}
function norm(string $p): string { return mb_strtolower(preg_replace('/[\s_\-.]+/u', '', $p)); }
const BAD = ['admin', 'moderateur', 'miftah', 'salope', 'connard', 'encule', 'enculé', 'nazi', 'hitler', 'fuck'];

function cfgGet(PDO $pdo, string $k, $def = null) { $s = $pdo->prepare('SELECT v FROM mf_config WHERE k = ?'); $s->execute([$k]); $v = $s->fetchColumn(); return $v === false ? $def : json_decode((string)$v, true); }
function cfgSet(PDO $pdo, string $k, $v): void { $pdo->prepare('REPLACE INTO mf_config (k, v) VALUES (?, ?)')->execute([$k, json_encode($v, JSON_UNESCAPED_UNICODE)]); }
function optUser(PDO $pdo): ?array { $hd = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? ''; if (!preg_match('/^Bearer ([a-f0-9]{64})$/', $hd)) return null; return auth($pdo); }
function admAuth(PDO $pdo): void {
  $hd = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
  if (!preg_match('/^Admin ([a-f0-9]{64})$/', $hd, $m)) fail('Administrateur non connecté', 401);
  $s = $pdo->prepare('SELECT 1 FROM mf_adm WHERE th = ? AND created > (NOW() - INTERVAL 30 DAY)'); $s->execute([hash('sha256', $m[1])]);
  if (!$s->fetchColumn()) fail('Session administrateur expirée', 401);
}
function admToken(PDO $pdo): string { $t = bin2hex(random_bytes(32)); $pdo->prepare('INSERT INTO mf_adm (th) VALUES (?)')->execute([hash('sha256', $t)]); return $t; }
// Résumé d'une progression : diplômes d'arabe, sourates récitées par cœur, badges, jours d'activité
function summ(?string $js): array {
  $st = $js ? json_decode($js, true) : null; if (!is_array($st)) return ['lv' => [], 'rc' => [], 'bd' => 0, 'days' => 0, 'pts' => 0, 'hr' => 0, 'tj' => 0, 'gr' => 0];
  $lv = []; foreach (($st['lvl'] ?? []) as $k => $x) if (is_array($x) && in_array($x['how'] ?? '', ['exam', 'eq'], true)) $lv[] = (string)$k;
  $rc = array_map('intval', array_keys(is_array($st['rcd'] ?? null) ? $st['rcd'] : []));
  $les = fn(string $p) => count(array_filter(array_keys((array)($st['les'] ?? [])), fn($k) => str_starts_with((string)$k, $p . '-') && (($st['les'][$k]['b'] ?? 0) > 0)));
  return ['lv' => $lv, 'rc' => $rc, 'bd' => count((array)($st['bd'] ?? [])), 'days' => count((array)($st['days'] ?? [])), 'pts' => (int)($st['pt']['t'] ?? 0), 'hr' => count((array)($st['hread'] ?? [])), 'tj' => $les('tj'), 'gr' => $les('gr')];
}
// ---------- Notifications push (Web Push, chiffrement RFC 8291, signature VAPID), sans bibliothèque externe
function b64u(string $s): string { return rtrim(strtr(base64_encode($s), '+/', '-_'), '='); }
function b64ud(string $s): string { return (string)base64_decode(strtr($s, '-_', '+/') . str_repeat('=', (4 - strlen($s) % 4) % 4)); }
function ecRaw(array $d): string { return "\x04" . str_pad($d['ec']['x'], 32, "\0", STR_PAD_LEFT) . str_pad($d['ec']['y'], 32, "\0", STR_PAD_LEFT); }
function vapid(PDO $pdo): array {
  $v = cfgGet($pdo, 'vapid');
  if (!$v) { $k = openssl_pkey_new(['curve_name' => 'prime256v1', 'private_key_type' => OPENSSL_KEYTYPE_EC]); openssl_pkey_export($k, $pem); $v = ['pem' => $pem, 'pub' => b64u(ecRaw(openssl_pkey_get_details($k)))]; cfgSet($pdo, 'vapid', $v); }
  return $v;
}
function derRaw(string $der): string {
  $o = 2; $lr = ord($der[$o + 1]); $r = substr($der, $o + 2, $lr); $o += 2 + $lr; $ls = ord($der[$o + 1]); $sv = substr($der, $o + 2, $ls);
  return str_pad(ltrim($r, "\0"), 32, "\0", STR_PAD_LEFT) . str_pad(ltrim($sv, "\0"), 32, "\0", STR_PAD_LEFT);
}
function vapidJwt(array $v, string $aud): string {
  $h = b64u('{"typ":"JWT","alg":"ES256"}'); $c = b64u(json_encode(['aud' => $aud, 'exp' => time() + 12 * 3600, 'sub' => 'https://miftahcoran.fr/']));
  openssl_sign("$h.$c", $sig, $v['pem'], OPENSSL_ALGO_SHA256); return "$h.$c." . b64u(derRaw($sig));
}
function rawPem(string $raw): string { return "-----BEGIN PUBLIC KEY-----\n" . chunk_split(base64_encode(hex2bin('3059301306072a8648ce3d020106082a8648ce3d030107034200') . $raw), 64, "\n") . "-----END PUBLIC KEY-----\n"; }
function wpEncrypt(string $payload, string $p256dh, string $auth): string {
  $ua = b64ud($p256dh); $as = b64ud($auth);
  $loc = openssl_pkey_new(['curve_name' => 'prime256v1', 'private_key_type' => OPENSSL_KEYTYPE_EC]); $lp = ecRaw(openssl_pkey_get_details($loc));
  $sh = openssl_pkey_derive(openssl_pkey_get_public(rawPem($ua)), $loc, 32);
  $ikm = hash_hkdf('sha256', $sh, 32, "WebPush: info\0" . $ua . $lp, $as);
  $salt = random_bytes(16);
  $cek = hash_hkdf('sha256', $ikm, 16, "Content-Encoding: aes128gcm\0", $salt);
  $nonce = hash_hkdf('sha256', $ikm, 12, "Content-Encoding: nonce\0", $salt);
  $ct = openssl_encrypt($payload . "\x02", 'aes-128-gcm', $cek, OPENSSL_RAW_DATA, $nonce, $tag);
  return $salt . pack('N', 4096) . chr(65) . $lp . $ct . $tag;
}
const PUSHHOSTS = '~^https://([a-z0-9-]+\.)*(fcm\.googleapis\.com|push\.services\.mozilla\.com|push\.apple\.com|notify\.windows\.com|android\.googleapis\.com)/~i';
function pushOne(array $v, array $sub, string $payload, int $ttl = 86400, string $urg = 'normal'): int {
  $u = parse_url($sub['ep']); $aud = $u['scheme'] . '://' . $u['host'];
  $ch = curl_init($sub['ep']);
  curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_POSTFIELDS => wpEncrypt($payload, $sub['p256dh'], $sub['auth']), CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 10,
    CURLOPT_HTTPHEADER => ['Content-Type: application/octet-stream', 'Content-Encoding: aes128gcm', 'TTL: ' . $ttl, 'Urgency: ' . $urg, 'Authorization: vapid t=' . vapidJwt($v, $aud) . ', k=' . $v['pub']]]);
  curl_exec($ch); $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE); curl_close($ch); return $code;
}
// Notification à l'administrateur (nouveau compte…) sur les téléphones qu'il a inscrits dans Réglages
function admNotify(PDO $pdo, string $title, string $body, string $url = './#users'): void {
  try {
    $subs = cfgGet($pdo, 'admpush', []); if (!$subs) return;
    $v = vapid($pdo); $keep = [];
    $payload = json_encode(['title' => $title, 'body' => $body, 'url' => $url, 'tag' => 'adm' . time()], JSON_UNESCAPED_UNICODE);
    foreach ($subs as $s) { if (!preg_match(PUSHHOSTS, $s['ep'] ?? '')) continue; $code = pushOne($v, $s, $payload, 86400, 'high'); if ($code === 404 || $code === 410) continue; $keep[] = $s; }
    if (count($keep) !== count($subs)) cfgSet($pdo, 'admpush', $keep);
  } catch (Throwable $e) { /* une notification ratée ne doit jamais bloquer une inscription */ }
}
// ---------- Heures de prière (même calcul astronomique que l'appli, voir PT dans index.html)
const PRM = ['uoif' => [12, 12], 'mwl' => [18, 17], 'isna' => [15, 15]];
function prTimes(int $y, int $mo, int $d, float $lat, float $lng, array $o, DateTimeZone $tz): array {
  $r = M_PI / 180; $sin = fn($x) => sin($x * $r); $cos = fn($x) => cos($x * $r); $tan = fn($x) => tan($x * $r);
  $asin = fn($x) => asin($x) / $r; $acos = fn($x) => acos($x) / $r; $atan2 = fn($y2, $x) => atan2($y2, $x) / $r; $acot = fn($x) => atan(1 / $x) / $r;
  $fix = function ($a, $b) { $a = $a - $b * floor($a / $b); return $a < 0 ? $a + $b : $a; }; $fh = fn($a) => $fix($a, 24);
  $yy = $y; $mm = $mo; if ($mm <= 2) { $yy -= 1; $mm += 12; } $A = floor($yy / 100); $B = 2 - $A + floor($A / 4);
  $jd = floor(365.25 * ($yy + 4716)) + floor(30.6001 * ($mm + 1)) + $d + $B - 1524.5 - $lng / (15 * 24);
  $noon = new DateTime(sprintf('%04d-%02d-%02d 12:00:00', $y, $mo, $d), $tz); $tzh = $tz->getOffset($noon) / 3600;
  $sun = function ($j) use ($fix, $fh, $sin, $cos, $asin, $atan2) { $D = $j - 2451545; $g = $fix(357.529 + .98560028 * $D, 360); $q = $fix(280.459 + .98564736 * $D, 360); $L = $fix($q + 1.915 * $sin($g) + .02 * $sin(2 * $g), 360); $e = 23.439 - .00000036 * $D; $RA = $atan2($cos($e) * $sin($L), $cos($L)) / 15; return ['decl' => $asin($sin($e) * $sin($L)), 'eqt' => $q / 15 - $fh($RA)]; };
  $mid = fn($t) => $fh(12 - $sun($jd + $t)['eqt']);
  $ang = function ($a, $t, $ccw = false) use ($sun, $jd, $mid, $sin, $cos, $acos, $lat) { $dd = $sun($jd + $t)['decl']; $n = $mid($t); $x = (-$sin($a) - $sin($dd) * $sin($lat)) / ($cos($dd) * $cos($lat)); $T = ($x < -1 || $x > 1) ? NAN : $acos($x) / 15; return $n + ($ccw ? -$T : $T); };
  $asr = function ($f, $t) use ($sun, $jd, $ang, $acot, $tan, $lat) { $dd = $sun($jd + $t)['decl']; return $ang(-$acot($f + $tan(abs($lat - $dd))), $t); };
  $T = ['fajr' => 5, 'sunrise' => 6, 'dhuhr' => 12, 'asr' => 13, 'maghrib' => 18, 'isha' => 18];
  for ($k = 0; $k < 2; $k++) { $p = array_map(fn($b) => $b / 24, $T);
    $T = ['fajr' => $ang($o['fajr'], $p['fajr'], true), 'sunrise' => $ang(.833, $p['sunrise'], true), 'dhuhr' => $mid($p['dhuhr']), 'asr' => $asr($o['asr'], $p['asr']), 'maghrib' => $ang(.833, $p['maghrib']), 'isha' => $ang($o['isha'], $p['isha'])]; }
  $night = 24 - ($T['maghrib'] - $T['sunrise']);
  $pf = $o['fajr'] / 60 * $night; if (is_nan($T['fajr']) || $T['sunrise'] - $T['fajr'] > $pf) $T['fajr'] = $T['sunrise'] - $pf;
  $pi = $o['isha'] / 60 * $night; if (is_nan($T['isha']) || $T['isha'] - $T['maghrib'] > $pi) $T['isha'] = $T['maghrib'] + $pi;
  $out = [];
  foreach ($T as $k => $h) { $h = $h + $tzh - $lng / 15 + ((int)($o['off'][$k] ?? 0)) / 60; $mn = (int)round($fh($h) * 60) % 1440; $out[$k] = (new DateTime(sprintf('%04d-%02d-%02d', $y, $mo, $d), $tz))->setTime(intdiv($mn, 60), $mn % 60)->getTimestamp(); }
  return $out;
}
const PRN = ['fajr' => 'Fajr', 'dhuhr' => 'Dhuhr', 'asr' => 'Asr', 'maghrib' => 'Maghrib', 'isha' => 'Isha'];
// ---------- E-mails (codes de confirmation, mot de passe oublié) : SMTP Hostinger si réglé, sinon mail() de PHP
function emailN(string $e): string { return mb_strtolower(trim($e)); }
function emailOk(string $e): bool { return strlen($e) <= 190 && (bool)filter_var($e, FILTER_VALIDATE_EMAIL); }
function emailMask(string $e): string { [$a, $d] = array_pad(explode('@', $e, 2), 2, ''); return mb_substr($a, 0, 2) . str_repeat('•', max(1, mb_strlen($a) - 2)) . '@' . $d; }
function mimeH(string $s): string { return '=?UTF-8?B?' . base64_encode($s) . '?='; }
function mailBuild(string $from, string $to, string $subj, string $text, string $html, string $b, string $xh = ''): string {
  return "From: " . mimeH('Miftâh') . " <$from>\r\nTo: <$to>\r\nSubject: " . mimeH($subj) . "\r\n" . $xh . "Date: " . date('r') . "\r\nMessage-ID: <" . bin2hex(random_bytes(12)) . "@miftahcoran.fr>\r\nMIME-Version: 1.0\r\nContent-Type: multipart/alternative; boundary=\"$b\"\r\n\r\n"
    . "--$b\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n" . chunk_split(base64_encode($text)) . "--$b\r\nContent-Type: text/html; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n" . chunk_split(base64_encode($html)) . "--$b--\r\n";
}
function smtpSend(array $c, string $to, string $subj, string $text, string $html, string $xh = ''): bool {
  $port = (int)($c['port'] ?? 465); $fp = @stream_socket_client(($port === 465 ? 'ssl://' : 'tcp://') . $c['host'] . ':' . $port, $en, $es, 15); if (!$fp) return false;
  stream_set_timeout($fp, 15);
  $rd = function () use ($fp) { $d = ''; while (($l = fgets($fp, 1024)) !== false) { $d .= $l; if (strlen($l) < 4 || $l[3] === ' ') break; } return $d; };
  $cmd = function (string $x, int $ok) use ($fp, $rd) { fwrite($fp, $x . "\r\n"); return (int)substr($rd(), 0, 3) === $ok; };
  $rd(); $ok = $cmd('EHLO miftahcoran.fr', 250) && $cmd('AUTH LOGIN', 334) && $cmd(base64_encode($c['user']), 334) && $cmd(base64_encode($c['pass']), 235)
    && $cmd('MAIL FROM:<' . $c['user'] . '>', 250) && $cmd('RCPT TO:<' . $to . '>', 250) && $cmd('DATA', 354);
  if ($ok) { $m = mailBuild($c['user'], $to, $subj, $text, $html, 'b' . bin2hex(random_bytes(8)), $xh); $m = preg_replace('/^\./m', '..', $m); fwrite($fp, $m . "\r\n.\r\n"); $ok = (int)substr($rd(), 0, 3) === 250; $cmd('QUIT', 221); }
  fclose($fp); return $ok;
}
function sendMail(PDO $pdo, string $to, string $subj, string $text, string $html, string $xh = ''): bool {
  $c = cfgGet($pdo, 'smtp'); if ($c && !empty($c['host']) && !empty($c['user']) && !empty($c['pass'])) return smtpSend($c, $to, $subj, $text, $html, $xh);
  $b = 'b' . bin2hex(random_bytes(8)); $full = mailBuild('no-reply@miftahcoran.fr', $to, $subj, $text, $html, $b, $xh);
  [$hd, $body] = explode("\r\n\r\n", $full, 2); $hd = preg_replace('/^(To|Subject):.*\r\n/m', '', $hd);
  return @mail($to, mimeH($subj), $body, $hd, '-fno-reply@miftahcoran.fr');
}
function codeMail(string $code, string $why): array {
  $t = "Assalâmou ʿalaykoum,\n\nVoici ton code Miftâh pour $why : $code\n\nIl est valable 30 minutes. Si tu n'as rien demandé, ignore ce message.\n\nMiftâh, la clé du Coran\nhttps://miftahcoran.fr";
  $h = '<div style="font-family:Arial,sans-serif;max-width:480px;margin:auto;padding:24px;color:#141a2e"><p style="font-size:20px;font-weight:bold;color:#1d2a5c;margin:0 0 16px">Miftâh · la clé du Coran</p><p>Assalâmou ʿalaykoum,</p><p>Voici ton code pour ' . htmlspecialchars($why) . ' :</p><p style="font-size:34px;font-weight:bold;letter-spacing:8px;text-align:center;background:#f6efe0;border:2px solid #c99a2e;border-radius:12px;padding:14px">' . $code . '</p><p style="color:#6b7190;font-size:14px">Il est valable 30 minutes. Si tu n\'as rien demandé, ignore ce message.</p><p style="color:#6b7190;font-size:13px"><a href="https://miftahcoran.fr" style="color:#1d2a5c">miftahcoran.fr</a></p></div>';
  return [$t, $h];
}
// ---------- Messages de l'équipe : variables, mise en page de l'e-mail (logo en tête), désinscription en un clic
const SITE = 'https://miftahcoran.fr';
function fillVars(string $s, ?string $pseudo): string {
  if ($pseudo === null || $pseudo === '') { $s = preg_replace('/[ \t]*\{pseudo\}/u', '', $s); return preg_replace('/^[ ,]+/u', '', $s); }
  return str_replace('{pseudo}', $pseudo, $s);
}
function utok(PDO $pdo, int $uid): string {
  $s = $pdo->prepare('SELECT utok FROM mf_users WHERE id = ?'); $s->execute([$uid]); $t = (string)$s->fetchColumn();
  if (!preg_match('/^[a-f0-9]{32}$/', $t)) { $t = bin2hex(random_bytes(16)); $pdo->prepare('UPDATE mf_users SET utok = ? WHERE id = ?')->execute([$t, $uid]); }
  return $t;
}
function linkAbs(string $l): string { return $l === '' ? SITE . '/' : ($l[0] === '#' ? SITE . '/' . $l : $l); }
// $why : 'news' (la personne a accepté les nouvelles) ou 'service' (message lié à son compte ou à sa demande)
function teamMail(string $title, string $body, string $link, string $tok, string $why, string $since = ''): array {
  $e = fn($x) => htmlspecialchars($x, ENT_QUOTES, 'UTF-8');
  $unsub = SITE . '/serveur/api.php?a=unsub&t=' . $tok;
  $paras = array_values(array_filter(array_map('trim', preg_split('/\n\s*\n/u', $body)), 'strlen'));
  $ph = implode('', array_map(fn($p) => '<p style="margin:0 0 14px;font-size:16px;line-height:1.55;color:#141a2e">' . nl2br($e($p)) . '</p>', $paras));
  $btn = $link !== '' ? '<p style="margin:22px 0 6px;text-align:center"><a href="' . $e(linkAbs($link)) . '" style="display:inline-block;background:#1d2a5c;color:#ffffff;text-decoration:none;font-weight:bold;font-size:16px;padding:13px 26px;border-radius:999px">Ouvrir dans Miftâh</a></p>' : '';
  $whyT = $why === 'news' ? 'Tu reçois ce message parce que tu as accepté les nouvelles de Miftâh par e-mail' . ($since !== '' ? ' (le ' . $since . ')' : '') . '.' : 'Tu reçois ce message parce qu\'il concerne ton compte Miftâh ou une demande que tu nous as envoyée.';
  $unT = $why === 'news' ? 'Ne plus recevoir les nouvelles' : 'Ne jamais recevoir les nouvelles par e-mail';
  $h = '<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>' . $e($title) . '</title></head><body style="margin:0;background:#f4efe3;padding:0">'
    . '<div style="display:none;max-height:0;overflow:hidden">' . $e(mb_substr(preg_replace('/\s+/u', ' ', $body), 0, 110)) . '</div>'
    . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4efe3"><tr><td align="center" style="padding:20px 10px">'
    . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;background:#ffffff;border-radius:18px;overflow:hidden;font-family:Arial,Helvetica,sans-serif">'
    . '<tr><td style="background:#1d2a5c;padding:20px 24px" align="left"><table role="presentation" cellpadding="0" cellspacing="0"><tr><td><img src="' . SITE . '/icon-192.png" width="52" height="52" alt="" style="display:block;border-radius:12px;border:0"></td><td style="padding-left:14px"><div style="color:#e8c46a;font-size:22px;font-weight:bold">Miftâh</div><div style="color:#c9cfe6;font-size:13px">la clé du Coran</div></td></tr></table></td></tr>'
    . '<tr><td style="height:4px;background:#c99a2e;font-size:0;line-height:0">&nbsp;</td></tr>'
    . '<tr><td style="padding:26px 26px 8px"><h1 style="margin:0 0 16px;font-size:22px;line-height:1.3;color:#1d2a5c">' . $e($title) . '</h1>' . $ph . $btn
    . '<p style="margin:22px 0 4px;font-size:16px;color:#141a2e">L\'équipe Miftâh</p><p style="margin:0 0 18px;font-size:14px"><a href="' . SITE . '" style="color:#a87d1f">miftahcoran.fr</a> · gratuit, et ça le restera</p></td></tr>'
    . '<tr><td style="background:#f8f5ee;padding:16px 26px;font-size:12px;line-height:1.5;color:#6b7190">' . $e($whyT) . '<br><a href="' . $e($unsub) . '" style="color:#6b7190">' . $unT . '</a> · <a href="' . SITE . '/confidentialite.html" style="color:#6b7190">Confidentialité</a><br>Miftâh, appli gratuite pour apprendre l\'arabe du Coran, miftahcoran.fr</td></tr>'
    . '</table></td></tr></table></body></html>';
  $t = $title . "\n\n" . $body . "\n\n" . ($link !== '' ? 'Ouvrir dans Miftâh : ' . linkAbs($link) . "\n\n" : '') . "L'équipe Miftâh\n" . SITE . "\n\n--\n" . $whyT . "\n" . $unT . ' : ' . $unsub;
  $xh = "List-Unsubscribe: <$unsub>\r\nList-Unsubscribe-Post: List-Unsubscribe=One-Click\r\n";
  return [$t, $h, $xh];
}
// ---------- SMS : numéro de mobile, envoi par le téléphone relais (appli SMS Gate sur un Android avec la carte SIM de Miftâh)
function phoneN(string $p): string {
  $d = preg_replace('/[^\d+]/', '', $p);
  if (str_starts_with($d, '00')) $d = '+' . substr($d, 2);
  if (preg_match('/^0[1-9]\d{8}$/', $d)) $d = '+33' . substr($d, 1);
  return preg_match('/^\+[1-9]\d{7,14}$/', $d) ? $d : '';
}
function phoneOk(PDO $pdo, string $p): bool {
  // Par défaut : mobiles français (06, 07) seulement, car le forfait du téléphone relais ne couvre en général que la France
  $c = cfgGet($pdo, 'sms', []); $pre = $c['pre'] ?? ['+336', '+337'];
  foreach ($pre as $x) if ($x !== '' && str_starts_with($p, $x)) return true;
  return false;
}
function phoneMask(string $p): string { return strlen($p) < 6 ? $p : substr($p, 0, 4) . str_repeat('•', max(1, strlen($p) - 6)) . substr($p, -2); }
function smsReady(PDO $pdo): bool { $c = cfgGet($pdo, 'sms', []); return !empty($c['on']) && !empty($c['user']) && !empty($c['pass']); }
function smsSend(PDO $pdo, string $to, string $text, string $kind): bool {
  $c = cfgGet($pdo, 'sms', []); if (!smsReady($pdo)) return false;
  // Garde-fous pour ne pas épuiser ni faire couper la ligne : 3 SMS par numéro et par heure, plafond par jour
  $q = $pdo->prepare('SELECT COUNT(*) FROM mf_smslog WHERE phone = ? AND created > NOW() - INTERVAL 1 HOUR'); $q->execute([$to]); if ((int)$q->fetchColumn() >= 3) fail('Trop de SMS pour ce numéro : réessaie dans une heure', 429);
  $day = (int)$pdo->query('SELECT COUNT(*) FROM mf_smslog WHERE created > CURDATE()')->fetchColumn(); if ($day >= (int)($c['max'] ?? 100)) fail('Les SMS sont en pause pour aujourd\'hui : réessaie demain', 503);
  $base = rtrim((string)($c['url'] ?? '') ?: 'https://api.sms-gate.app/3rdparty/v1', '/');
  $body = json_encode(['textMessage' => ['text' => $text], 'phoneNumbers' => [$to], 'ttl' => 1800], JSON_UNESCAPED_UNICODE); $ok = false;
  foreach (['/messages', '/message'] as $path) {
    $ch = curl_init($base . $path);
    curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_POSTFIELDS => $body, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 15, CURLOPT_USERPWD => $c['user'] . ':' . $c['pass'], CURLOPT_HTTPHEADER => ['Content-Type: application/json']]);
    curl_exec($ch); $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE); curl_close($ch);
    if ($code >= 200 && $code < 300) { $ok = true; break; } if ($code !== 404) break;
  }
  $pdo->prepare('INSERT INTO mf_smslog (phone, kind, ok) VALUES (?, ?, ?)')->execute([$to, $kind, $ok ? 1 : 0]);
  return $ok;
}
// Le code part par SMS si la cible est un numéro (« tel:+33... » dans mf_codes), sinon par e-mail
function newSmsCode(PDO $pdo, int $uid, string $kind, string $phone): bool {
  $pdo->prepare('DELETE FROM mf_codes WHERE user_id = ? AND kind = ?')->execute([$uid, $kind]);
  $code = (string)random_int(100000, 999999);
  $pdo->prepare('INSERT INTO mf_codes (user_id, kind, email, ch, exp) VALUES (?, ?, ?, ?, NOW() + INTERVAL 30 MINUTE)')->execute([$uid, $kind, 'tel:' . $phone, hash('sha256', $uid . ':' . $code)]);
  return smsSend($pdo, $phone, "Miftâh : ton code est $code. Il expire dans 30 minutes. Ne le donne à personne.\n\n@miftahcoran.fr #$code", $kind);
}
function regOpts(PDO $pdo): array { $sms = smsReady($pdo); $c = cfgGet($pdo, 'sms', []); return ['sms' => $sms, 'mail' => !$sms || !empty($c['mailBackup'])]; }
function newCode(PDO $pdo, int $uid, string $kind, string $email, string $why): bool {
  $pdo->prepare('DELETE FROM mf_codes WHERE user_id = ? AND kind = ?')->execute([$uid, $kind]);
  $code = (string)random_int(100000, 999999);
  $pdo->prepare('INSERT INTO mf_codes (user_id, kind, email, ch, exp) VALUES (?, ?, ?, ?, NOW() + INTERVAL 30 MINUTE)')->execute([$uid, $kind, $email, hash('sha256', $uid . ':' . $code)]);
  [$t, $h] = codeMail($code, $why); return sendMail($pdo, $email, 'Ton code Miftâh : ' . $code, $t, $h);
}
function useCode(PDO $pdo, int $uid, string $kind, string $code): ?string {
  $s = $pdo->prepare('SELECT id, email, ch, tries FROM mf_codes WHERE user_id = ? AND kind = ? AND exp > NOW()'); $s->execute([$uid, $kind]); $r = $s->fetch();
  if (!$r) fail('Code expiré : demande un nouveau code');
  if ((int)$r['tries'] >= 5) fail('Trop d\'essais : demande un nouveau code', 429);
  if (!hash_equals($r['ch'], hash('sha256', $uid . ':' . preg_replace('/\D/', '', $code)))) { $pdo->prepare('UPDATE mf_codes SET tries = tries + 1 WHERE id = ?')->execute([$r['id']]); fail('Code incorrect'); }
  $pdo->prepare('DELETE FROM mf_codes WHERE id = ?')->execute([$r['id']]); return $r['email'];
}
// ---------- Concours de récitation : les enregistrements restent privés (jury et administrateur seulement), hors du dossier public
function audDir(): string {
  $d = dirname(__DIR__, 2) . '/miftah-audio';
  if (!is_dir($d)) @mkdir($d, 0700, true);
  if (is_dir($d) && is_writable($d)) return $d;
  $d = __DIR__ . '/audio'; if (!is_dir($d)) @mkdir($d, 0700, true);
  if (!is_file($d . '/.htaccess')) @file_put_contents($d . '/.htaccess', "Require all denied\n");
  return $d;
}
function conRow(array $c): array { return ['id' => (int)$c['id'], 'title' => $c['title'], 'descr' => $c['descr'], 'surahs' => json_decode($c['surahs'], true) ?: [], 'opens' => $c['opens'], 'closes' => $c['closes'], 'status' => $c['status'], 'prize' => $c['prize'], 'maxsec' => (int)$c['maxsec'], 'results_at' => $c['results_at']]; }
function conOpen(array $c): bool { return $c['status'] === 'open' && strtotime($c['opens']) <= time() && strtotime($c['closes']) > time(); }
function sendAudio(array $e): never {
  @set_time_limit(0);
  if ($e['file'] === '') fail('Enregistrement supprimé (plus de 6 mois après le concours)', 410); $f = audDir() . '/' . basename($e['file']); if (!is_file($f)) fail('Fichier introuvable', 404);
  header('Content-Type: ' . $e['mime']); header('Content-Length: ' . filesize($f)); header('Cache-Control: private, no-store'); header('Content-Disposition: inline'); readfile($f); exit;
}
function delEntries(PDO $pdo, string $where, array $args): void { $q = $pdo->prepare("SELECT id, file FROM mf_entries WHERE $where"); $q->execute($args); foreach ($q->fetchAll() as $x) { if ($x['file'] !== '') @unlink(audDir() . '/' . basename($x['file'])); $pdo->prepare('DELETE FROM mf_scores WHERE entry_id = ?')->execute([$x['id']]); $pdo->prepare('DELETE FROM mf_entries WHERE id = ?')->execute([$x['id']]); } }
function isJury(PDO $pdo, int $cid, int $uid): bool { $s = $pdo->prepare('SELECT 1 FROM mf_jury WHERE contest_id = ? AND user_id = ?'); $s->execute([$cid, $uid]); return (bool)$s->fetchColumn(); }
function scoreIn(array $in): array { $g = fn($k) => max(0, min(10, (int)($in[$k] ?? 0))); return [$g('m'), $g('t'), $g('p'), $g('f'), mb_substr(trim((string)($in['note'] ?? '')), 0, 1000)]; }
const RANKW = [1 => '1re place', 2 => '2e place', 3 => '3e place'];

const CATS = ['idee' => 'Idée', 'bug' => 'Problème', 'question' => 'Question', 'doua' => 'Demande de doua', 'autre' => 'Autre'];
// Avatars mérités : condition vérifiée sur la progression enregistrée
const AVMER = ['ara' => ['lv', 1], 'arb' => ['lv', 2], 'arc' => ['lv', 3], 'ard' => ['lv', 4], 'are' => ['lv', 5], 'arf' => ['lv', 6], 'arg' => ['all', 0],
  'qra' => ['rc', 1], 'qrb' => ['rc', 5], 'qrc' => ['rc', 10], 'qrd' => ['rc', 37], 'qre' => ['rc', 57], 'qrf' => ['rc', 114],
  'hia' => ['hr', 1], 'hib' => ['hr', 10], 'hic' => ['hr', 25], 'hid' => ['hr', 40], 'hie' => ['hr', 59], 'kamil' => ['kamil', 0]];
function meritOk(array $x, string $k): bool {
  [$t, $n] = AVMER[$k]; $ar = count($x['lv']) >= 6 && $x['tj'] >= 13 && $x['gr'] >= 15;
  if ($t === 'lv') return count($x['lv']) >= $n; if ($t === 'rc') return count($x['rc']) >= $n; if ($t === 'hr') return $x['hr'] >= $n;
  if ($t === 'all') return $ar; return $ar && count($x['rc']) >= 114 && $x['hr'] >= 59;
}
const AVK = ['khatam', 'hilal', 'miftah', 'fanous', 'qubba', 'minar', 'mihrab', 'rosace', 'mashr', 'rahle', 'sibha', 'kaaba', 'noeud', 'zellij', 'qibla', 'mim'];

switch ($a) {
case 'register': {
  limit($pdo, 'reg', 10, 3600);
  $p = trim((string)($in['pseudo'] ?? ''));
  if (!preg_match('/^[\p{L}\p{N}_ .\-]{3,20}$/u', $p)) fail('Nom d\'utilisateur : 3 à 20 lettres, chiffres, espace, point, tiret');
  $n = norm($p);
  foreach (BAD as $b) if (str_contains($n, $b)) fail('Ce nom d\'utilisateur n\'est pas accepté');
  $RO = regOpts($pdo);
  if (isset($in['phone'])) {
    // Inscription par numéro de mobile : le compte s'active avec le code reçu par SMS
    if (!$RO['sms']) fail('L\'inscription par SMS est en pause : réessaie un peu plus tard');
    $ph = phoneN((string)$in['phone']); if ($ph === '') fail('Numéro de mobile invalide');
    if (!phoneOk($pdo, $ph)) fail('Pour l\'instant, seuls les mobiles français (06, 07) reçoivent le code' . ($RO['mail'] ? ' : inscris-toi par e-mail' : ''));
    $pw = (string)($in['pass'] ?? ''); if (mb_strlen($pw) < 8) fail('Mot de passe : 8 caractères au moins'); if (mb_strlen($pw) > 200) fail('Mot de passe trop long');
    $c = $pdo->prepare('SELECT 1 FROM mf_users WHERE phone = ? AND phone_ok = 1'); $c->execute([$ph]); if ($c->fetchColumn()) fail('Ce numéro a déjà un compte : utilise « Mot de passe oublié »');
    $pdo->prepare('UPDATE mf_users SET phone = NULL WHERE phone = ? AND phone_ok = 0')->execute([$ph]);
    try { $pdo->prepare('INSERT INTO mf_users (pseudo, pseudo_n, code_hash, phone, phone_ok) VALUES (?, ?, ?, ?, 0)')->execute([$p, $n, password_hash($pw, PASSWORD_DEFAULT), $ph]); }
    catch (PDOException $e) { fail('Ce nom d\'utilisateur est déjà pris'); }
    $uid = (int)$pdo->lastInsertId();
    $sent = newSmsCode($pdo, $uid, 'verify', $ph);
    $nb = (int)$pdo->query('SELECT COUNT(*) FROM mf_users')->fetchColumn();
    admNotify($pdo, '🎉 Nouveau compte : ' . $p, 'Inscrit à l\'instant par SMS (compte n° ' . $nb . '). Il doit encore entrer son code.');
    out(['ok' => true, 'verify' => true, 'pseudo' => $p, 'phone' => phoneMask($ph), 'sent' => $sent]);
  }
  if (!$RO['mail']) fail('L\'inscription se fait avec ton numéro de mobile');
  $em = emailN((string)($in['email'] ?? '')); if (!emailOk($em)) fail('Adresse e-mail invalide');
  $pw = (string)($in['pass'] ?? '');
  if (mb_strlen($pw) < 8) fail('Mot de passe : 8 caractères au moins');
  if (mb_strlen($pw) > 200) fail('Mot de passe trop long');
  $c = $pdo->prepare('SELECT 1 FROM mf_users WHERE email = ? AND email_ok = 1'); $c->execute([$em]); if ($c->fetchColumn()) fail('Cette adresse e-mail a déjà un compte : utilise « Mot de passe oublié »');
  $pdo->prepare('UPDATE mf_users SET email = NULL WHERE email = ? AND email_ok = 0')->execute([$em]);
  try {
    $pdo->prepare('INSERT INTO mf_users (pseudo, pseudo_n, code_hash, email, email_ok) VALUES (?, ?, ?, ?, 0)')->execute([$p, $n, password_hash($pw, PASSWORD_DEFAULT), $em]);
  } catch (PDOException $e) { fail('Ce nom d\'utilisateur est déjà pris'); }
  $uid = (int)$pdo->lastInsertId();
  if (!empty($in['news'])) $pdo->prepare("UPDATE mf_users SET news = 1, news_at = NOW(), news_src = 'inscription' WHERE id = ?")->execute([$uid]);
  $sent = newCode($pdo, $uid, 'verify', $em, 'confirmer ton adresse e-mail');
  $nb = (int)$pdo->query('SELECT COUNT(*) FROM mf_users')->fetchColumn();
  admNotify($pdo, '🎉 Nouveau compte : ' . $p, 'Inscrit à l\'instant (compte n° ' . $nb . '). Il doit encore confirmer son e-mail.');
  out(['ok' => true, 'verify' => true, 'pseudo' => $p, 'email' => emailMask($em), 'sent' => $sent]);
}
case 'verify': {
  limit($pdo, 'verify', 20, 900);
  $s = $pdo->prepare('SELECT id, pseudo FROM mf_users WHERE pseudo_n = ?'); $s->execute([norm((string)($in['pseudo'] ?? ''))]); $u = $s->fetch();
  if (!$u) fail('Compte introuvable');
  $em = useCode($pdo, (int)$u['id'], 'verify', (string)($in['code'] ?? ''));
  if (str_starts_with($em, 'tel:')) {
    try { $pdo->prepare('UPDATE mf_users SET phone = ?, phone_ok = 1 WHERE id = ?')->execute([substr($em, 4), $u['id']]); } catch (PDOException $e) { fail('Ce numéro a déjà un compte'); }
    admNotify($pdo, '✅ ' . $u['pseudo'] . ' a confirmé son numéro', 'Son compte est actif. Tu peux voir son parcours dans Utilisateurs.');
  } else {
    try { $pdo->prepare('UPDATE mf_users SET email = ?, email_ok = 1 WHERE id = ?')->execute([$em, $u['id']]); } catch (PDOException $e) { fail('Cette adresse e-mail a déjà un compte'); }
    admNotify($pdo, '✅ ' . $u['pseudo'] . ' a confirmé son e-mail', 'Son compte est actif. Tu peux voir son parcours dans Utilisateurs.');
  }
  out(['ok' => true, 'pseudo' => $u['pseudo'], 'token' => newToken($pdo, (int)$u['id'], !isset($in['rem']) || !empty($in['rem']))]);
}
case 'resend': {
  limit($pdo, 'resend', 4, 3600);
  $s = $pdo->prepare('SELECT id, email, email_ok, phone, phone_ok FROM mf_users WHERE pseudo_n = ?'); $s->execute([norm((string)($in['pseudo'] ?? ''))]); $u = $s->fetch();
  if ($u && $u['phone'] && !(int)$u['phone_ok']) out(['ok' => true, 'sent' => newSmsCode($pdo, (int)$u['id'], 'verify', $u['phone']), 'phone' => phoneMask($u['phone'])]);
  if (!$u || !$u['email'] || (int)$u['email_ok']) fail('Rien à confirmer pour ce compte');
  out(['ok' => true, 'sent' => newCode($pdo, (int)$u['id'], 'verify', $u['email'], 'confirmer ton adresse e-mail'), 'email' => emailMask($u['email'])]);
}
case 'forgot': {
  limit($pdo, 'forgot', 5, 3600);
  if (isset($in['phone'])) { $ph = phoneN((string)$in['phone']); if ($ph === '') fail('Numéro de mobile invalide');
    $s = $pdo->prepare('SELECT id FROM mf_users WHERE phone = ? AND phone_ok = 1'); $s->execute([$ph]); $id = $s->fetchColumn();
    if ($id && smsReady($pdo)) newSmsCode($pdo, (int)$id, 'reset', $ph);
    out(['ok' => true]); }
  $em = emailN((string)($in['email'] ?? '')); if (!emailOk($em)) fail('Adresse e-mail invalide');
  $s = $pdo->prepare('SELECT id FROM mf_users WHERE email = ? AND email_ok = 1'); $s->execute([$em]); $id = $s->fetchColumn();
  if ($id) newCode($pdo, (int)$id, 'reset', $em, 'choisir un nouveau mot de passe');
  out(['ok' => true]);
}
case 'reset': {
  limit($pdo, 'reset', 15, 900);
  if (isset($in['phone'])) { $s = $pdo->prepare('SELECT id, pseudo FROM mf_users WHERE phone = ? AND phone_ok = 1'); $s->execute([phoneN((string)$in['phone'])]); }
  else { $em = emailN((string)($in['email'] ?? '')); $s = $pdo->prepare('SELECT id, pseudo FROM mf_users WHERE email = ? AND email_ok = 1'); $s->execute([$em]); }
  $u = $s->fetch();
  if (!$u) fail('Code incorrect');
  $np = (string)($in['pass'] ?? ''); if (mb_strlen($np) < 8) fail('Nouveau mot de passe : 8 caractères au moins');
  useCode($pdo, (int)$u['id'], 'reset', (string)($in['code'] ?? ''));
  $pdo->prepare('UPDATE mf_users SET code_hash = ? WHERE id = ?')->execute([password_hash($np, PASSWORD_DEFAULT), $u['id']]);
  $pdo->prepare('DELETE FROM mf_sessions WHERE user_id = ?')->execute([$u['id']]);
  out(['ok' => true, 'pseudo' => $u['pseudo'], 'token' => newToken($pdo, (int)$u['id'], !isset($in['rem']) || !empty($in['rem']))]);
}
case 'email_set': {
  limit($pdo, 'emset', 5, 3600); $u = auth($pdo);
  $em = emailN((string)($in['email'] ?? '')); if (!emailOk($em)) fail('Adresse e-mail invalide');
  $c = $pdo->prepare('SELECT 1 FROM mf_users WHERE email = ? AND email_ok = 1 AND id <> ?'); $c->execute([$em, $u['id']]); if ($c->fetchColumn()) fail('Cette adresse e-mail a déjà un compte');
  out(['ok' => true, 'sent' => newCode($pdo, (int)$u['id'], 'email', $em, 'confirmer ton adresse e-mail'), 'email' => emailMask($em)]);
}
case 'email_verify': {
  limit($pdo, 'emver', 20, 900); $u = auth($pdo);
  $em = useCode($pdo, (int)$u['id'], 'email', (string)($in['code'] ?? ''));
  try { $pdo->prepare('UPDATE mf_users SET email = ?, email_ok = 1 WHERE id = ?')->execute([$em, $u['id']]); } catch (PDOException $e) { fail('Cette adresse e-mail a déjà un compte'); }
  out(['ok' => true, 'email' => emailMask($em)]);
}
case 'phone_set': {
  limit($pdo, 'phset', 5, 3600); $u = auth($pdo);
  if (!smsReady($pdo)) fail('Les SMS sont en pause : réessaie plus tard');
  $ph = phoneN((string)($in['phone'] ?? '')); if ($ph === '') fail('Numéro de mobile invalide'); if (!phoneOk($pdo, $ph)) fail('Pour l\'instant, seuls les mobiles français (06, 07) reçoivent le code');
  $c = $pdo->prepare('SELECT 1 FROM mf_users WHERE phone = ? AND phone_ok = 1 AND id <> ?'); $c->execute([$ph, $u['id']]); if ($c->fetchColumn()) fail('Ce numéro a déjà un compte');
  out(['ok' => true, 'sent' => newSmsCode($pdo, (int)$u['id'], 'phone', $ph), 'phone' => phoneMask($ph)]);
}
case 'phone_verify': {
  limit($pdo, 'phver', 20, 900); $u = auth($pdo);
  $t = useCode($pdo, (int)$u['id'], 'phone', (string)($in['code'] ?? '')); if (!str_starts_with($t, 'tel:')) fail('Code incorrect');
  try { $pdo->prepare('UPDATE mf_users SET phone = ?, phone_ok = 1 WHERE id = ?')->execute([substr($t, 4), $u['id']]); } catch (PDOException $e) { fail('Ce numéro a déjà un compte'); }
  out(['ok' => true, 'phone' => phoneMask(substr($t, 4))]);
}
case 'phone_del': {
  $u = auth($pdo); $pdo->prepare('UPDATE mf_users SET phone = NULL, phone_ok = 0 WHERE id = ?')->execute([$u['id']]); out(['ok' => true]);
}
case 'reg_opts': out(['ok' => true] + regOpts($pdo));
case 'login': {
  limit($pdo, 'login', 10, 900);
  $n = norm((string)($in['pseudo'] ?? ''));
  $pw = (string)($in['pass'] ?? $in['code'] ?? '');
  $ph = phoneN((string)($in['pseudo'] ?? ''));
  $s = $pdo->prepare('SELECT id, pseudo, code_hash, email, email_ok, phone, phone_ok FROM mf_users WHERE pseudo_n = ? OR (email = ? AND email_ok = 1) OR phone = ?'); $s->execute([$n, emailN((string)($in['pseudo'] ?? '')), $ph !== '' ? $ph : '-']);
  $u = $s->fetch();
  // Les premiers comptes avaient un code de 12 caractères : on l'accepte aussi sans majuscules ni espaces
  $ok = $u && (password_verify($pw, $u['code_hash']) || password_verify(strtolower(preg_replace('/[^a-z0-9]/i', '', $pw)), $u['code_hash']));
  if (!$ok) fail('Nom d\'utilisateur ou mot de passe incorrect', 403);
  if ($u['phone'] && !(int)$u['phone_ok'] && !(int)$u['email_ok']) { out(['ok' => false, 'verify' => true, 'pseudo' => $u['pseudo'], 'phone' => phoneMask($u['phone']), 'err' => 'Confirme d\'abord ton numéro avec le code reçu par SMS']); }
  if ($u['email'] && !(int)$u['email_ok'] && !(int)$u['phone_ok']) { out(['ok' => false, 'verify' => true, 'pseudo' => $u['pseudo'], 'email' => emailMask($u['email']), 'err' => 'Confirme d\'abord ton adresse e-mail avec le code reçu']); }
  out(['ok' => true, 'pseudo' => $u['pseudo'], 'token' => newToken($pdo, (int)$u['id'], !isset($in['rem']) || !empty($in['rem']))]);
}
case 'pass': {
  limit($pdo, 'upass', 10, 3600);
  $u = auth($pdo);
  $s = $pdo->prepare('SELECT code_hash FROM mf_users WHERE id = ?'); $s->execute([$u['id']]);
  if (!password_verify((string)($in['old'] ?? ''), (string)$s->fetchColumn())) fail('Mot de passe actuel incorrect', 403);
  $np = (string)($in['new'] ?? ''); if (mb_strlen($np) < 8) fail('Nouveau mot de passe : 8 caractères au moins');
  $pdo->prepare('UPDATE mf_users SET code_hash = ? WHERE id = ?')->execute([password_hash($np, PASSWORD_DEFAULT), $u['id']]);
  out(['ok' => true]);
}
case 'me': {
  $u = auth($pdo);
  $pdo->prepare('UPDATE mf_users SET seen = NOW() WHERE id = ?')->execute([$u['id']]);
  $pdo->prepare('INSERT IGNORE INTO mf_days (user_id, d) VALUES (?, CURDATE())')->execute([$u['id']]);
  $av = $pdo->prepare('SELECT av, title, email, email_ok, news, phone, phone_ok FROM mf_users WHERE id = ?'); $av->execute([$u['id']]); $avr = $av->fetch();
  $s = $pdo->prepare('SELECT state, updated FROM mf_progress WHERE user_id = ?'); $s->execute([$u['id']]);
  $r = $s->fetch();
  out(['ok' => true, 'pseudo' => $u['pseudo'], 'av' => (string)$avr['av'], 'title' => (string)$avr['title'], 'email' => $avr['email'] && (int)$avr['email_ok'] ? emailMask($avr['email']) : '', 'news' => (int)$avr['news'], 'phone' => $avr['phone'] && (int)$avr['phone_ok'] ? phoneMask($avr['phone']) : '', 'smsOn' => smsReady($pdo), 'updated' => $r ? (int)$r['updated'] : 0, 'state' => $r ? json_decode($r['state'], true) : null]);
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
  $pdo->prepare('UPDATE mf_users SET seen = NOW() WHERE id = ?')->execute([$u['id']]);
  $pdo->prepare('INSERT IGNORE INTO mf_days (user_id, d) VALUES (?, CURDATE())')->execute([$u['id']]);
  out(['ok' => true]);
}
case 'board': {
  limit($pdo, 'board', 120, 3600);
  $all = ($_GET['scope'] ?? '') === 'all'; $wk = week();
  if ($all) {
    $s = $pdo->query('SELECT u.pseudo, u.av, u.title, g.total AS n, g.total AS t FROM mf_progress g JOIN mf_users u ON u.id = g.user_id WHERE g.total > 0 AND u.hidden = 0 ORDER BY g.total DESC, u.id ASC LIMIT 100');
  } else {
    $s = $pdo->prepare('SELECT u.pseudo, u.av, u.title, p.n, COALESCE(g.total, 0) AS t FROM mf_points p JOIN mf_users u ON u.id = p.user_id LEFT JOIN mf_progress g ON g.user_id = p.user_id WHERE p.wk = ? AND p.n > 0 AND u.hidden = 0 ORDER BY p.n DESC, u.id ASC LIMIT 100');
    $s->execute([$wk]);
  }
  $top = array_map(fn($r) => [$r['pseudo'], (int)$r['n'], (int)$r['t'], (string)$r['av'], (string)$r['title']], $s->fetchAll());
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
  $pdo->prepare('UPDATE mf_messages SET user_id = NULL WHERE user_id = ?')->execute([$u['id']]);
  $pdo->prepare('DELETE FROM mf_days WHERE user_id = ?')->execute([$u['id']]);
  delEntries($pdo, 'user_id = ?', [$u['id']]); $pdo->prepare('DELETE FROM mf_jury WHERE user_id = ?')->execute([$u['id']]);
  $rq = $pdo->prepare('SELECT file FROM mf_recs WHERE user_id = ?'); $rq->execute([$u['id']]); foreach ($rq->fetchAll() as $x) @unlink(audDir() . '/' . basename($x['file'])); $pdo->prepare('DELETE FROM mf_recs WHERE user_id = ?')->execute([$u['id']]);
  $pdo->prepare('DELETE FROM mf_users WHERE id = ?')->execute([$u['id']]);
  out(['ok' => true]);
}
case 'config': {
  header('Cache-Control: public, max-age=300');
  out(['ok' => true, 'pub' => cfgGet($pdo, 'pub', new stdClass())]);
}
case 'avatar': {
  limit($pdo, 'av', 60, 3600);
  $u = auth($pdo); $av = (string)($in['av'] ?? '');
  if ($av !== '' && !preg_match('/^([a-z]{3,6})-([0-7])$/', $av, $m)) fail('Avatar inconnu');
  if ($av !== '' && !in_array($m[1], AVK, true) && !isset(AVMER[$m[1]])) fail('Avatar inconnu');
  if ($av !== '' && isset(AVMER[$m[1]])) {
    $g = $pdo->prepare('SELECT state FROM mf_progress WHERE user_id = ?'); $g->execute([$u['id']]);
    if (!meritOk(summ($g->fetchColumn() ?: null), $m[1])) fail('Cet avatar n\'est pas encore débloqué');
  }
  $pdo->prepare('UPDATE mf_users SET av = ? WHERE id = ?')->execute([$av, $u['id']]);
  out(['ok' => true, 'av' => $av]);
}
case 'msg': {
  limit($pdo, 'msg', 6, 3600);
  $u = optUser($pdo);
  $cat = (string)($in['cat'] ?? ''); if (!isset(CATS[$cat])) fail('Choisis le type de message');
  $body = trim((string)($in['body'] ?? '')); $len = mb_strlen($body);
  if ($len < 5) fail('Ton message est trop court'); if ($len > 2000) fail('Ton message est trop long (2000 caractères au plus)');
  $pdo->prepare('INSERT INTO mf_messages (user_id, pseudo, cat, body) VALUES (?, ?, ?, ?)')->execute([$u['id'] ?? null, $u['pseudo'] ?? '', $cat, $body]);
  out(['ok' => true]);
}
case 'notes': {
  $u = optUser($pdo); $since = max(0, (int)($_GET['since'] ?? 0));
  $s = $pdo->prepare('SELECT id, title, body, link, created, user_id IS NOT NULL AS perso FROM mf_notes WHERE id > ? AND (user_id IS NULL OR user_id = ?) ORDER BY id DESC LIMIT 30'); $s->execute([$since, $u['id'] ?? 0]);
  $ps = $u['pseudo'] ?? null; $rows = array_map(fn($r) => ['title' => fillVars((string)$r['title'], $ps), 'body' => fillVars((string)$r['body'], $ps)] + $r, $s->fetchAll());
  out(['ok' => true, 'notes' => $rows]);
}
case 'news': {
  // S'inscrire ou se désinscrire des nouvelles par e-mail depuis l'appli
  $u = auth($pdo);
  if (isset($in['on'])) { $on = !empty($in['on']);
    $pdo->prepare($on ? "UPDATE mf_users SET news = 1, news_at = NOW(), news_src = 'appli' WHERE id = ?" : "UPDATE mf_users SET news = 0, news_at = NOW(), news_src = 'appli' WHERE id = ?")->execute([$u['id']]); }
  $s = $pdo->prepare('SELECT news, email_ok FROM mf_users WHERE id = ?'); $s->execute([$u['id']]); $r = $s->fetch();
  out(['ok' => true, 'news' => (int)$r['news'], 'emailOk' => (int)$r['email_ok']]);
}
case 'unsub': {
  // Lien « Ne plus recevoir » des e-mails : sans connexion, en un clic (et désinscription automatique des messageries, RFC 8058)
  $t = (string)($_GET['t'] ?? ''); $okT = preg_match('/^[a-f0-9]{32}$/', $t) === 1; $done = false; $back = false;
  if ($okT) { limit($pdo, 'unsub', 60, 3600);
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && ($_POST['re'] ?? '') === '1') { $q = $pdo->prepare("UPDATE mf_users SET news = 1, news_at = NOW(), news_src = 'lien' WHERE utok = ?"); $q->execute([$t]); $back = $q->rowCount() > 0; }
    else { $q = $pdo->prepare("UPDATE mf_users SET news = 0, news_at = NOW(), news_src = 'lien' WHERE utok = ?"); $q->execute([$t]); $c = $pdo->prepare('SELECT 1 FROM mf_users WHERE utok = ?'); $c->execute([$t]); $done = (bool)$c->fetchColumn(); } }
  header('Content-Type: text/html; charset=utf-8'); header("Content-Security-Policy: default-src 'none'; style-src 'unsafe-inline'; img-src " . SITE . "; form-action 'self'");
  $msg = $back ? ['Te revoilà inscrit', 'Tu recevras de nouveau les nouvelles de Miftâh par e-mail. Tu peux te désinscrire à tout moment.'] : ($done ? ['C\'est fait : tu es désinscrit', 'Tu ne recevras plus les nouvelles de Miftâh par e-mail. Les messages liés à ton compte (code de connexion, mot de passe oublié) restent possibles.'] : ['Lien non valable', 'Ce lien de désinscription ne correspond à aucun compte. Tu peux régler tes e-mails dans l\'appli : Mon compte, « Nouvelles par e-mail ».']);
  $form = $done ? '<form method="post"><input type="hidden" name="re" value="1"><button style="margin-top:8px;background:none;border:1px solid #c99a2e;color:#1d2a5c;border-radius:999px;padding:10px 18px;font-size:15px">Je me suis trompé : me réinscrire</button></form>' : '';
  echo '<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex"><title>Miftâh · e-mails</title></head><body style="margin:0;background:#f4efe3;font-family:Arial,Helvetica,sans-serif;color:#141a2e"><div style="max-width:480px;margin:40px auto;background:#fff;border-radius:18px;overflow:hidden"><div style="background:#1d2a5c;padding:18px 22px;display:flex;align-items:center;gap:12px"><img src="' . SITE . '/icon-192.png" width="44" height="44" alt="" style="border-radius:10px"><b style="color:#e8c46a;font-size:20px">Miftâh</b></div><div style="padding:22px"><h1 style="font-size:21px;color:#1d2a5c;margin:0 0 10px">' . $msg[0] . '</h1><p style="line-height:1.5">' . $msg[1] . '</p>' . $form . '<p style="margin-top:18px"><a href="' . SITE . '/" style="color:#a87d1f">Retour à Miftâh</a></p></div></div></body></html>';
  exit;
}
case 'push_key': {
  out(['ok' => true, 'key' => vapid($pdo)['pub']]);
}
case 'push_sub': {
  limit($pdo, 'psub', 30, 3600);
  $u = optUser($pdo); $sb = (array)($in['sub'] ?? []); $ep = (string)($sb['endpoint'] ?? '');
  if (!preg_match(PUSHHOSTS, $ep) || strlen($ep) > 1000) fail('Adresse de notification refusée');
  $eh = hash('sha256', $ep);
  if (!empty($in['off'])) { $pdo->prepare('DELETE FROM mf_push WHERE eh = ?')->execute([$eh]); out(['ok' => true]); }
  $k = (array)($sb['keys'] ?? []); $p = (string)($k['p256dh'] ?? ''); $au = (string)($k['auth'] ?? '');
  if (strlen(b64ud($p)) !== 65 || strlen(b64ud($au)) !== 16) fail('Clés de notification invalides');
  $pdo->prepare('INSERT INTO mf_push (eh, ep, p256dh, auth, user_id) VALUES (?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE p256dh = VALUES(p256dh), auth = VALUES(auth), user_id = COALESCE(VALUES(user_id), user_id)')->execute([$eh, $ep, $p, $au, $u['id'] ?? null]);
  out(['ok' => true]);
}
case 'pray_sub': {
  limit($pdo, 'prsub', 60, 3600);
  $sb = (array)($in['sub'] ?? []); $ep = (string)($sb['endpoint'] ?? '');
  if (!preg_match(PUSHHOSTS, $ep) || strlen($ep) > 1000) fail('Adresse de notification refusée');
  $eh = hash('sha256', $ep);
  if (!empty($in['off'])) { $pdo->prepare('DELETE FROM mf_pray WHERE eh = ?')->execute([$eh]); out(['ok' => true]); }
  $k = (array)($sb['keys'] ?? []); $p = (string)($k['p256dh'] ?? ''); $au = (string)($k['auth'] ?? '');
  if (strlen(b64ud($p)) !== 65 || strlen(b64ud($au)) !== 16) fail('Clés de notification invalides');
  $c = (array)($in['cfg'] ?? []); $lat = (float)($c['lat'] ?? 0); $lng = (float)($c['lng'] ?? 0);
  if ($lat < -66 || $lat > 66 || $lng < -180 || $lng > 180) fail('Position invalide');
  $m = (string)($c['m'] ?? 'uoif'); if (!isset(PRM[$m])) $m = 'uoif'; $asr = (int)($c['asr'] ?? 1) === 2 ? 2 : 1;
  $tz = (string)($c['tz'] ?? 'Europe/Paris'); if (!in_array($tz, DateTimeZone::listIdentifiers(), true)) fail('Fuseau horaire inconnu');
  $off = []; foreach (array_keys(PRN) as $x) $off[$x] = max(-90, min(90, (int)(($c['off'] ?? [])[$x] ?? 0)));
  $wh = []; foreach (array_keys(PRN) as $x) $wh[$x] = !empty(($c['which'] ?? [])[$x]) ? 1 : 0;
  $city = mb_substr(trim((string)($c['city'] ?? '')), 0, 80);
  $pdo->prepare('INSERT INTO mf_pray (eh, ep, p256dh, auth, lat, lng, m, asr, off, which, tz, city) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE p256dh = VALUES(p256dh), auth = VALUES(auth), lat = VALUES(lat), lng = VALUES(lng), m = VALUES(m), asr = VALUES(asr), off = VALUES(off), which = VALUES(which), tz = VALUES(tz), city = VALUES(city), updated = NOW()')
    ->execute([$eh, $ep, $p, $au, $lat, $lng, $m, $asr, json_encode($off), json_encode($wh), $tz, $city]);
  out(['ok' => true]);
}
case 'pray_cron': {
  if (PHP_SAPI !== 'cli') fail('Action inconnue', 404);
  $v = vapid($pdo); $now = time(); $sent = 0; $dry = getenv('MF_DRY') === '1';
  foreach ($pdo->query('SELECT * FROM mf_pray')->fetchAll() as $row) {
    try { $tz = new DateTimeZone($row['tz']); } catch (Throwable $e) { continue; }
    $dt = new DateTime('@' . $now); $dt->setTimezone($tz); $day = $dt->format('Y-m-d');
    [$fa, $is] = PRM[$row['m']] ?? PRM['uoif'];
    $T = prTimes((int)$dt->format('Y'), (int)$dt->format('n'), (int)$dt->format('j'), (float)$row['lat'], (float)$row['lng'], ['fajr' => $fa, 'isha' => $is, 'asr' => (int)$row['asr'], 'off' => json_decode($row['off'], true) ?: []], $tz);
    $wh = json_decode($row['which'], true) ?: [];
    foreach (PRN as $k => $nm) {
      if (empty($wh[$k])) continue; $t = $T[$k]; $key = $day . ':' . $k;
      if ($now < $t || $now - $t > 240 || $row['last'] === $key) continue;
      $hm = (new DateTime('@' . $t))->setTimezone($tz)->format('H:i');
      $payload = json_encode(['title' => '🕌 ' . $nm . ' · ' . $hm, 'body' => "C'est l'heure de la prière" . ($row['city'] !== '' ? ' à ' . $row['city'] : '') . '. Touche pour écouter l\'adhan.', 'url' => './#priere-adhan', 'tag' => 'priere'], JSON_UNESCAPED_UNICODE);
      if ($dry) { echo $row['city'] . ' ' . $key . ' ' . $hm . "\n"; $code = 201; }
      else $code = pushOne($v, ['ep' => $row['ep'], 'p256dh' => $row['p256dh'], 'auth' => $row['auth']], $payload, 900, 'high');
      if ($code === 404 || $code === 410) { $pdo->prepare('DELETE FROM mf_pray WHERE eh = ?')->execute([$row['eh']]); break; }
      $pdo->prepare('UPDATE mf_pray SET last = ? WHERE eh = ?')->execute([$key, $row['eh']]); $row['last'] = $key; $sent++;
    }
  }
  out(['ok' => true, 'sent' => $sent]);
}
case 'hit': {
  limit($pdo, 'hit', 300, 3600); $wk = week();
  $r = (string)($in['r'] ?? ''); $su = (int)($in['s'] ?? 0);
  $q = $pdo->prepare('INSERT INTO mf_trend (wk, kind, item, n) VALUES (?, ?, ?, 1) ON DUPLICATE KEY UPDATE n = n + 1');
  if ($r !== '' && preg_match('~^[\w:./-]{2,60}$~', $r)) $q->execute([$wk, 'r', $r]);
  if ($su >= 1 && $su <= 114) $q->execute([$wk, 's', (string)$su]);
  if (random_int(1, 200) === 1) $pdo->prepare('DELETE FROM mf_trend WHERE wk < ?')->execute([gmdate('o-\WW', time() - 70 * 86400)]);
  out(['ok' => true]);
}
case 'visit': {
  // Mesure d'audience sans compte : identifiant d'appareil tiré au hasard, aucune adresse IP enregistrée, aucun lien avec les comptes
  limit($pdo, 'visit', 120, 3600);
  $dev = (string)($in['d'] ?? ''); if (!preg_match('/^[a-f0-9]{16}$/', $dev)) fail('Appareil inconnu');
  $ua = (string)($_SERVER['HTTP_USER_AGENT'] ?? '');
  if ($ua === '' || preg_match('/bot|crawl|spider|slurp|headless|lighthouse|preview|facebookexternalhit/i', $ua)) out(['ok' => true, 'id' => 0]);
  $now = gmdate('Y-m-d H:i:s');
  $s = $pdo->prepare('SELECT id FROM mf_visits WHERE dev = ? AND t1 > ? ORDER BY t1 DESC LIMIT 1'); $s->execute([$dev, gmdate('Y-m-d H:i:s', time() - 1800)]);
  if ($id = (int)$s->fetchColumn()) { $pdo->prepare('UPDATE mf_visits SET t1 = ? WHERE id = ?')->execute([$now, $id]); out(['ok' => true, 'id' => $id, 'cont' => true]); }
  $os = preg_match('/iPad/', $ua) ? 'iPad' : (preg_match('/iPhone|iPod/', $ua) ? 'iPhone' : (preg_match('/Android/', $ua) ? 'Android' : (preg_match('/Windows/', $ua) ? 'Windows' : (preg_match('/Macintosh|Mac OS X/', $ua) ? 'Mac' : (preg_match('/CrOS/', $ua) ? 'Chromebook' : (preg_match('/Linux/', $ua) ? 'Linux' : 'Autre'))))));
  $app = preg_match('/musical_ly|Bytedance|TikTok/i', $ua) ? 'TikTok' : (preg_match('/Instagram/', $ua) ? 'Instagram' : (preg_match('/FBAN|FBAV|FB_IAB/', $ua) ? 'Facebook' : (preg_match('/Snapchat/', $ua) ? 'Snapchat' : '')));
  $br = $app ?: (preg_match('/Edg/', $ua) ? 'Edge' : (preg_match('/SamsungBrowser/', $ua) ? 'Samsung' : (preg_match('/OPR|Opera/', $ua) ? 'Opera' : (preg_match('/FxiOS|Firefox/', $ua) ? 'Firefox' : (preg_match('/CriOS|Chrome/', $ua) ? 'Chrome' : (preg_match('/Safari/', $ua) ? 'Safari' : 'Autre'))))));
  $mode = max(0, min(2, (int)($in['m'] ?? 0)));
  $ref = strtolower((string)($in['ref'] ?? '')); $utm = strtolower(substr(preg_replace('/[^\w.-]/', '', (string)($in['utm'] ?? '')), 0, 20));
  $map = ['tiktok' => 'TikTok', 'instagram' => 'Instagram', 'facebook' => 'Facebook', 'fb.' => 'Facebook', 'google' => 'Google', 'bing' => 'Bing', 'duckduckgo' => 'DuckDuckGo', 'qwant' => 'Qwant', 'ecosia' => 'Ecosia', 'youtube' => 'YouTube', 'whatsapp' => 'WhatsApp', 'snapchat' => 'Snapchat', 't.co' => 'X (Twitter)', 'twitter' => 'X (Twitter)', 'x.com' => 'X (Twitter)', 'telegram' => 'Telegram', 'linkedin' => 'LinkedIn', 'pinterest' => 'Pinterest', 'chatgpt' => 'ChatGPT', 'github' => 'GitHub'];
  $src = '';
  if ($mode === 2) $src = 'Appli Android'; elseif ($mode === 1) $src = 'Appli installée';
  elseif ($app) $src = $app;
  else { foreach ($map as $k => $v) if (($utm !== '' && str_contains($utm, rtrim($k, '.'))) || ($ref !== '' && str_contains($ref, $k))) { $src = $v; break; } }
  if ($src === '') $src = !empty($in['sh']) ? 'Lien partagé' : (($ref !== '' && !str_contains($ref, 'miftahcoran.fr')) ? substr(preg_replace('/^www\./', '', preg_replace('/[^\w.-]/', '', $ref)), 0, 24) : 'Accès direct');
  $tz = substr(preg_replace('/[^\w\/+-]/', '', (string)($in['tz'] ?? '')), 0, 40); $lang = substr(preg_replace('/[^\w-]/', '', (string)($in['lg'] ?? '')), 0, 8); $scr = substr(preg_replace('/[^\dx]/', '', (string)($in['sw'] ?? '')), 0, 12);
  $pg = substr(preg_replace('/[^\w#\/-]/', '', (string)($in['p'] ?? '')), 0, 40);
  $pdo->prepare('INSERT INTO mf_visits (dev, t0, t1, pages, src, mode, os, br, tz, lang, scr) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)')->execute([$dev, $now, $now, $pg === '' ? 'accueil' : $pg, $src, $mode, $os, $br, $tz, $lang, $scr]);
  $id = (int)$pdo->lastInsertId();
  if (random_int(1, 300) === 1) $pdo->prepare('DELETE FROM mf_visits WHERE t0 < ?')->execute([gmdate('Y-m-d H:i:s', strtotime('-13 months'))]);
  out(['ok' => true, 'id' => $id]);
}
case 'visit_ping': {
  limit($pdo, 'vping', 600, 3600);
  $id = (int)($in['id'] ?? 0); $dev = (string)($in['d'] ?? ''); if (!$id || !preg_match('/^[a-f0-9]{16}$/', $dev)) out(['ok' => true]);
  $dur = max(0, min(6 * 3600, (int)($in['dur'] ?? 0)));
  $pages = []; foreach ((array)($in['p'] ?? []) as $x) { $x = substr(preg_replace('/[^\w#\/-]/', '', (string)$x), 0, 40); if ($x !== '' && !in_array($x, $pages, true)) $pages[] = $x; if (count($pages) >= 30) break; }
  $q = 'UPDATE mf_visits SET t1 = ?, dur = GREATEST(dur, ?)' . ($pages ? ', pages = ?' : '') . ' WHERE id = ? AND dev = ?';
  $pdo->prepare($q)->execute(array_merge([gmdate('Y-m-d H:i:s'), $dur], $pages ? [substr(implode(' ', $pages), 0, 600)] : [], [$id, $dev]));
  out(['ok' => true]);
}
case 'trends': {
  header('Cache-Control: public, max-age=600'); $wk = week();
  $g = function (string $k) use ($pdo, $wk) { $s = $pdo->prepare('SELECT item, n FROM mf_trend WHERE wk = ? AND kind = ? ORDER BY n DESC LIMIT 10'); $s->execute([$wk, $k]); return array_map(fn($x) => [$x['item'], (int)$x['n']], $s->fetchAll()); };
  out(['ok' => true, 'week' => $wk, 'rec' => $g('r'), 'sur' => $g('s')]);
}
case 'contests': {
  $u = optUser($pdo);
  $rows = $pdo->query("SELECT * FROM mf_contests WHERE status <> 'draft' ORDER BY (status = 'open') DESC, closes DESC LIMIT 30")->fetchAll();
  $out = [];
  foreach ($rows as $c) { $r = conRow($c); $r['open'] = conOpen($c);
    $n = $pdo->prepare('SELECT COUNT(*) FROM mf_entries WHERE contest_id = ?'); $n->execute([$c['id']]); $r['count'] = (int)$n->fetchColumn();
    if ($u) { $m = $pdo->prepare('SELECT id, surah, secs, rnk, updated FROM mf_entries WHERE contest_id = ? AND user_id = ?'); $m->execute([$c['id'], $u['id']]); $r['mine'] = $m->fetch() ?: null; $r['jury'] = isJury($pdo, (int)$c['id'], (int)$u['id']); }
    if ($c['status'] === 'done') { $w = $pdo->prepare('SELECT e.rnk, u.pseudo, u.av, u.title, e.surah FROM mf_entries e JOIN mf_users u ON u.id = e.user_id WHERE e.contest_id = ? AND e.rnk IS NOT NULL ORDER BY e.rnk LIMIT 10'); $w->execute([$c['id']]); $r['results'] = $w->fetchAll(); }
    $out[] = $r; }
  out(['ok' => true, 'contests' => $out]);
}
case 'contest_send': {
  limit($pdo, 'csend', 12, 3600); $u = auth($pdo);
  $ok = $pdo->prepare('SELECT email_ok FROM mf_users WHERE id = ?'); $ok->execute([$u['id']]); if (!(int)$ok->fetchColumn()) fail('Confirme d\'abord ton adresse e-mail (Mon espace) pour participer');
  $cid = (int)($_POST['contest'] ?? 0); $c = $pdo->prepare('SELECT * FROM mf_contests WHERE id = ?'); $c->execute([$cid]); $c = $c->fetch();
  if (!$c || !conOpen($c)) fail('Les participations à ce concours sont fermées');
  $su = (int)($_POST['surah'] ?? 0); $allowed = json_decode($c['surahs'], true) ?: [];
  if ($su < 1 || $su > 114 || ($allowed && !in_array($su, $allowed, true))) fail('Sourate non prévue pour ce concours');
  $f = $_FILES['video'] ?? null; if (!$f || ($f['error'] ?? 1) !== UPLOAD_ERR_OK) fail(($f['error'] ?? 0) === UPLOAD_ERR_INI_SIZE ? 'Vidéo trop lourde pour le serveur : fais un enregistrement plus court' : 'Vidéo non reçue, réessaie');
  if ($f['size'] < 20000 || $f['size'] > 150 * 1024 * 1024) fail('Vidéo trop courte ou trop lourde');
  $mime = (string)(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']); $okm = ['video/webm' => 'webm', 'video/mp4' => 'mp4', 'video/quicktime' => 'mov', 'video/x-matroska' => 'mkv', 'application/octet-stream' => 'bin'];
  if (!isset($okm[$mime])) fail('Le concours se passe en vidéo, filmée avec la caméra de l\'appli');
  $secs = max(0, min((int)($_POST['secs'] ?? 0), 7200)); if ($secs > (int)$c['maxsec'] + 30) fail('Vidéo trop longue pour ce concours');
  $code = preg_replace('/\D/', '', (string)($_POST['code'] ?? '')); if (strlen($code) !== 4) fail('Code de vérification manquant');
  $cons = (string)($_POST['consent'] ?? ''); if (!in_array($cons, ['15plus', 'parent'], true)) fail('Coche la case d\'accord (15 ans ou plus, ou accord d\'un parent)');
  $name = bin2hex(random_bytes(16)) . '.' . $okm[$mime]; $dir = audDir();
  if (!move_uploaded_file($f['tmp_name'], $dir . '/' . $name)) fail('Enregistrement impossible sur le serveur', 500);
  @chmod($dir . '/' . $name, 0600);
  $old = $pdo->prepare('SELECT id, file FROM mf_entries WHERE contest_id = ? AND user_id = ?'); $old->execute([$cid, $u['id']]); $o = $old->fetch();
  $pm = $mime === 'application/octet-stream' ? (preg_match('~^video/(mp4|webm|quicktime)~', (string)($_POST['mime'] ?? ''), $mm) ? 'video/' . $mm[1] : 'video/mp4') : $mime;
  if ($o) { @unlink($dir . '/' . basename($o['file'])); $pdo->prepare('UPDATE mf_entries SET surah = ?, file = ?, mime = ?, size = ?, secs = ?, code = ?, consent = ?, updated = NOW() WHERE id = ?')->execute([$su, $name, mb_substr($pm, 0, 40), $f['size'], $secs, $code, $cons, $o['id']]); $pdo->prepare('DELETE FROM mf_scores WHERE entry_id = ?')->execute([$o['id']]); }
  else $pdo->prepare('INSERT INTO mf_entries (contest_id, user_id, surah, file, mime, size, secs, code, consent) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)')->execute([$cid, $u['id'], $su, $name, mb_substr($pm, 0, 40), $f['size'], $secs, $code, $cons]);
  out(['ok' => true]);
}
case 'contest_withdraw': {
  $u = auth($pdo); $cid = (int)($in['contest'] ?? 0);
  $c = $pdo->prepare('SELECT * FROM mf_contests WHERE id = ?'); $c->execute([$cid]); $c = $c->fetch(); if (!$c || !conOpen($c)) fail('Le concours n\'est plus ouvert');
  $e = $pdo->prepare('SELECT id, file FROM mf_entries WHERE contest_id = ? AND user_id = ?'); $e->execute([$cid, $u['id']]); $e = $e->fetch();
  if ($e) { @unlink(audDir() . '/' . basename($e['file'])); $pdo->prepare('DELETE FROM mf_scores WHERE entry_id = ?')->execute([$e['id']]); $pdo->prepare('DELETE FROM mf_entries WHERE id = ?')->execute([$e['id']]); }
  out(['ok' => true]);
}
// Mélodie, sourate entière : ma meilleure récitation de chaque sourate (visible par moi seul, sur tous mes appareils)
case 'rec_put': {
  limit($pdo, 'recput', 120, 3600); $u = auth($pdo);
  $su = (int)($_POST['surah'] ?? 0); if ($su < 1 || $su > 114) fail('Sourate inconnue');
  $sc = (int)($_POST['sc'] ?? -1); if ($sc < 0 || $sc > 100) fail('Note invalide');
  $meta = (string)($_POST['meta'] ?? '{}'); if (strlen($meta) > 2000000 || !is_array(json_decode($meta, true))) fail('Données invalides');
  $old = $pdo->prepare('SELECT sc, file FROM mf_recs WHERE user_id = ? AND surah = ?'); $old->execute([$u['id'], $su]); $old = $old->fetch();
  if ($old && (int)$old['sc'] >= $sc) out(['ok' => true, 'kept' => true, 'sc' => (int)$old['sc']]);
  $f = $_FILES['audio'] ?? null; if (!$f || ($f['error'] ?? 1) !== UPLOAD_ERR_OK) fail('Enregistrement non reçu, réessaie');
  if ($f['size'] < 1000 || $f['size'] > 80 * 1024 * 1024) fail('Enregistrement trop court ou trop lourd');
  $mime = (string)(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
  $okm = ['audio/mp4' => 'm4a', 'audio/x-m4a' => 'm4a', 'video/mp4' => 'm4a', 'audio/webm' => 'webm', 'video/webm' => 'webm', 'audio/ogg' => 'ogg', 'audio/mpeg' => 'mp3', 'audio/aac' => 'aac', 'application/octet-stream' => 'bin'];
  if (!isset($okm[$mime])) fail('Format audio non reconnu');
  $name = 'r' . $u['id'] . '_' . $su . '_' . bin2hex(random_bytes(6)) . '.' . $okm[$mime];
  if (!move_uploaded_file($f['tmp_name'], audDir() . '/' . $name)) fail('Enregistrement impossible sur le serveur', 500);
  $cm = (string)($_POST['mime'] ?? ''); if (!preg_match('#^audio/[a-z0-9.+-]{1,30}(;.{0,40})?$#i', $cm)) $cm = $mime;
  $pdo->prepare('REPLACE INTO mf_recs (user_id, surah, sc, meta, file, mime, size, updated) VALUES (?, ?, ?, ?, ?, ?, ?, ?)')->execute([$u['id'], $su, $sc, $meta, $name, substr($cm, 0, 40), (int)$f['size'], (int)(microtime(true) * 1000)]);
  if ($old && $old['file'] !== '') @unlink(audDir() . '/' . basename($old['file']));
  out(['ok' => true, 'kept' => false, 'sc' => $sc]);
}
case 'rec_list': {
  $u = auth($pdo); $q = $pdo->prepare('SELECT surah, sc, meta, updated FROM mf_recs WHERE user_id = ? ORDER BY surah'); $q->execute([$u['id']]);
  out(['ok' => true, 'recs' => array_map(function ($x) { $m = json_decode($x['meta'], true) ?: []; unset($m['u']); return ['surah' => (int)$x['surah'], 'sc' => (int)$x['sc'], 'updated' => (int)$x['updated'], 'meta' => $m]; }, $q->fetchAll())]);
}
case 'rec_get': {
  $u = auth($pdo); $su = (int)($_GET['surah'] ?? 0);
  $q = $pdo->prepare('SELECT * FROM mf_recs WHERE user_id = ? AND surah = ?'); $q->execute([$u['id'], $su]); $x = $q->fetch(); if (!$x) fail('Introuvable', 404);
  if (($_GET['part'] ?? '') === 'audio') { @set_time_limit(0); $fp = audDir() . '/' . basename($x['file']); if (!is_file($fp)) fail('Fichier introuvable', 404);
    header('Content-Type: ' . $x['mime']); header('Content-Length: ' . filesize($fp)); header('Cache-Control: private, no-store'); readfile($fp); exit; }
  out(['ok' => true, 'surah' => $su, 'sc' => (int)$x['sc'], 'updated' => (int)$x['updated'], 'meta' => json_decode($x['meta'], true) ?: []]);
}
case 'rec_del': {
  $u = auth($pdo); $su = (int)($in['surah'] ?? 0);
  $q = $pdo->prepare('SELECT file FROM mf_recs WHERE user_id = ? AND surah = ?'); $q->execute([$u['id'], $su]); $x = $q->fetch();
  if ($x) { @unlink(audDir() . '/' . basename($x['file'])); $pdo->prepare('DELETE FROM mf_recs WHERE user_id = ? AND surah = ?')->execute([$u['id'], $su]); }
  out(['ok' => true]);
}
case 'contest_audio': {
  $u = auth($pdo); $id = (int)($_GET['entry'] ?? 0);
  $e = $pdo->prepare('SELECT * FROM mf_entries WHERE id = ?'); $e->execute([$id]); $e = $e->fetch(); if (!$e) fail('Introuvable', 404);
  if ((int)$e['user_id'] !== (int)$u['id'] && !isJury($pdo, (int)$e['contest_id'], (int)$u['id'])) fail('Accès réservé au jury', 403);
  sendAudio($e);
}
case 'jury_list': {
  $u = auth($pdo);
  $cs = $pdo->prepare("SELECT c.* FROM mf_contests c JOIN mf_jury j ON j.contest_id = c.id WHERE j.user_id = ? AND c.status IN ('open', 'jury') ORDER BY c.closes"); $cs->execute([$u['id']]);
  $out = [];
  foreach ($cs->fetchAll() as $c) { $r = conRow($c);
    $e = $pdo->prepare('SELECT e.id, e.surah, e.secs, e.code, s.m, s.t, s.p, s.f, s.note FROM mf_entries e LEFT JOIN mf_scores s ON s.entry_id = e.id AND s.judge = ? WHERE e.contest_id = ? ORDER BY e.id'); $e->execute([$u['id'], $c['id']]);
    $r['entries'] = array_map(function ($x, $i) { $x['num'] = $i + 1; return $x; }, $rows = $e->fetchAll(), array_keys($rows)); $out[] = $r; }
  out(['ok' => true, 'contests' => $out]);
}
case 'jury_score': {
  limit($pdo, 'jscore', 400, 3600); $u = auth($pdo); $id = (int)($in['entry'] ?? 0);
  $e = $pdo->prepare('SELECT e.contest_id, c.status FROM mf_entries e JOIN mf_contests c ON c.id = e.contest_id WHERE e.id = ?'); $e->execute([$id]); $e = $e->fetch();
  if (!$e || !isJury($pdo, (int)$e['contest_id'], (int)$u['id'])) fail('Accès réservé au jury', 403);
  if ($e['status'] === 'done') fail('Les résultats sont déjà publiés');
  [$m, $t, $p, $f, $n] = scoreIn($in);
  $pdo->prepare('REPLACE INTO mf_scores (entry_id, judge, m, t, p, f, note, updated) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())')->execute([$id, $u['id'], $m, $t, $p, $f, $n]);
  out(['ok' => true]);
}
case 'inbox': {
  $u = auth($pdo);
  $s = $pdo->prepare('SELECT id, cat, body, created, status, reply, replied FROM mf_messages WHERE user_id = ? ORDER BY id DESC LIMIT 50'); $s->execute([$u['id']]);
  out(['ok' => true, 'msgs' => $s->fetchAll()]);
}
// ---------- Administration (tableau de bord de l'administrateur)
case 'adm_state': {
  out(['ok' => true, 'ready' => cfgGet($pdo, 'adm') !== null]);
}
case 'adm_setup': {
  limit($pdo, 'admsetup', 6, 3600); sleep(1);
  if (cfgGet($pdo, 'adm') !== null) fail('Le compte administrateur existe déjà');
  if (!hash_equals((string)$cfg['pass'], (string)($in['dbpass'] ?? ''))) fail('Mot de passe de la base incorrect', 403);
  $np = (string)($in['pass'] ?? ''); if (mb_strlen($np) < 10) fail('Mot de passe administrateur : 10 caractères au moins');
  cfgSet($pdo, 'adm', password_hash($np, PASSWORD_DEFAULT));
  out(['ok' => true, 'token' => admToken($pdo)]);
}
case 'adm_login': {
  limit($pdo, 'admlogin', 8, 900); sleep(1);
  $h = cfgGet($pdo, 'adm'); if (!$h || !password_verify((string)($in['pass'] ?? ''), (string)$h)) fail('Mot de passe incorrect', 403);
  if (random_int(1, 10) === 1) $pdo->exec('DELETE FROM mf_adm WHERE created < (NOW() - INTERVAL 30 DAY)');
  out(['ok' => true, 'token' => admToken($pdo)]);
}
case 'adm_logout': {
  $hd = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
  if (preg_match('/^Admin ([a-f0-9]{64})$/', $hd, $m)) $pdo->prepare('DELETE FROM mf_adm WHERE th = ?')->execute([hash('sha256', $m[1])]);
  out(['ok' => true]);
}
case 'adm_pass': {
  admAuth($pdo); limit($pdo, 'admpass', 6, 3600);
  if (!password_verify((string)($in['old'] ?? ''), (string)cfgGet($pdo, 'adm'))) fail('Ancien mot de passe incorrect', 403);
  $np = (string)($in['new'] ?? ''); if (mb_strlen($np) < 10) fail('Nouveau mot de passe : 10 caractères au moins');
  cfgSet($pdo, 'adm', password_hash($np, PASSWORD_DEFAULT)); $pdo->exec('DELETE FROM mf_adm');
  out(['ok' => true, 'token' => admToken($pdo)]);
}
case 'adm_visits': {
  admAuth($pdo);
  $Z = new DateTimeZone('Europe/Paris'); $U = new DateTimeZone('UTC');
  $utc = fn(string $rel) => (new DateTime($rel, $Z))->setTimezone($U)->format('Y-m-d H:i:s');
  $loc = fn(string $t) => (new DateTime($t, $U))->setTimezone($Z);
  $range = in_array((int)($_GET['r'] ?? 7), [1, 7, 30, 90], true) ? (int)$_GET['r'] : 7;
  $from = $range === 1 ? $utc('today') : $utc('today -' . ($range - 1) . ' days');
  $me = array_flip((array)cfgGet($pdo, 'meDevs', [])); $showMe = !empty($_GET['me']);
  $first = []; foreach ($pdo->query('SELECT dev, MIN(t0) f FROM mf_visits GROUP BY dev') as $r) if ($showMe || !isset($me[$r['dev']])) $first[$r['dev']] = $r['f'];
  $since30 = $utc('today -29 days'); $since = min($from, $since30);
  $s = $pdo->prepare('SELECT id, dev, t0, t1, dur, pages, src, mode, os, br, tz, lang, scr FROM mf_visits WHERE t0 >= ? OR t1 >= ? ORDER BY t1 DESC'); $s->execute([$since, $since]); $all = $s->fetchAll();
  $today = $utc('today'); $live = gmdate('Y-m-d H:i:s', time() - 300); $d7 = $utc('today -6 days');
  $set = fn() => []; $K = ['live' => [], 'today' => [], 'todayV' => 0, 'newToday' => [], 'd7' => [], 'd30' => [], 'inst' => []];
  $days = []; for ($i = 29; $i >= 0; $i--) $days[(new DateTime("today -$i days", $Z))->format('Y-m-d')] = [[], []];
  $rows = []; $br = ['src' => [], 'os' => [], 'br' => [], 'tz' => [], 'pg' => []]; $hours = array_fill(0, 24, 0); $rv = 0; $rdur = 0;
  foreach ($all as $v) {
    $d = $v['dev']; if (!$showMe && isset($me[$d])) continue; $isNew = substr($first[$d] ?? $v['t0'], 0, 19) === substr($v['t0'], 0, 19);
    if ($v['t1'] >= $live) $K['live'][$d] = 1;
    if ($v['t1'] >= $today) { $K['today'][$d] = 1; if ($v['t0'] >= $today) $K['todayV']++; if (($first[$d] ?? '') >= $today) $K['newToday'][$d] = 1; }
    if ($v['t1'] >= $d7) $K['d7'][$d] = 1;
    if ($v['t1'] >= $since30) { $K['d30'][$d] = 1; if ($v['mode'] > 0) $K['inst'][$d] = 1; }
    $day = $loc($v['t0'])->format('Y-m-d'); if (isset($days[$day])) { $days[$day][0][$d] = 1; if ($isNew) $days[$day][1][$d] = 1; }
    if ($v['t1'] < $from) continue;
    $rv++; $rdur += (int)$v['dur']; $hours[(int)$loc($v['t0'])->format('G')]++;
    foreach (['src', 'os', 'br', 'tz'] as $k) $br[$k][$v[$k] ?: 'inconnu'][$d] = 1;
    foreach (array_filter(explode(' ', $v['pages'])) as $p) $br['pg'][$p][$d] = 1;
    if (!isset($rows[$d])) $rows[$d] = ['dev' => $d, 'last' => $v['t1'], 'n' => 0, 'dur' => 0, 'src' => $v['src'], 'os' => $v['os'], 'br' => $v['br'], 'tz' => $v['tz'], 'lang' => $v['lang'], 'mode' => 0, 'first' => $first[$d] ?? $v['t0'], 'srcs' => []];
    $R = &$rows[$d]; $R['n']++; $R['dur'] += (int)$v['dur']; $R['mode'] = max($R['mode'], (int)$v['mode']); $R['srcs'][$v['src']] = 1; unset($R);
  }
  $top = function (array $m, int $n = 10) { $o = array_map('count', $m); arsort($o); return array_slice(array_map(fn($k, $v) => [(string)$k, $v], array_keys($o), $o), 0, $n); };
  $f = (string)($_GET['f'] ?? 'all'); $q = strtolower(trim((string)($_GET['q'] ?? '')));
  $rows = array_values(array_filter($rows, function ($r) use ($f, $q, $today) {
    if ($f === 'new' && $r['first'] < $today) return false; if ($f === 'back' && $r['n'] < 2 && $r['first'] >= $today) return false;
    if ($f === 'inst' && !$r['mode']) return false; if ($f === 'web' && $r['mode']) return false;
    if ($q !== '' && !str_contains(strtolower($r['dev'] . ' ' . $r['os'] . ' ' . $r['br'] . ' ' . $r['tz'] . ' ' . implode(' ', array_keys($r['srcs']))), $q)) return false; return true; }));
  $page = max(0, (int)($_GET['page'] ?? 0)); $cnt = count($rows);
  $z = fn(?string $t) => $t ? str_replace(' ', 'T', $t) . 'Z' : null;
  $rows = array_map(fn($r) => ['dev' => $r['dev'], 'last' => $z($r['last']), 'first' => $z($r['first']), 'n' => $r['n'], 'dur' => $r['dur'], 'src' => $r['src'], 'srcs' => array_keys($r['srcs']), 'os' => $r['os'], 'br' => $r['br'], 'tz' => $r['tz'], 'lang' => $r['lang'], 'mode' => $r['mode'], 'live' => $r['last'] >= $live, 'me' => isset($me[$r['dev']])], array_slice($rows, $page * 50, 50));
  out(['ok' => true, 'range' => $range, 'k' => ['live' => count($K['live']), 'today' => count($K['today']), 'todayV' => $K['todayV'], 'newToday' => count($K['newToday']), 'd7' => count($K['d7']), 'd30' => count($K['d30']), 'inst' => count($K['inst']), 'visits' => $rv, 'avg' => $rv ? intdiv($rdur, $rv) : 0, 'total' => count($first)],
    'days' => array_map(fn($x) => [count($x[0]), count($x[1])], $days), 'hours' => $hours,
    'top' => ['src' => $top($br['src']), 'os' => $top($br['os']), 'br' => $top($br['br']), 'tz' => $top($br['tz']), 'pg' => $top($br['pg'], 12)], 'rows' => $rows, 'count' => $cnt, 'meN' => count($me)]);
}
case 'adm_me': {
  // Appareils de l'administrateur : retirés des chiffres pour ne pas compter ses propres visites
  admAuth($pdo);
  $dev = (string)($in['d'] ?? ''); if (!preg_match('/^[a-f0-9]{16}$/', $dev)) fail('Appareil inconnu');
  $L = array_values(array_filter((array)cfgGet($pdo, 'meDevs', []), fn($x) => is_string($x) && $x !== $dev));
  if (!empty($in['on'])) $L[] = $dev; cfgSet($pdo, 'meDevs', array_slice($L, -50));
  out(['ok' => true, 'me' => !empty($in['on'])]);
}
case 'adm_visitor': {
  admAuth($pdo);
  $dev = (string)($_GET['d'] ?? ''); if (!preg_match('/^[a-f0-9]{16}$/', $dev)) fail('Appareil inconnu');
  if (($in['del'] ?? 0) === 1) { $pdo->prepare('DELETE FROM mf_visits WHERE dev = ?')->execute([$dev]); out(['ok' => true, 'deleted' => true]); }
  $s = $pdo->prepare("SELECT DATE_FORMAT(t0, '%Y-%m-%dT%H:%i:%sZ') t0, DATE_FORMAT(t1, '%Y-%m-%dT%H:%i:%sZ') t1, dur, pages, src, mode, os, br, tz, lang, scr FROM mf_visits WHERE dev = ? ORDER BY t0 DESC LIMIT 300"); $s->execute([$dev]);
  $v = $s->fetchAll(); if (!$v) fail('Aucune visite pour cet appareil');
  $c = $pdo->prepare('SELECT COUNT(*), SUM(dur) FROM mf_visits WHERE dev = ?'); $c->execute([$dev]); [$n, $d] = $c->fetch(PDO::FETCH_NUM);
  out(['ok' => true, 'dev' => $dev, 'visits' => $v, 'n' => (int)$n, 'dur' => (int)$d, 'me' => in_array($dev, (array)cfgGet($pdo, 'meDevs', []), true)]);
}
case 'adm_stats': {
  admAuth($pdo);
  $one = fn(string $q) => (int)$pdo->query($q)->fetchColumn();
  $k = [
    'users' => $one('SELECT COUNT(*) FROM mf_users'),
    'new1' => $one('SELECT COUNT(*) FROM mf_users WHERE created >= CURDATE()'),
    'new7' => $one('SELECT COUNT(*) FROM mf_users WHERE created >= (CURDATE() - INTERVAL 6 DAY)'),
    'new30' => $one('SELECT COUNT(*) FROM mf_users WHERE created >= (CURDATE() - INTERVAL 29 DAY)'),
    'act1' => $one('SELECT COUNT(*) FROM mf_days WHERE d = CURDATE()'),
    'act7' => $one('SELECT COUNT(DISTINCT user_id) FROM mf_days WHERE d >= (CURDATE() - INTERVAL 6 DAY)'),
    'act30' => $one('SELECT COUNT(DISTINCT user_id) FROM mf_days WHERE d >= (CURDATE() - INTERVAL 29 DAY)'),
    'pts' => $one('SELECT COALESCE(SUM(total), 0) FROM mf_progress'),
    'msgNew' => $one("SELECT COUNT(*) FROM mf_messages WHERE status = 'new'"),
    'hidden' => $one('SELECT COUNT(*) FROM mf_users WHERE hidden = 1'),
  ];
  $days = []; for ($i = 29; $i >= 0; $i--) $days[gmdate('Y-m-d', time() - $i * 86400)] = [0, 0];
  foreach ($pdo->query('SELECT DATE(created) d, COUNT(*) n FROM mf_users WHERE created >= (CURDATE() - INTERVAL 29 DAY) GROUP BY d') as $r) if (isset($days[$r['d']])) $days[$r['d']][0] = (int)$r['n'];
  foreach ($pdo->query('SELECT d, COUNT(*) n FROM mf_days WHERE d >= (CURDATE() - INTERVAL 29 DAY) GROUP BY d') as $r) if (isset($days[$r['d']])) $days[$r['d']][1] = (int)$r['n'];
  $lvC = []; $rcC = []; $withDip = 0; $withRc = 0; $hafiz = 0; $rcTot = 0;
  foreach ($pdo->query('SELECT state FROM mf_progress ORDER BY updated DESC LIMIT 5000') as $r) {
    $x = summ($r['state']);
    if ($x['lv']) $withDip++; foreach ($x['lv'] as $l) $lvC[$l] = ($lvC[$l] ?? 0) + 1;
    if ($x['rc']) $withRc++; $rcTot += count($x['rc']); if (count($x['rc']) >= 114) $hafiz++;
    foreach ($x['rc'] as $su) $rcC[$su] = ($rcC[$su] ?? 0) + 1;
  }
  ksort($lvC); arsort($rcC);
  $top = $pdo->prepare('SELECT u.id, u.pseudo, u.av, u.title, p.n FROM mf_points p JOIN mf_users u ON u.id = p.user_id WHERE p.wk = ? AND p.n > 0 ORDER BY p.n DESC LIMIT 10'); $top->execute([week()]);
  out(['ok' => true, 'k' => $k, 'days' => $days, 'dip' => ['users' => $withDip, 'levels' => $lvC], 'rec' => ['users' => $withRc, 'total' => $rcTot, 'hafiz' => $hafiz, 'top' => array_slice($rcC, 0, 10, true)], 'week' => week(), 'top' => $top->fetchAll()]);
}
case 'adm_users': {
  admAuth($pdo);
  $q = trim((string)($_GET['q'] ?? '')); $sort = (string)($_GET['sort'] ?? 'recent'); $page = max(0, (int)($_GET['page'] ?? 0));
  $ord = ['recent' => 'u.id DESC', 'seen' => 'u.seen IS NULL, u.seen DESC', 'points' => 'total DESC', 'week' => 'wk DESC', 'pseudo' => 'u.pseudo_n ASC'][$sort] ?? 'u.id DESC';
  $where = $q !== '' ? 'WHERE (u.pseudo_n LIKE ? OR u.email LIKE ?)' : ''; $args = $q !== '' ? ['%' . norm($q) . '%', '%' . emailN($q) . '%'] : [];
  $c = $pdo->prepare("SELECT COUNT(*) FROM mf_users u $where"); $c->execute($args);
  $s = $pdo->prepare("SELECT u.id, u.pseudo, u.av, u.title, u.email, u.email_ok, u.hidden, u.created, u.seen, COALESCE(g.total, 0) total, COALESCE(p.n, 0) wk, g.state FROM mf_users u LEFT JOIN mf_progress g ON g.user_id = u.id LEFT JOIN mf_points p ON p.user_id = u.id AND p.wk = '" . week() . "' $where ORDER BY $ord LIMIT 50 OFFSET " . ($page * 50));
  $s->execute($args);
  $rows = array_map(function ($r) { $x = summ($r['state']); unset($r['state']); $r['lv'] = count($x['lv']); $r['rc'] = count($x['rc']); $r['bd'] = $x['bd']; $r['days'] = $x['days']; return $r; }, $s->fetchAll());
  out(['ok' => true, 'count' => (int)$c->fetchColumn(), 'rows' => $rows]);
}
case 'adm_user': {
  admAuth($pdo);
  $id = (int)($_GET['id'] ?? $in['id'] ?? 0);
  $s = $pdo->prepare('SELECT u.id, u.pseudo, u.av, u.title, u.email, u.email_ok, u.hidden, u.created, u.seen, g.total, g.state, g.updated FROM mf_users u LEFT JOIN mf_progress g ON g.user_id = u.id WHERE u.id = ?'); $s->execute([$id]);
  $u = $s->fetch(); if (!$u) fail('Utilisateur introuvable', 404);
  $op = (string)($in['op'] ?? '');
  if ($op === 'hide' || $op === 'show') { $pdo->prepare('UPDATE mf_users SET hidden = ? WHERE id = ?')->execute([$op === 'hide' ? 1 : 0, $id]); out(['ok' => true]); }
  if ($op === 'rename') {
    $p = trim((string)($in['pseudo'] ?? '')); if (!preg_match('/^[\p{L}\p{N}_ .\-]{3,20}$/u', $p)) fail('Pseudo : 3 à 20 lettres, chiffres, espace, point, tiret');
    try { $pdo->prepare('UPDATE mf_users SET pseudo = ?, pseudo_n = ? WHERE id = ?')->execute([$p, norm($p), $id]); } catch (PDOException $e) { fail('Ce pseudo est déjà pris'); }
    out(['ok' => true]);
  }
  if ($op === 'title') { $t = mb_substr(trim((string)($in['title'] ?? '')), 0, 30); $pdo->prepare('UPDATE mf_users SET title = ? WHERE id = ?')->execute([$t, $id]); out(['ok' => true]); }
  if ($op === 'newcode') {
    $alpha = 'abcdefghjkmnpqrstuvwxyz23456789'; $code = ''; for ($i = 0; $i < 10; $i++) $code .= $alpha[random_int(0, strlen($alpha) - 1)];
    $pdo->prepare('UPDATE mf_users SET code_hash = ? WHERE id = ?')->execute([password_hash($code, PASSWORD_DEFAULT), $id]);
    $pdo->prepare('DELETE FROM mf_sessions WHERE user_id = ?')->execute([$id]);
    out(['ok' => true, 'code' => $code]);
  }
  if ($op === 'delete') {
    $pdo->prepare('UPDATE mf_messages SET user_id = NULL WHERE user_id = ?')->execute([$id]);
    $pdo->prepare('DELETE FROM mf_days WHERE user_id = ?')->execute([$id]);
    delEntries($pdo, 'user_id = ?', [$id]); $pdo->prepare('DELETE FROM mf_jury WHERE user_id = ?')->execute([$id]);
    $pdo->prepare('DELETE FROM mf_users WHERE id = ?')->execute([$id]); out(['ok' => true]);
  }
  $x = summ($u['state']); $stj = $u['state'] ? json_decode($u['state'], true) : []; unset($u['state']);
  $x['pref'] = $stj['pref'] ?? null; $x['dname'] = mb_substr((string)($stj['dname'] ?? ''), 0, 60); $x['words'] = is_array($stj['c'] ?? null) ? count(array_filter($stj['c'], fn($c) => is_array($c) && ($c['b'] ?? 0) >= 2)) : 0; $x['streakDays'] = count((array)($stj['days'] ?? []));
  $pc = $pdo->prepare('SELECT COUNT(*) FROM mf_push WHERE user_id = ?'); $pc->execute([$id]); $x['push'] = (int)$pc->fetchColumn();
  $d = $pdo->prepare('SELECT d FROM mf_days WHERE user_id = ? AND d >= (CURDATE() - INTERVAL 89 DAY) ORDER BY d'); $d->execute([$id]);
  $w = $pdo->prepare('SELECT wk, n FROM mf_points WHERE user_id = ? ORDER BY wk DESC LIMIT 12'); $w->execute([$id]);
  $m = $pdo->prepare('SELECT id, cat, body, created, status, reply FROM mf_messages WHERE user_id = ? ORDER BY id DESC LIMIT 20'); $m->execute([$id]);
  out(['ok' => true, 'u' => $u, 'sum' => $x, 'days' => array_column($d->fetchAll(), 'd'), 'weeks' => $w->fetchAll(), 'msgs' => $m->fetchAll()]);
}
case 'adm_msgs': {
  admAuth($pdo);
  $f = (string)($_GET['f'] ?? 'open'); $where = ['open' => "WHERE status IN ('new','read')", 'new' => "WHERE status = 'new'", 'done' => "WHERE status = 'done'", 'all' => ''][$f] ?? '';
  $cat = (string)($_GET['cat'] ?? ''); $args = [];
  if (isset(CATS[$cat])) { $where .= ($where ? ' AND' : 'WHERE') . ' cat = ?'; $args[] = $cat; }
  $s = $pdo->prepare("SELECT id, user_id, pseudo, cat, body, created, status, reply, replied FROM mf_messages $where ORDER BY id DESC LIMIT 200"); $s->execute($args);
  $c = $pdo->query("SELECT status, COUNT(*) n FROM mf_messages GROUP BY status")->fetchAll();
  out(['ok' => true, 'msgs' => $s->fetchAll(), 'counts' => array_column($c, 'n', 'status')]);
}
case 'adm_msg': {
  admAuth($pdo);
  $id = (int)($in['id'] ?? 0); $op = (string)($in['op'] ?? '');
  if ($op === 'delete') { $pdo->prepare('DELETE FROM mf_messages WHERE id = ?')->execute([$id]); out(['ok' => true]); }
  if ($op === 'reply') {
    $r = trim((string)($in['reply'] ?? '')); if (mb_strlen($r) < 2 || mb_strlen($r) > 4000) fail('Réponse vide ou trop longue');
    $pdo->prepare("UPDATE mf_messages SET reply = ?, replied = NOW(), status = 'done' WHERE id = ?")->execute([$r, $id]); out(['ok' => true]);
  }
  if (in_array($op, ['new', 'read', 'done'], true)) { $pdo->prepare('UPDATE mf_messages SET status = ? WHERE id = ?')->execute([$op, $id]); out(['ok' => true]); }
  fail('Action inconnue');
}
case 'adm_send': {
  admAuth($pdo); @set_time_limit(300);
  $t = mb_substr(trim((string)($in['title'] ?? '')), 0, 80); $b = mb_substr(trim((string)($in['body'] ?? '')), 0, 3000); $l = mb_substr(trim((string)($in['link'] ?? '')), 0, 200);
  if ($t === '' || $b === '') fail('Titre et message obligatoires');
  if ($l !== '' && !preg_match('~^(#[\w-]{1,40}|https://[^\s<>"]{3,190})$~u', $l)) fail('Lien : une page de l\'appli (#reciter) ou une adresse https://');
  $to = $in['to'] ?? 'all'; $uid = $to === 'all' ? null : (int)$to; $one = null; $service = $uid !== null && !empty($in['service']);
  if ($uid !== null) { $c = $pdo->prepare('SELECT id, pseudo, email, email_ok, news, news_at FROM mf_users WHERE id = ?'); $c->execute([$uid]); $one = $c->fetch(); if (!$one) fail('Utilisateur introuvable'); }
  // Aperçu : l'e-mail exactement comme il partira, et le texte pour SMS ou WhatsApp
  if (!empty($in['preview'])) { $ps = $one['pseudo'] ?? 'Ikram'; [$mt, $mh] = teamMail(fillVars($t, $ps), fillVars($b, $ps), $l, str_repeat('0', 32), $service ? 'service' : 'news', date('d/m/Y'));
    out(['ok' => true, 'html' => $mh, 'sms' => fillVars($t, $ps) . "\n\n" . fillVars($b, $ps) . "\n\n" . linkAbs($l) . "\nL'équipe Miftâh"]); }
  $res = ['note' => 0, 'sent' => 0, 'failed' => 0, 'removed' => 0, 'subs' => 0, 'mail' => 0, 'mailFail' => 0, 'mailSkip' => 0];
  if (!empty($in['note'])) { $pdo->prepare('INSERT INTO mf_notes (user_id, title, body, link) VALUES (?, ?, ?, ?)')->execute([$uid, $t, $b, $l]); $res['note'] = (int)$pdo->lastInsertId(); }
  if (!empty($in['push'])) {
    $v = vapid($pdo); $q = $uid === null ? $pdo->query('SELECT p.eh, p.ep, p.p256dh, p.auth, u.pseudo FROM mf_push p LEFT JOIN mf_users u ON u.id = p.user_id') : $pdo->prepare('SELECT p.eh, p.ep, p.p256dh, p.auth, u.pseudo FROM mf_push p JOIN mf_users u ON u.id = p.user_id WHERE p.user_id = ?');
    if ($uid !== null) $q->execute([$uid]);
    foreach ($q->fetchAll() as $sub) { $res['subs']++; $ps = $sub['pseudo'] ?? null;
      $payload = json_encode(['title' => fillVars($t, $ps), 'body' => mb_substr(fillVars($b, $ps), 0, 400), 'url' => $l !== '' ? ($l[0] === '#' ? './' . $l : $l) : './', 'tag' => 'n' . $res['note']], JSON_UNESCAPED_UNICODE);
      $code = pushOne($v, $sub, $payload);
      if ($code >= 200 && $code < 300) $res['sent']++; else { $res['failed']++; if ($code === 404 || $code === 410) { $pdo->prepare('DELETE FROM mf_push WHERE eh = ?')->execute([$sub['eh']]); $res['removed']++; } } }
  }
  if (!empty($in['mail'])) {
    // RGPD : à tout le monde, seulement ceux qui ont accepté les nouvelles ; à une personne, il faut son accord ou un message de service
    if ($uid === null) $rows = $pdo->query('SELECT id, pseudo, email, news_at FROM mf_users WHERE news = 1 AND email_ok = 1 AND email IS NOT NULL')->fetchAll();
    else { $rows = []; if ((int)$one['email_ok'] && $one['email'] && ((int)$one['news'] || $service)) $rows[] = $one; else $res['mailSkip'] = 1; }
    foreach ($rows as $r) { [$mt, $mh, $xh] = teamMail(fillVars($t, $r['pseudo']), fillVars($b, $r['pseudo']), $l, utok($pdo, (int)$r['id']), $service ? 'service' : 'news', $r['news_at'] ? date('d/m/Y', strtotime((string)$r['news_at'])) : '');
      if (sendMail($pdo, (string)$r['email'], fillVars($t, $r['pseudo']), $mt, $mh, $xh)) $res['mail']++; else $res['mailFail']++;
      if (count($rows) > 20) usleep(300000); }
  }
  $ch = implode(',', array_keys(array_filter(['appli' => !empty($in['note']), 'push' => !empty($in['push']), 'mail' => !empty($in['mail'])])));
  $pdo->prepare('INSERT INTO mf_sendlog (target, title, chans, n_push, n_mail, n_fail) VALUES (?, ?, ?, ?, ?, ?)')->execute([$uid === null ? 'tous' : mb_substr((string)$one['pseudo'], 0, 40), $t, $ch, $res['sent'], $res['mail'], $res['failed'] + $res['mailFail']]);
  out(['ok' => true] + $res);
}
case 'adm_tpl': {
  // Modèles de messages enregistrés par l'administrateur
  admAuth($pdo); $L = cfgGet($pdo, 'tpl', []); if (!is_array($L)) $L = [];
  if (isset($in['save'])) { $x = (array)$in['save']; $n = mb_substr(trim((string)($x['name'] ?? '')), 0, 40); if ($n === '') fail('Donne un nom au modèle');
    $it = ['id' => preg_match('/^[a-z0-9]{8}$/', (string)($x['id'] ?? '')) ? $x['id'] : bin2hex(random_bytes(4)), 'name' => $n, 'title' => mb_substr((string)($x['title'] ?? ''), 0, 80), 'body' => mb_substr((string)($x['body'] ?? ''), 0, 3000), 'link' => mb_substr((string)($x['link'] ?? ''), 0, 200), 'service' => !empty($x['service'])];
    $L = array_values(array_filter($L, fn($y) => ($y['id'] ?? '') !== $it['id'])); $L[] = $it; if (count($L) > 60) fail('60 modèles au plus'); cfgSet($pdo, 'tpl', $L); out(['ok' => true, 'tpl' => $L, 'id' => $it['id']]); }
  if (isset($in['del'])) { $L = array_values(array_filter($L, fn($y) => ($y['id'] ?? '') !== (string)$in['del'])); cfgSet($pdo, 'tpl', $L); }
  out(['ok' => true, 'tpl' => $L]);
}
case 'adm_notes': {
  admAuth($pdo);
  if (!empty($in['del'])) { $pdo->prepare('DELETE FROM mf_notes WHERE id = ?')->execute([(int)$in['del']]); out(['ok' => true]); }
  $s = $pdo->query('SELECT n.id, n.title, n.body, n.link, n.created, n.user_id, u.pseudo FROM mf_notes n LEFT JOIN mf_users u ON u.id = n.user_id ORDER BY n.id DESC LIMIT 100');
  out(['ok' => true, 'notes' => $s->fetchAll(), 'subs' => (int)$pdo->query('SELECT COUNT(*) FROM mf_push')->fetchColumn(), 'subsUsers' => (int)$pdo->query('SELECT COUNT(DISTINCT user_id) FROM mf_push WHERE user_id IS NOT NULL')->fetchColumn(), 'newsOk' => (int)$pdo->query('SELECT COUNT(*) FROM mf_users WHERE news = 1 AND email_ok = 1')->fetchColumn(), 'mailOk' => (int)$pdo->query('SELECT COUNT(*) FROM mf_users WHERE email_ok = 1')->fetchColumn(), 'smtp' => (bool)(cfgGet($pdo, 'smtp', [])['pass'] ?? false), 'log' => $pdo->query('SELECT created, target, title, chans, n_push, n_mail, n_fail FROM mf_sendlog ORDER BY id DESC LIMIT 30')->fetchAll()]);
}
case 'adm_mail': {
  admAuth($pdo);
  if (isset($in['smtp'])) { $c = (array)$in['smtp']; $old = cfgGet($pdo, 'smtp', []);
    $new = ['host' => trim((string)($c['host'] ?? 'smtp.hostinger.com')) ?: 'smtp.hostinger.com', 'port' => (int)($c['port'] ?? 465) ?: 465, 'user' => trim((string)($c['user'] ?? '')), 'pass' => (string)($c['pass'] ?? '') !== '' ? (string)$c['pass'] : (string)($old['pass'] ?? '')];
    if ($new['user'] !== '' && !emailOk($new['user'])) fail('Adresse d\'envoi invalide');
    cfgSet($pdo, 'smtp', $new); }
  if (!empty($in['test'])) { $to = emailN((string)$in['test']); if (!emailOk($to)) fail('Adresse de test invalide'); [$t, $h] = codeMail('123456', 'tester l\'envoi des e-mails'); out(['ok' => true, 'sent' => sendMail($pdo, $to, 'Test Miftâh', $t, $h)]); }
  $c = cfgGet($pdo, 'smtp', []); out(['ok' => true, 'smtp' => ['host' => $c['host'] ?? 'smtp.hostinger.com', 'port' => $c['port'] ?? 465, 'user' => $c['user'] ?? '', 'hasPass' => !empty($c['pass'])], 'verified' => (int)$pdo->query('SELECT COUNT(*) FROM mf_users WHERE email_ok = 1')->fetchColumn()]);
}
case 'adm_sms': {
  admAuth($pdo); $old = cfgGet($pdo, 'sms', []);
  if (isset($in['sms'])) { $c = (array)$in['sms'];
    $url = trim((string)($c['url'] ?? '')); if ($url !== '' && !preg_match('~^https://[^\s"<>]{4,200}$~', $url)) fail('Adresse du serveur : https://…');
    $pre = array_values(array_filter(array_map(fn($x) => preg_replace('/[^\d+]/', '', (string)$x), (array)($c['pre'] ?? ['+336', '+337'])), fn($x) => preg_match('/^\+\d{1,6}$/', $x)));
    cfgSet($pdo, 'sms', ['on' => !empty($c['on']), 'url' => $url, 'user' => trim((string)($c['user'] ?? '')), 'pass' => (string)($c['pass'] ?? '') !== '' ? (string)$c['pass'] : (string)($old['pass'] ?? ''), 'max' => max(5, min(1000, (int)($c['max'] ?? 100))), 'mailBackup' => !empty($c['mailBackup']), 'pre' => $pre ?: ['+336', '+337']]); }
  if (!empty($in['test'])) { $ph = phoneN((string)$in['test']); if ($ph === '') fail('Numéro de test invalide'); if (!smsReady($pdo)) fail('Active les SMS et renseigne l\'identifiant et le mot de passe');
    out(['ok' => true, 'sent' => smsSend($pdo, $ph, 'Miftâh : test du téléphone relais réussi.', 'test')]); }
  $c = cfgGet($pdo, 'sms', []);
  out(['ok' => true, 'sms' => ['on' => !empty($c['on']), 'url' => $c['url'] ?? '', 'user' => $c['user'] ?? '', 'hasPass' => !empty($c['pass']), 'max' => (int)($c['max'] ?? 100), 'mailBackup' => !empty($c['mailBackup']), 'pre' => $c['pre'] ?? ['+336', '+337']],
    'today' => (int)$pdo->query('SELECT COUNT(*) FROM mf_smslog WHERE created > CURDATE()')->fetchColumn(), 'fails' => (int)$pdo->query('SELECT COUNT(*) FROM mf_smslog WHERE created > CURDATE() AND ok = 0')->fetchColumn(), 'phones' => (int)$pdo->query('SELECT COUNT(*) FROM mf_users WHERE phone_ok = 1')->fetchColumn()]);
}
case 'adm_contests': {
  admAuth($pdo);
  if (!empty($in['del'])) { $cid = (int)$in['del'];
    $fs = $pdo->prepare('SELECT id, file FROM mf_entries WHERE contest_id = ?'); $fs->execute([$cid]);
    foreach ($fs->fetchAll() as $x) { @unlink(audDir() . '/' . basename($x['file'])); $pdo->prepare('DELETE FROM mf_scores WHERE entry_id = ?')->execute([$x['id']]); }
    $pdo->prepare('DELETE FROM mf_entries WHERE contest_id = ?')->execute([$cid]); $pdo->prepare('DELETE FROM mf_jury WHERE contest_id = ?')->execute([$cid]); $pdo->prepare('DELETE FROM mf_contests WHERE id = ?')->execute([$cid]); out(['ok' => true]); }
  if (isset($in['save'])) { $c = (array)$in['save'];
    $t = mb_substr(trim((string)($c['title'] ?? '')), 0, 120); if ($t === '') fail('Titre obligatoire');
    $su = array_values(array_unique(array_filter(array_map('intval', (array)($c['surahs'] ?? [])), fn($x) => $x >= 1 && $x <= 114)));
    $op = strtotime((string)($c['opens'] ?? '')); $cl = strtotime((string)($c['closes'] ?? '')); if (!$op || !$cl || $cl <= $op) fail('Dates invalides : la fin doit être après le début');
    $stt = in_array($c['status'] ?? '', ['draft', 'open', 'jury', 'done'], true) ? $c['status'] : 'draft';
    $v = [$t, mb_substr(trim((string)($c['descr'] ?? '')), 0, 5000), json_encode($su), date('Y-m-d H:i:s', $op), date('Y-m-d H:i:s', $cl), $stt, mb_substr(trim((string)($c['prize'] ?? '')), 0, 300), max(60, min(3600, (int)($c['maxsec'] ?? 900)))];
    if (!empty($c['id'])) { $v[] = (int)$c['id']; $pdo->prepare('UPDATE mf_contests SET title = ?, descr = ?, surahs = ?, opens = ?, closes = ?, status = ?, prize = ?, maxsec = ? WHERE id = ?')->execute($v); out(['ok' => true, 'id' => (int)$c['id']]); }
    $pdo->prepare('INSERT INTO mf_contests (title, descr, surahs, opens, closes, status, prize, maxsec) VALUES (?, ?, ?, ?, ?, ?, ?, ?)')->execute($v); out(['ok' => true, 'id' => (int)$pdo->lastInsertId()]); }
  $old = $pdo->query("SELECT e.id, e.file FROM mf_entries e JOIN mf_contests c ON c.id = e.contest_id WHERE e.file <> '' AND c.closes < (NOW() - INTERVAL 180 DAY)")->fetchAll();
  foreach ($old as $x) { @unlink(audDir() . '/' . basename($x['file'])); $pdo->prepare("UPDATE mf_entries SET file = '' WHERE id = ?")->execute([$x['id']]); }
  $rows = $pdo->query('SELECT c.*, (SELECT COUNT(*) FROM mf_entries e WHERE e.contest_id = c.id) n, (SELECT COUNT(*) FROM mf_jury j WHERE j.contest_id = c.id) nj FROM mf_contests c ORDER BY c.id DESC')->fetchAll();
  out(['ok' => true, 'contests' => array_map(fn($c) => conRow($c) + ['count' => (int)$c['n'], 'jury' => (int)$c['nj']], $rows)]);
}
case 'adm_contest': {
  admAuth($pdo); $cid = (int)($_GET['id'] ?? $in['id'] ?? 0);
  $c = $pdo->prepare('SELECT * FROM mf_contests WHERE id = ?'); $c->execute([$cid]); $c = $c->fetch(); if (!$c) fail('Concours introuvable', 404);
  if (!empty($in['jury_add'])) { $s = $pdo->prepare('SELECT id FROM mf_users WHERE pseudo_n = ?'); $s->execute([norm((string)$in['jury_add'])]); $jid = $s->fetchColumn(); if (!$jid) fail('Nom d\'utilisateur introuvable');
    $pdo->prepare('INSERT IGNORE INTO mf_jury (contest_id, user_id) VALUES (?, ?)')->execute([$cid, $jid]); out(['ok' => true]); }
  if (!empty($in['jury_del'])) { $pdo->prepare('DELETE FROM mf_jury WHERE contest_id = ? AND user_id = ?')->execute([$cid, (int)$in['jury_del']]); out(['ok' => true]); }
  if (!empty($in['score'])) { $sc = (array)$in['score']; [$m, $t, $p, $f, $n] = scoreIn($sc);
    $pdo->prepare('REPLACE INTO mf_scores (entry_id, judge, m, t, p, f, note, updated) VALUES (?, 0, ?, ?, ?, ?, ?, NOW())')->execute([(int)$sc['entry'], $m, $t, $p, $f, $n]); out(['ok' => true]); }
  if (isset($in['publish'])) {
    $ranks = (array)$in['publish']; $pdo->prepare('UPDATE mf_entries SET rnk = NULL WHERE contest_id = ?')->execute([$cid]);
    foreach ($ranks as $eid => $rk) { $rk = (int)$rk; if ($rk >= 1 && $rk <= 100) $pdo->prepare('UPDATE mf_entries SET rnk = ? WHERE id = ? AND contest_id = ?')->execute([$rk, (int)$eid, $cid]); }
    $pdo->prepare("UPDATE mf_contests SET status = 'done', results_at = NOW() WHERE id = ?")->execute([$cid]);
    $us = $pdo->prepare('SELECT user_id, rnk FROM mf_entries WHERE contest_id = ?'); $us->execute([$cid]); $sent = 0;
    foreach ($us->fetchAll() as $x) { $r = (int)$x['rnk'];
      $b = $r >= 1 && $r <= 3 ? 'Félicitations, tu as obtenu la ' . RANKW[$r] . ' ! Ton diplôme de lauréat t\'attend.' : 'Merci pour ta participation : ton attestation t\'attend. Qu\'Allah accepte ta récitation.';
      $pdo->prepare('INSERT INTO mf_notes (user_id, title, body, link) VALUES (?, ?, ?, ?)')->execute([(int)$x['user_id'], 'Résultats : ' . mb_substr($c['title'], 0, 60), $b, '#concours-' . $cid]); $sent++; }
    out(['ok' => true, 'notified' => $sent]); }
  $e = $pdo->prepare('SELECT e.id, e.user_id, e.surah, e.secs, e.size, e.code, e.consent, e.rnk, e.created, e.updated, u.pseudo, u.av, u.title, u.email, g.state FROM mf_entries e JOIN mf_users u ON u.id = e.user_id LEFT JOIN mf_progress g ON g.user_id = u.id WHERE e.contest_id = ? ORDER BY e.id'); $e->execute([$cid]);
  $ents = [];
  foreach ($e->fetchAll() as $x) { $st2 = $x['state'] ? json_decode($x['state'], true) : []; unset($x['state']); $x['dname'] = mb_substr((string)($st2['dname'] ?? ''), 0, 60);
    $sc = $pdo->prepare('SELECT s.judge, s.m, s.t, s.p, s.f, s.note, COALESCE(u.pseudo, \'Administrateur\') who FROM mf_scores s LEFT JOIN mf_users u ON u.id = s.judge WHERE s.entry_id = ?'); $sc->execute([$x['id']]);
    $x['scores'] = $sc->fetchAll(); $tot = array_map(fn($s2) => (int)$s2['m'] + (int)$s2['t'] + (int)$s2['p'] + (int)$s2['f'], $x['scores']); $x['avg'] = $tot ? round(array_sum($tot) / count($tot), 2) : null; $ents[] = $x; }
  $j = $pdo->prepare('SELECT u.id, u.pseudo FROM mf_jury j JOIN mf_users u ON u.id = j.user_id WHERE j.contest_id = ?'); $j->execute([$cid]);
  out(['ok' => true, 'c' => conRow($c), 'entries' => $ents, 'jury' => $j->fetchAll()]);
}
case 'adm_audio': {
  admAuth($pdo); $e = $pdo->prepare('SELECT * FROM mf_entries WHERE id = ?'); $e->execute([(int)($_GET['entry'] ?? 0)]); $e = $e->fetch(); if (!$e) fail('Introuvable', 404); sendAudio($e);
}
case 'adm_push': {
  admAuth($pdo);
  $subs = cfgGet($pdo, 'admpush', []);
  if (!empty($in['test'])) { admNotify($pdo, '🔔 Notifications actives', 'Tu seras prévenu à chaque nouveau compte sur Miftâh.'); out(['ok' => true, 'n' => count($subs)]); }
  $ep = (string)($in['ep'] ?? '');
  if ($ep === '') out(['ok' => true, 'n' => count($subs)]);
  if (!preg_match(PUSHHOSTS, $ep) || strlen($ep) > 1000) fail('Adresse de notification refusée');
  $subs = array_values(array_filter($subs, fn($s) => ($s['ep'] ?? '') !== $ep));
  if (empty($in['off'])) {
    $p = (string)($in['p256dh'] ?? ''); $au = (string)($in['auth'] ?? '');
    if (strlen(b64ud($p)) !== 65 || strlen(b64ud($au)) !== 16) fail('Clés de notification invalides');
    $subs[] = ['ep' => $ep, 'p256dh' => $p, 'auth' => $au]; $subs = array_slice($subs, -10);
  }
  cfgSet($pdo, 'admpush', $subs);
  out(['ok' => true, 'n' => count($subs)]);
}
case 'adm_cfg': {
  admAuth($pdo);
  if (($in['pub'] ?? null) !== null) {
    $p = $in['pub']; if (!is_array($p)) fail('Réglages illisibles');
    $a2 = (array)($p['ann'] ?? []);
    $ann = ['on' => !empty($a2['on']), 'txt' => mb_substr(trim((string)($a2['txt'] ?? '')), 0, 300), 'link' => mb_substr(trim((string)($a2['link'] ?? '')), 0, 200), 'lbl' => mb_substr(trim((string)($a2['lbl'] ?? '')), 0, 40), 'tone' => in_array($a2['tone'] ?? '', ['or', 'vert', 'rouge'], true) ? $a2['tone'] : 'or'];
    if ($ann['link'] !== '' && !preg_match('~^(#[\w-]{1,40}|https://[^\s<>"]{3,190})$~u', $ann['link'])) fail('Lien : une page de l\'appli (#reciter) ou une adresse https://');
    $tiles = []; foreach ((array)($p['tiles'] ?? []) as $t) if (is_array($t) && preg_match('/^[a-z]{2,12}$/', (string)($t['k'] ?? ''))) $tiles[] = ['k' => $t['k'], 'on' => !empty($t['on'])];
    $pub = ['ann' => $ann, 'tiles' => array_slice($tiles, 0, 12), 'v' => time()];
    cfgSet($pdo, 'pub', $pub); out(['ok' => true, 'pub' => $pub]);
  }
  out(['ok' => true, 'pub' => cfgGet($pdo, 'pub', new stdClass())]);
}
default: fail('Action inconnue', 404);
}
