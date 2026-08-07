<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/**
 * ============================================
 * 🔥 1. TEST DEVICE LANGSUNG (TANPA MPDI WEB)
 * ============================================
 */
Route::get('/test-device', function () {

    $ip = '192.168.6.21'; // 🔥 ganti sesuai device lu
    $port = '80';

    $url = "http://$ip:$port/cgi-bin/data.cgi?cmd=current";

    $res = @file_get_contents($url);

    if (!$res) {
        return response()->json([
            'status' => 'error',
            'message' => "GAGAL AKSES: $url"
        ], 500);
    }

    $lines = explode("\n", trim($res));
    $data = [];

    foreach ($lines as $line) {
        $parts = preg_split('/\s+/', trim($line));

        if (count($parts) >= 2 && strtolower($parts[1]) !== 'nan') {
            $data[] = [
                'channel' => 'S' . $parts[0],
                'value' => (float)$parts[1]
            ];
        }
    }

    return response()->json([
        'status' => 'success',
        'device' => $ip,
        'data' => $data
    ]);
});


/**
 * ============================================
 * 🔥 2. PROXY KE WEB MPDI (YANG DIPAKE VUE)
 * ============================================
 */
Route::get('/mpdi/data/{channel}', function ($channel) {

    // 🔥 endpoint asli MPDI
    $url = "http://192.168.4.216/mpdi/apps/data_channel/$channel";

    // 🔥 WAJIB: ambil dari browser (DevTools → Network → Cookie)
    $cookie = "mpdisession=ISI_COOKIE_DARI_BROWSER";

    try {
        $response = Http::withHeaders([
            'Cookie' => $cookie,
            'X-Requested-With' => 'XMLHttpRequest',
        ])->get($url);

        return response($response->body(), 200)
            ->header('Content-Type', 'text/html');

    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Gagal ambil data MPDI',
            'error' => $e->getMessage()
        ], 500);
    }
});