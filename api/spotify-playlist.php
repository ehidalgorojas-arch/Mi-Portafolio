<?php
// Endpoint para parsear una playlist pública de Spotify desde su URL o iframe embed
// URL esperada: api/spotify-playlist.php?url=https://open.spotify.com/playlist/...

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, no-store, must-revalidate');

$inputUrl = trim($_GET['url'] ?? '');

if (empty($inputUrl)) {
    echo json_encode(['success' => false, 'error' => 'URL requerida']);
    exit;
}

// Extraer ID de la playlist (soporta URLs normales, URLs con query params o códigos de embed)
$playlistId = '';
if (preg_match('/playlist\/([a-zA-Z0-9]+)/', $inputUrl, $m)) {
    $playlistId = $m[1];
} elseif (preg_match('/^[a-zA-Z0-9]{22}$/', $inputUrl)) {
    $playlistId = $inputUrl;
}

if (!$playlistId) {
    echo json_encode(['success' => false, 'error' => 'No se pudo reconocer el enlace de playlist de Spotify']);
    exit;
}

// Consultar el embed público de Spotify para extraer la lista de canciones
$embedUrl = "https://open.spotify.com/embed/playlist/" . $playlistId;

$ch = curl_init($embedUrl);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_USERAGENT      => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
    CURLOPT_TIMEOUT        => 8,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_SSL_VERIFYPEER => false,
]);

$html = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode !== 200 || empty($html)) {
    echo json_encode(['success' => false, 'error' => 'No se pudo conectar con Spotify para leer esta playlist']);
    exit;
}

if (!preg_match('/<script id="__NEXT_DATA__"[^>]*>(.*?)<\/script>/s', $html, $matches)) {
    echo json_encode(['success' => false, 'error' => 'No se encontró la información de canciones en la playlist']);
    exit;
}

$nextData = json_decode($matches[1], true);
$entity = $nextData['props']['pageProps']['state']['data']['entity'] ?? null;

if (!$entity || empty($entity['trackList'])) {
    echo json_encode(['success' => false, 'error' => 'La playlist está vacía o es privada']);
    exit;
}

$playlistName = $entity['name'] ?? 'Playlist';
$trackList = $entity['trackList'];

$placeholder = "data:image/svg+xml;utf8," . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><rect width="100" height="100" fill="#1f2937"/><text x="50" y="58" font-size="40" text-anchor="middle" fill="#6b7280">♪</text></svg>');

// 1. Estructura base de canciones
$tracks = [];

foreach ($trackList as $t) {
    $uri = $t['uri'] ?? '';
    $id = '';
    if (preg_match('/track:([a-zA-Z0-9]+)/', $uri, $um)) {
        $id = $um[1];
    }

    $url = $id ? "https://open.spotify.com/track/{$id}" : "https://open.spotify.com/playlist/{$playlistId}";

    $tracks[] = [
        'id'     => $id,
        'title'  => $t['title'] ?? 'Sin título',
        'artist' => $t['subtitle'] ?? 'Artista desconocido',
        'album'  => $playlistName,
        'genres' => [],
        'year'   => date('Y'),
        'pop'    => 50,
        'url'    => $url,
        'img'    => $placeholder,
    ];
}

// 2. Enriquecer con carátulas y álbumes reales usando caché y consultas en paralelo
$cacheFile = __DIR__ . '/../data/tracks_cache.json';
$cache = file_exists($cacheFile) ? (json_decode(file_get_contents($cacheFile), true) ?: []) : [];

// Sembrar caché con el spotify.json existente si existe
$spotifyJsonFile = __DIR__ . '/../data/spotify.json';
if (file_exists($spotifyJsonFile)) {
    $sj = json_decode(file_get_contents($spotifyJsonFile), true);
    if (!empty($sj['tracks'])) {
        foreach ($sj['tracks'] as $st) {
            if (preg_match('/track\/([a-zA-Z0-9]+)/', $st['url'] ?? '', $sm)) {
                $sid = $sm[1];
                if (!isset($cache[$sid]) && !empty($st['image'])) {
                    $cache[$sid] = [
                        'img'   => $st['image'],
                        'album' => $st['album'] ?? '',
                        'year'  => $st['year'] ?? date('Y'),
                    ];
                }
            }
        }
    }
}

$toFetch = [];
foreach ($tracks as $idx => &$trk) {
    $id = $trk['id'];
    if (!$id) continue;

    if (isset($cache[$id])) {
        if (!empty($cache[$id]['img'])) $trk['img'] = $cache[$id]['img'];
        if (!empty($cache[$id]['album'])) $trk['album'] = $cache[$id]['album'];
        if (!empty($cache[$id]['year'])) $trk['year'] = $cache[$id]['year'];
    } else {
        $toFetch[$id] = $idx;
    }
}
unset($trk);

