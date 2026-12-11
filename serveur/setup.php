<?php
// Miftâh : mise en route du serveur, une seule fois.
// Demande le mot de passe MySQL, vérifie qu'il ouvre bien la base, écrit le fichier de réglages
// hors du dossier public, puis se bloque : dès que le fichier existe, cette page ne fait plus rien.
declare(strict_types=1);
header('Content-Type: text/html; charset=utf-8');
header('X-Frame-Options: DENY');
header('Cache-Control: no-store');

const DB_NAME = 'u495311222_miftah';
const DB_USER = 'u495311222_khalid44';
const ORIGINS = ['https://miftahcoran.fr', 'https://www.miftahcoran.fr', 'https://khalidawi44.github.io'];

$out = dirname(__DIR__, 2) . '/miftah-config.php';
$in  = __DIR__ . '/config.php';
$msg = ''; $ok = false;

function page(string $body): never {
  echo '<!doctype html><html lang="fr"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Miftâh : mise en route</title>'
    . '<style>body{font:17px/1.5 system-ui,sans-serif;background:#141d45;color:#f4efe4;margin:0;padding:24px}main{max-width:460px;margin:auto;background:#1f2a5c;border:2px solid #d4a83a;border-radius:16px;padding:22px}'
    . 'h1{font-size:22px;color:#f3d27a;margin:0 0 12px}input{width:100%;box-sizing:border-box;font-size:18px;padding:12px;border-radius:10px;border:1px solid #d4a83a;margin:8px 0 14px}'
    . 'button{width:100%;font-size:18px;font-weight:700;padding:13px;border:0;border-radius:12px;background:#d4a83a;color:#141a2e}.e{color:#ffb4a8}.k{color:#9be7b8}small{color:#cfd6f5}</style>'
    . '<main>' . $body . '</main></html>';
  exit;
}

if (is_file($out) || is_file($in)) {
  page('<h1>Serveur déjà réglé</h1><p class="k">Le fichier de réglages existe. Cette page est désactivée.</p><p><small>Pour changer le mot de passe, supprime d\'abord le fichier miftah-config.php dans le gestionnaire de fichiers.</small></p>');
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
  sleep(2); // ralentit les essais au hasard
  $pass = (string)($_POST['p'] ?? '');
  try {
    new PDO('mysql:host=localhost;dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 5]);
    $cfg = "<?php\n// Réglages de Miftâh (créé par setup.php). Ne jamais publier ce fichier.\nreturn " . var_export([
      'dsn' => 'mysql:host=localhost;dbname=' . DB_NAME . ';charset=utf8mb4',
      'user' => DB_USER,
      'pass' => $pass,
      'origins' => ORIGINS,
    ], true) . ";\n";
    $target = is_writable(dirname($out)) ? $out : $in;
    if (@file_put_contents($target, $cfg, LOCK_EX) === false) throw new RuntimeException('ecriture');
    @chmod($target, 0600);
    $where = $target === $out ? 'à côté de public_html (hors du site, le plus sûr)' : 'dans public_html/serveur (protégé)';
    page('<h1>C\'est fait</h1><p class="k">Le mot de passe ouvre bien la base. Le fichier de réglages est créé ' . $where . '.</p><p>Cette page est maintenant désactivée. Tu peux revenir dans la conversation.</p>');
  } catch (PDOException $e) {
    $msg = '<p class="e">Ce mot de passe n\'ouvre pas la base. Vérifie-le, ou choisis-en un nouveau dans hPanel (flèche à côté de phpMyAdmin).</p>';
  } catch (Throwable $e) {
    $msg = '<p class="e">Le mot de passe est bon, mais le fichier n\'a pas pu être écrit sur le serveur.</p>';
  }
}

page('<h1>Mise en route de Miftâh</h1><p>Base : <b>' . DB_NAME . '</b><br>Utilisateur : <b>' . DB_USER . '</b></p>' . $msg
  . '<form method="post" autocomplete="off"><label>Mot de passe MySQL de cet utilisateur<input type="password" name="p" required autofocus></label>'
  . '<button>Enregistrer</button></form><p><small>Le mot de passe est vérifié puis gardé sur ton serveur seulement. Une fois le réglage fait, cette page se bloque.</small></p>');
