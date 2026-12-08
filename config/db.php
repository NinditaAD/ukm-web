<?php
// Konfigurasi koneksi PostgreSQL (Supabase) + fallback environment variable untuk hosting
if (file_exists(__DIR__ . '/db.local.php')) {
  require __DIR__ . '/db.local.php';
}

if (!defined('WA_NUMBER')) define('WA_NUMBER', getenv('WA_NUMBER') ?: '6281234567890');
if (!defined('CONTACT_EMAIL')) define('CONTACT_EMAIL', getenv('CONTACT_EMAIL') ?: 'kelapaaren.handycraft@example.com');
if (!defined('SITE_NAME')) define('SITE_NAME', getenv('SITE_NAME') ?: 'Kelapa Aren Handy Craft');

$dbUrl = getenv('DATABASE_URL') ?: '';
if ($dbUrl !== '') {
  $p = parse_url($dbUrl);
  $host = $p['host'] ?? 'localhost';
  $port = (string)($p['port'] ?? '5432');
  $name = ltrim($p['path'] ?? '/postgres', '/');
  $user = isset($p['user']) ? rawurldecode($p['user']) : 'postgres';
  $pass = isset($p['pass']) ? rawurldecode($p['pass']) : '';
  parse_str($p['query'] ?? '', $q);
  $ssl = $q['sslmode'] ?? 'require';
} else {
  $host = defined('DB_HOST') ? DB_HOST : (getenv('DB_HOST') ?: 'db.ogpitlllgukwwowximwc.supabase.co');
  $port = defined('DB_PORT') ? DB_PORT : (getenv('DB_PORT') ?: '5432');
  $name = defined('DB_NAME') ? DB_NAME : (getenv('DB_NAME') ?: 'postgres');
  $user = defined('DB_USER') ? DB_USER : (getenv('DB_USER') ?: 'postgres');
  $pass = defined('DB_PASS') ? DB_PASS : (getenv('DB_PASS') ?: '');
  $ssl  = defined('DB_SSLMODE') ? DB_SSLMODE : (getenv('DB_SSLMODE') ?: 'require');
}

try {
  $dsn = "pgsql:host={$host};port={$port};dbname={$name};sslmode={$ssl}";
  $pdo = new PDO($dsn, $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => true,
  ]);
} catch (PDOException $e) {
  http_response_code(500);
  die('Koneksi database gagal. Periksa DATABASE_URL atau environment variable DB_* di hosting.');
}
