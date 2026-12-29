<?php
// Pengaturan aplikasi. Untuk Laragon bawaan (root tanpa kata sandi) tidak perlu diubah.
// Di hosting, isi lewat variabel lingkungan DB_HOST, DB_NAME, DB_USER, DB_PASS atau ubah nilai di bawah.
date_default_timezone_set('Asia/Jakarta');

define('APP_NAME', 'JUJUR MART');
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_NAME', getenv('DB_NAME') ?: 'jujurmart');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');
define('LOW_STOCK', 5); // batas stok menipis

// Alamat dasar aplikasi (otomatis: '' bila di root domain, '/jujurmart' bila di subfolder)
$root = str_replace('\\', '/', realpath(__DIR__ . '/..'));
$doc  = str_replace('\\', '/', (string) realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
define('BASE_URL', ($doc !== '' && strpos($root, $doc) === 0) ? rtrim(substr($root, strlen($doc)), '/') : '');
