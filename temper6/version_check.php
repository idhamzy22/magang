<?php
header('Content-Type: application/json');
// Cegah caching di browser/proxy supaya nilai version selalu fresh
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

$filesToWatch = [
    __DIR__ . '/index.php',
    __DIR__ . '/script.js',
    __DIR__ . '/style.css',
];

$combined = '';

foreach ($filesToWatch as $file) {
    // Kalau salah satu file tidak ada / tidak terbaca, tetap lanjut
    $mtime = @filemtime($file);
    $combined .= ($mtime !== false ? $mtime : '0') . '|';
}

$version = md5($combined);

echo json_encode([
    'version' => $version,
]);