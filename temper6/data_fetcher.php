<?php
header('Content-Type: application/json');

$url = "http://192.168.4.208/temper/LOG_TEMPER/TEMPerGold/1.txt";
$content = @file_get_contents($url);

if ($content === FALSE) {
    echo json_encode(['error' => 'Gagal akses file sensor']);
    exit;
}

$lines = explode("\n", trim($content));
$lastLine = trim(end($lines));

// Format: 2026-02-25 06:00:03,23.38°C
$mainParts = explode(',', $lastLine);

if (count($mainParts) >= 2) {
    $dateTimePart = trim($mainParts[0]);
    $dateTime = explode(' ', $dateTimePart);
    $tanggal = $dateTime[0] ?? date('Y-m-d');
    $jam = $dateTime[1] ?? date('H:i:s');

    // Bagian setelah koma (Suhu: 23.38°C)
    $suhuRaw = $mainParts[1];
    $suhuFix = preg_replace('/[^0-9.]/', '', $suhuRaw);

    echo json_encode([
        'date' => $tanggal,
        'time' => $jam,
        'temp' => floatval($suhuFix)
    ]);
} else {
    echo json_encode(['error' => 'Format koma tidak ditemukan']);
}