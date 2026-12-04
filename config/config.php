<?php
/**
 * Konfigurasi aplikasi Jejak Hiroz
 * Sesuaikan pengaturan database di bawah ini jika perlu.
 * Default Laragon: user "root" dengan password kosong.
 */
declare(strict_types=1);

// ---------- Database ----------
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'db_kegiatan');
define('DB_USER', 'root');
define('DB_PASS', '');

// ---------- Aplikasi ----------
define('APP_NAME', 'Jejak Hiroz'); // nama bawaan; bisa diubah admin lewat menu Pengaturan Tampilan
define('ROOT_PATH', str_replace('\\', '/', dirname(__DIR__)));
define('UPLOAD_DIR', ROOT_PATH . '/uploads/kegiatan/');
define('PROFIL_DIR', ROOT_PATH . '/uploads/profil/');
define('LOGIN_DIR', ROOT_PATH . '/uploads/login/');
define('MUSIK_DIR', ROOT_PATH . '/uploads/musik/');
define('MAX_UPLOAD_BYTES', 3 * 1024 * 1024); // 3 MB
define('PER_PAGE', 9);

date_default_timezone_set('Asia/Jakarta');

// ---------- Session ----------
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

// ---------- BASE_URL otomatis (aman untuk http://localhost/kegiatan-app maupun http://kegiatan-app.test) ----------
$docRoot = rtrim(str_replace('\\', '/', (string) realpath($_SERVER['DOCUMENT_ROOT'] ?? '')), '/');
$base = '';
if ($docRoot !== '' && strncasecmp(ROOT_PATH, $docRoot, strlen($docRoot)) === 0) {
    $base = substr(ROOT_PATH, strlen($docRoot));
}
define('BASE_URL', rtrim($base, '/'));

require_once ROOT_PATH . '/includes/functions.php';