// Descargar metadatos e imágenes reales en paralelo con curl_multi en lotes de 30
if (!empty($toFetch)) {
    $chunks = array_chunk(array_keys($toFetch), 30);
    $cacheModified = false;

    foreach ($chunks as $chunk) {
        $mh = curl_multi_init();
        $chs = [];

        foreach ($chunk as $id) {
            $ch = curl_init("https://open.spotify.com/track/" . $id);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_USERAGENT      => 'facebookexternalhit/1.1 (+http://www.facebook.com/externalhit_uatext.php)',
                CURLOPT_TIMEOUT        => 4,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_FOLLOWLOCATION => true,
            ]);
            curl_multi_add_handle($mh, $ch);
            $chs[$id] = $ch;
        }

        $running = null;
        do {
            curl_multi_exec($mh, $running);
            curl_multi_select($mh, 0.05);
        } while ($running > 0);

        foreach ($chs as $id => $ch) {
            $trackHtml = curl_multi_getcontent($ch);
            $img = '';
            $desc = '';

            if (preg_match('/<meta property="og:image" content="([^"]+)"/i', $trackHtml, $mImg)) {
                $img = $mImg[1];
            }
            if (preg_match('/<meta property="og:description" content="([^"]+)"/i', $trackHtml, $mDesc)) {
                $desc = html_entity_decode($mDesc[1], ENT_QUOTES | ENT_HTML5, 'UTF-8');
            }

            $album = '';
            $year = date('Y');
            if (!empty($desc)) {
                $parts = preg_split('/\s*[·•]\s*/u', $desc);
                if (isset($parts[1]) && !empty($parts[1])) {
                    $album = trim($parts[1]);
                }
                foreach ($parts as $p) {
                    if (preg_match('/\b(19\d{2}|20\d{2})\b/', $p, $ym)) {
                        $year = intval($ym[1]);
                        break;
                    }
                }
            }

            $cache[$id] = [
                'img'   => $img,
                'album' => $album,
                'year'  => $year,
            ];
            $cacheModified = true;

            $targetIdx = $toFetch[$id];
            if ($img) $tracks[$targetIdx]['img'] = $img;
            if ($album) $tracks[$targetIdx]['album'] = $album;
            if ($year) $tracks[$targetIdx]['year'] = $year;

            curl_multi_remove_handle($mh, $ch);
            curl_close($ch);
        }

        curl_multi_close($mh);
    }

    if ($cacheModified) {
        @file_put_contents($cacheFile, json_encode($cache, JSON_UNESCAPED_UNICODE));
    }
}

// 3. Resolución automática de géneros por artista mediante iTunes API (en paralelo)
$artistGenreCacheFile = __DIR__ . '/../data/artists_genre_cache.json';
$artistGenreCache = file_exists($artistGenreCacheFile) ? (json_decode(file_get_contents($artistGenreCacheFile), true) ?: []) : [];

// Sembrar artistas conocidos desde spotify.json
if (file_exists($spotifyJsonFile)) {
    $sj = json_decode(file_get_contents($spotifyJsonFile), true);
    if (!empty($sj['tracks'])) {
        foreach ($sj['tracks'] as $st) {
            $mainArtist = trim(explode(',', $st['artist'] ?? '')[0]);
            if ($mainArtist && !empty($st['genres']) && !isset($artistGenreCache[$mainArtist])) {
                $artistGenreCache[$mainArtist] = $st['genres'][0];
            }
        }
    }
}

$uniqueArtists = [];
foreach ($tracks as &$trk) {
    $rawArtists = explode(',', $trk['artist']);
    $primaryArtist = trim($rawArtists[0]);
    if ($primaryArtist) {
        $uniqueArtists[$primaryArtist] = true;
    }
}
unset($trk);

$artistsToFetch = [];
foreach (array_keys($uniqueArtists) as $artistName) {
    if (!isset($artistGenreCache[$artistName])) {
        $artistsToFetch[] = $artistName;
    }
}

if (!empty($artistsToFetch)) {
    $artistChunks = array_chunk($artistsToFetch, 20);
    $agModified = false;

    foreach ($artistChunks as $achunk) {
        $mh = curl_multi_init();
        $chs = [];
        foreach ($achunk as $aName) {
            $ch = curl_init("https://itunes.apple.com/search?term=" . urlencode($aName) . "&entity=musicArtist&limit=1");
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT        => 3,
                CURLOPT_SSL_VERIFYPEER => false,
            ]);
            curl_multi_add_handle($mh, $ch);
            $chs[$aName] = $ch;
        }

        $running = null;
        do {
            curl_multi_exec($mh, $running);
            curl_multi_select($mh, 0.05);
        } while ($running > 0);

        foreach ($chs as $aName => $ch) {
            $resp = json_decode(curl_multi_getcontent($ch), true);
            $genreName = $resp['results'][0]['primaryGenreName'] ?? 'General';
            $artistGenreCache[$aName] = $genreName;
            $agModified = true;
            curl_multi_remove_handle($mh, $ch);
            curl_close($ch);
        }
        curl_multi_close($mh);
    }

    if ($agModified) {
        @file_put_contents($artistGenreCacheFile, json_encode($artistGenreCache, JSON_UNESCAPED_UNICODE));
    }
}

// Asignar género a cada canción
foreach ($tracks as &$trk) {
    $primaryArtist = trim(explode(',', $trk['artist'])[0]);
    $g = $artistGenreCache[$primaryArtist] ?? 'General';
    $trk['genres'] = [$g];
}
unset($trk);

echo json_encode([
    'success'       => true,
    'playlist_name' => $playlistName,
    'playlist_url'  => "https://open.spotify.com/playlist/{$playlistId}",
    'track_count'   => count($tracks),
    'tracks'        => $tracks,
]);
