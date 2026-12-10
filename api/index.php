<?php

// Pastikan direktori sementara di /tmp tersedia untuk Vercel read-only filesystem
$tmpDirs = [
    '/tmp/storage/framework/views',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/logs',
];
foreach ($tmpDirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
}

// Paksa tampilkan error PHP/Laravel sementara untuk debugging
ini_set('display_errors', '1');
error_reporting(E_ALL);
putenv('APP_DEBUG=true');
$_ENV['APP_DEBUG'] = 'true';
$_SERVER['APP_DEBUG'] = 'true';

require __DIR__ . '/../public/index.php';