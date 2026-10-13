<?php
// Endpoint para autorizar tu cuenta de Spotify y obtener el refresh_token
// Abre este archivo en tu navegador: http://localhost/Portafolio/Mi-Portafolio/api/spotify-auth.php

$config = require __DIR__ . '/../config/spotify.php';
$clientId = $config['client_id'] ?? '';
$clientSecret = $config['client_secret'] ?? '';

// Construir redirect_uri dinámicamente según host actual
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
$redirectUri = $protocol . "://" . $_SERVER['HTTP_HOST'] . strtok($_SERVER['REQUEST_URI'], '?');

if (empty($clientId) || empty($clientSecret)) {
    die("<h1>Spotify Auth</h1><p>Primero coloca tu <strong>client_id</strong> y <strong>client_secret</strong> en <code>config/spotify.php</code>.</p>");
}

// Paso 2: Callback con código
if (isset($_GET['code'])) {
    $code = $_GET['code'];

    $ch = curl_init('https://accounts.spotify.com/api/token');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
        'grant_type'   => 'authorization_code',
        'code'         => $code,
        'redirect_uri' => $redirectUri,
    ]));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Basic ' . base64_encode($clientId . ':' . $clientSecret),
        'Content-Type: application/x-www-form-urlencoded'
    ]);

    $response = curl_exec($ch);
    $data = json_decode($response, true);
    curl_close($ch);

    if (!empty($data['refresh_token'])) {
        $refreshToken = $data['refresh_token'];
        
        // Guardar automáticamente en config/spotify.php
        $configFile = __DIR__ . '/../config/spotify.php';
        $export = "<?php\nreturn [\n" .
            "    'client_id'     => " . var_export($clientId, true) . ",\n" .
            "    'client_secret' => " . var_export($clientSecret, true) . ",\n" .
            "    'refresh_token' => " . var_export($refreshToken, true) . ",\n" .
            "];\n";
        file_put_contents($configFile, $export);

        echo "<!DOCTYPE html><html lang='es'><head><meta charset='utf-8'><title>Spotify Conectado</title>";
        echo "<style>body{font-family:sans-serif;padding:2rem;background:#0B0F17;color:#fff;line-height:1.6}code{background:#161F30;padding:4px 8px;border-radius:4px;color:#1DB954}</style></head><body>";
        echo "<h1>¡Spotify conectado con éxito! 🎉</h1>";
        echo "<p>Tu <strong>refresh_token</strong> se ha guardado automáticamente en <code>config/spotify.php</code>.</p>";
        echo "<p><a href='../index.php' style='color:#1DB954'>← Volver al portafolio</a></p>";
        echo "</body></html>";
        exit;
    } else {
        echo "<h1>Error al obtener el token</h1><pre>" . htmlspecialchars(print_r($data, true)) . "</pre>";
        exit;
    }
}

// Paso 1: Redirigir a Spotify para autorizar
$scopes = 'user-read-currently-playing user-read-playback-state';
$authUrl = 'https://accounts.spotify.com/authorize?' . http_build_query([
    'client_id'     => $clientId,
    'response_type' => 'code',
    'redirect_uri'  => $redirectUri,
    'scope'         => $scopes,
]);

header("Location: " . $authUrl);
exit;
