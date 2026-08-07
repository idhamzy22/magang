<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

/**
 * MPDI PROXY
 */
Route::get('/mpdi-channel/{channel}', function ($channel) {

    $url = "http://192.168.4.216/mpdi/apps/data_channel/$channel";

    // MY COOKIE
    $cookie = "mpdisession=a%3A9%3A%7Bs%3A10%3A%22session_id%22%3Bs%3A32%3A%2268392b00e7e7443c788ca8b3ae2c4ebd%22%3Bs%3A10%3A%22
    ip_address%22%3Bs%3A13%3A%22192.168.4.224%22%3Bs%3A10%3A%22user_agent%22%3Bs%3A111%3A%22Mozilla%2F5.0+%28
    Windows+NT+10.0%3B+Win64%3B+x64%29+AppleWebKit%2F537.36+%28KHTML%2C+like+Gecko%29+Chrome%2F147.0.0.0+Safari%2F537.36%22%3Bs%3A13%3A%22
    last_activity%22%3Bi%3A1777967723%3Bs%3A9%3A%22user_data%22%3Bs%3A0%3A%22%22%3Bs%3A10%3A%22user_login%22%3Bb%3A1%3Bs%3A7%3A%22
    user_id%22%3Bs%3A1%3A%221%22%3Bs%3A9%3A%22user_name%22%3Bs%3A13%3A%22Administrator%22%3Bs%3A9%3A%22
    user_role%22%3Bs%3A1%3A%221%22%3B%7Db51fcd7b99fa1d32bc00303dfdc58650";

    $ch = curl_init();

    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,

        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT => 40,

        CURLOPT_HTTPHEADER => [
            'X-Requested-With: XMLHttpRequest',
            'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
            'Connection: keep-alive',
            "Cookie: $cookie",
        ],

        CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36',

        CURLOPT_FOLLOWLOCATION => true,
    ]);

    $response = curl_exec($ch);

    // ERROR CURL
    if (curl_errno($ch)) {
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to fetch MPDI data',
            'error' => curl_error($ch),
        ], 500);
    }

    curl_close($ch);

    // ARRAY JSON
    preg_match_all('/\[[^\[\]]+\]/', $response, $matches);

    if (!isset($matches[0]) || count($matches[0]) === 0) {
        return response()->json([
            'status' => 'error',
            'message' => 'Invalid MPDI format',
            'raw' => $response,
        ], 500);
    }

    // ARRAY TERAKHIR
    $lastJson = end($matches[0]);

    $data = json_decode($lastJson, true);

    if (!is_array($data)) {
        return response()->json([
            'status' => 'error',
            'message' => 'JSON decode failed',
            'raw' => $lastJson,
        ], 500);
    }

    // CONVERT KE FLOAT
    $result = array_map(function ($val) {
        return is_numeric($val) ? floatval($val) : 0;
    }, $data);

    return response()->json([
        'status' => 'success',
        'data' => $result,
    ]);
});
