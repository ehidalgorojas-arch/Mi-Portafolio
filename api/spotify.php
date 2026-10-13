<?php
// API endpoint consumido por assets/js/spotify.js
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, no-store, must-revalidate');

$config = @include __DIR__ . '/../config/spotify.php';
$clientId = $config['client_id'] ?? '';
$clientSecret = $config['client_secret'] ?? '';
$refreshToken = $config['refresh_token'] ?? '';

if (empty($clientId) || empty($clientSecret) || empty($refreshToken)) {
    echo json_encode(['isPlaying' => false, 'configured' => false]);
    exit;
}

// 1. Obtener Access Token a partir del Refresh Token (con caché temporal en archivo para no saturar Spotify)
$tokenCacheFile = sys_get_temp_dir() . '/spotify_access_token_' . md5($clientId) . '.json';
$accessToken = '';

if (file_exists($tokenCacheFile)) {
    $cached = json_decode(file_get_contents($tokenCacheFile), true);
    if (!empty($cached['token']) && !empty($cached['expires_at']) && $cached['expires_at'] > time() + 30) {
        $accessToken = $cached['token'];
    }
}

if (!$accessToken) {
    $ch = curl_init('https://accounts.spotify.com/api/token');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
        'grant_type'    => 'refresh_token',
        'refresh_token' => $refreshToken,
    ]));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Basic ' . base64_encode($clientId . ':' . $clientSecret),
        'Content-Type: application/x-www-form-urlencoded'
    ]);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);

    $resp = curl_exec($ch);
    $data = json_decode($resp, true);
    curl_close($ch);

    if (!empty($data['access_token'])) {
        $accessToken = $data['access_token'];
        $expiresIn = $data['expires_in'] ?? 3600;
        file_put_contents($tokenCacheFile, json_encode([
            'token'      => $accessToken,
            'expires_at' => time() + $expiresIn,
        ]));
    } else {
        echo json_encode(['isPlaying' => false, 'error' => 'auth_failed']);
        exit;
    }
}

// 2. Consultar la canción que se está reproduciendo actualmente
$ch = curl_init('https://api.spotify.com/v1/me/player/currently-playing');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $accessToken
]);
curl_setopt($ch, CURLOPT_TIMEOUT, 5);

$resp = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode === 204 || empty($resp)) {
    // Nada reproduciéndose en este momento
    echo json_encode(['isPlaying' => false]);
    exit;
}

$item = json_decode($resp, true);
if (empty($item) || empty($item['is_playing']) || empty($item['item'])) {
    echo json_encode(['isPlaying' => false]);
    exit;
}

$track = $item['item'];
$artists = [];
foreach ($track['artists'] as $a) {
    $artists[] = $a['name'];
}

$albumArt = '';
if (!empty($track['album']['images'])) {
    $albumArt = $track['album']['images'][0]['url'];
}

echo json_encode([
    'isPlaying'  => true,
    'title'      => $track['name'],
    'artist'     => implode(', ', $artists),
    'album'      => $track['album']['name'] ?? '',
    'albumArt'   => $albumArt,
    'songUrl'    => $track['external_urls']['spotify'] ?? '',
    'progressMs' => $item['progress_ms'] ?? 0,
    'durationMs' => $track['duration_ms'] ?? 0,
]);
