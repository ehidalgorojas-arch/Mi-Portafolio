<?php
require_once __DIR__ . '/includes/lang.php';
$pageTitle = ($lang ?? 'es') === 'en' ? 'My Music' : (($lang ?? 'es') === 'ja' ? 'お気に入り音楽' : 'Mi Música');
$currentPage = "cd-archive";
include 'includes/header.php';

$data = json_decode(file_get_contents(__DIR__ . '/data/spotify.json'), true);
$tracks = $data['tracks'] ?? [];
$playlistUrl = $data['playlist_url'] ?? '#';

// Orden por popularidad; conteo de géneros y artistas reales
usort($tracks, fn($a, $b) => $b['popularity'] <=> $a['popularity']);

$genreCounts = [];
$artists = [];
foreach ($tracks as $t) {
    foreach ($t['genres'] as $g) {
        $genreCounts[$g] = ($genreCounts[$g] ?? 0) + 1;
    }
    foreach (explode(', ', $t['artist']) as $a) {
        $artists[$a] = true;
    }
}
arsort($genreCounts);

// Portadas distintas para el hero
$heroImages = [];
foreach ($tracks as $t) {
    if ($t['image'] && !in_array($t['image'], array_column($heroImages, 'image'), true)) {
        $heroImages[] = $t;
    }
    if (count($heroImages) === 3) break;
}

$placeholder = "data:image/svg+xml;utf8," . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><rect width="100" height="100" fill="#1f2937"/><text x="50" y="58" font-size="40" text-anchor="middle" fill="#6b7280">♪</text></svg>');
?>

<div class="cd-container">

    <section class="cd-hero">
        <div class="cd-hero-info">
            <div>
                <span class="mono-label"><?php echo t('cd_index'); ?></span>
                <h1 class="cd-title"><?php echo t('nav_cd'); ?></h1>
                <p class="cd-description"><?php echo t('cd_desc'); ?></p>
                <span class="cd-format-tag"><?php echo t('cd_format'); ?></span>
            </div>

            <div class="cd-ledger">
                <span class="mono-label"><?php echo t('cd_ledger'); ?></span>
                <div class="cd-ledger-counts">
                    <div class="count-item">
                        <span class="count-num"><?php echo count($tracks); ?></span>
                        <span class="count-lbl"><?php echo t('cd_owned'); ?></span>
                    </div>
                    <div class="count-item">
                        <span class="count-num"><?php echo count($artists); ?></span>
                        <span class="count-lbl"><?php echo t('cd_wanted'); ?></span>
                    </div>
                </div>
                <a href="#shelf" class="cd-browse-link"><?php echo t('cd_browse'); ?></a>
            </div>
        </div>

        <div class="cd-hero-visual">
            <div class="cd-visual-box">
                <span class="visual-badge-top"><?php echo t('cd_badge_top'); ?></span>
                <div class="cd-stack">
                    <?php foreach ($heroImages as $i => $h): ?>
                    <img src="<?php echo htmlspecialchars($h['image']); ?>" class="stack-img stack-<?php echo $i + 1; ?>"
                         alt="<?php echo htmlspecialchars($h['album']); ?>" referrerpolicy="no-referrer"
                         onerror="this.onerror=null;this.src='<?php echo $placeholder; ?>'">
                    <?php endforeach; ?>
                </div>
                <span class="visual-badge-bottom"><?php echo t('cd_badge_bottom'); ?></span>
            </div>
        </div>
    </section>

    <section class="cd-controls-section">
        <div class="cd-search-group">
            <span class="mono-label"><?php echo t('cd_search'); ?></span>
            <input type="text" id="cdSearch" placeholder="<?php echo t('cd_search_ph'); ?>" class="cd-search-input">
        </div>

        <!-- Lector / Selector de Playlist de Spotify -->
        <div class="cd-playlist-reader">
            <div class="playlist-reader-header">
                <span class="mono-label">playlist / spotify url</span>
                <span class="playlist-reader-hint">Pega el link de una playlist de Spotify para explorar sus canciones con portadas y filtros por género.</span>
            </div>
            <form id="playlistForm" class="playlist-form">
                <input type="url" id="playlistInput" placeholder="https://open.spotify.com/playlist/..." class="playlist-input" aria-label="Enlace de playlist de Spotify">
                <button type="submit" id="playlistBtn" class="playlist-btn">Cargar Playlist ↗</button>
            </form>
            <span id="playlistStatus" class="playlist-status"></span>
        </div>

        <div class="cd-controls-bar">
            <div class="cd-tabs">
                <button type="button" class="cd-tab active" data-view="all"><?php echo t('cd_tab_collection'); ?></button>
                <button type="button" class="cd-tab" data-view="genres"><?php echo t('cd_tab_wishlist'); ?></button>
                <a href="<?php echo htmlspecialchars($playlistUrl); ?>" target="_blank" rel="noopener" class="cd-tab-link" id="spotifyPlaylistLink">spotify ↗</a>
            </div>

            <div class="cd-metrics">
                <div class="metric-box">
                    <span class="mono-label"><?php echo t('cd_m1'); ?></span>
                    <span class="metric-value" id="metricSongs"><?php echo count($tracks); ?></span>
                </div>
                <div class="metric-box">
                    <span class="mono-label"><?php echo t('cd_m2'); ?></span>
                    <span class="metric-value" id="metricArtists"><?php echo count($artists); ?></span>
                </div>
                <div class="metric-box">
                    <span class="mono-label"><?php echo t('cd_m3'); ?></span>
                    <span class="metric-value" id="metricGenres"><?php echo count($genreCounts); ?></span>
                </div>
            </div>
        </div>

        <div class="genre-filter-container" id="genreFilters" hidden>
            <button type="button" class="genre-filter-btn active" data-genre="">todos (<?php echo count($tracks); ?>)</button>
            <?php foreach ($genreCounts as $g => $n): ?>
            <button type="button" class="genre-filter-btn" data-genre="<?php echo htmlspecialchars($g); ?>"><?php echo htmlspecialchars($g); ?> (<?php echo $n; ?>)</button>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="shelf" class="cd-shelf-section">
        <div class="shelf-header">
            <div>
                <span class="mono-label">shelf / 01</span>
                <h2 class="shelf-title"><?php echo t('cd_collection'); ?></h2>
            </div>
            <p class="shelf-subtitle"><?php echo t('cd_shelf_sub'); ?></p>
        </div>

        <div class="cd-grid" id="cdGrid"></div>
        <p id="cdEmpty" class="shelf-subtitle" hidden>—</p>
        <div class="cd-load-more-wrap">
            <button type="button" id="cdLoadMore" class="cd-load-more" hidden></button>
        </div>
    </section>

</div>

<div id="cdModal" class="cd-modal-overlay" onclick="closeCdModal()">
    <div class="cd-modal-card" onclick="event.stopPropagation()">
        <button class="cd-modal-close" onclick="closeCdModal()"><?php echo t('cd_close'); ?></button>

        <div class="cd-modal-left">
            <img id="modalImg" src="" alt="" class="cd-modal-cover" referrerpolicy="no-referrer">
        </div>

        <div class="cd-modal-right">
            <div>
                <span class="mono-label"><?php echo t('cd_note'); ?></span>
                <h2 id="modalTitle" class="cd-modal-title"></h2>
                <p id="modalArtist" class="cd-modal-artist"></p>
                <div id="modalRating" class="cd-modal-rating"></div>
            </div>

            <hr class="cd-modal-divider">

            <p id="modalNote" class="cd-modal-note"></p>
            <a id="modalSpotifyLink" href="#" target="_blank" rel="noopener" class="cd-modal-spotify-link">Spotify ↗</a>
        </div>
    </div>
</div>

<script>
(function () {
    const PAGE = 20;
    const PLACEHOLDER = <?php echo json_encode($placeholder); ?>;
    const LABEL_MORE = <?php echo json_encode(t('cd_load_more')); ?>;
    const TRACKS = <?php echo json_encode(array_map(fn($t) => [
        'title' => $t['title'], 'artist' => $t['artist'], 'album' => $t['album'],
        'genres' => $t['genres'], 'year' => $t['year'], 'pop' => $t['popularity'],
        'url' => $t['url'], 'img' => $t['image'] ?: '',
    ], $tracks), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP); ?>;
    TRACKS.forEach(t => {
        t.hay = (t.title + ' ' + t.artist + ' ' + t.album + ' ' + t.genres.join(' ')).toLowerCase();
    });

    const grid = document.getElementById('cdGrid');
    const search = document.getElementById('cdSearch');
    const genreBox = document.getElementById('genreFilters');
    const empty = document.getElementById('cdEmpty');
    const moreBtn = document.getElementById('cdLoadMore');
    let activeGenre = '';
    let filtered = TRACKS;
    let shown = 0;

    function cardHTML(t, i) {
        const el = document.createElement('article');
        el.className = 'cd-card';
        el.dataset.i = i;
        const cover = document.createElement('div');
        cover.className = 'cd-cover-wrapper';
        const img = document.createElement('img');
        img.className = 'cd-cover';
        img.loading = 'lazy';
        img.decoding = 'async';
        img.referrerPolicy = 'no-referrer';
        img.alt = t.album;
        img.onerror = () => { img.onerror = null; img.src = PLACEHOLDER; };
        img.src = t.img || PLACEHOLDER;
        cover.appendChild(img);
        const body = document.createElement('div');
        body.className = 'cd-card-body';
        const h = document.createElement('h3');
        h.className = 'cd-card-title';
        h.textContent = t.title;
        const a = document.createElement('p');
        a.className = 'cd-card-artist';
        a.textContent = t.artist;
        const meta = document.createElement('div');
        meta.className = 'cd-card-meta';
        const y = document.createElement('span');
        y.textContent = t.year;
        const g = document.createElement('span');
        g.textContent = t.genres.length ? t.genres.slice(0, 2).join(', ') : '—';
        meta.append(y, g);
        const d = document.createElement('p');
        d.className = 'cd-card-desc';
        d.textContent = t.album;
        body.append(h, a, meta, d);
        el.append(cover, body);
        return el;
    }

    function renderMore() {
        const frag = document.createDocumentFragment();
        const end = Math.min(shown + PAGE, filtered.length);
        for (let i = shown; i < end; i++) frag.appendChild(cardHTML(filtered[i], i));
        grid.appendChild(frag);
        shown = end;
        const left = filtered.length - shown;
        moreBtn.hidden = left <= 0;
        moreBtn.textContent = LABEL_MORE + ' (' + Math.min(PAGE, left) + ')';
    }

    function apply() {
        const q = search.value.trim().toLowerCase();
        filtered = TRACKS.filter(t => (!activeGenre || t.genres.includes(activeGenre)) && (!q || t.hay.includes(q)));
        grid.textContent = '';
        shown = 0;
        empty.hidden = filtered.length !== 0;
        renderMore();
    }

    moreBtn.addEventListener('click', renderMore);

    grid.addEventListener('click', e => {
        const card = e.target.closest('.cd-card');
        if (card) openCdModal(filtered[card.dataset.i], card.querySelector('img').src);
    });

    document.querySelectorAll('.cd-tab').forEach(tab => {
        tab.addEventListener('click', () => {
            document.querySelectorAll('.cd-tab').forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            const showGenres = tab.dataset.view === 'genres';
            genreBox.hidden = !showGenres;
            if (!showGenres) {
                activeGenre = '';
                genreBox.querySelectorAll('.genre-filter-btn').forEach(b => b.classList.toggle('active', b.dataset.genre === ''));
            }
            apply();
        });
    });

    genreBox.addEventListener('click', e => {
        const btn = e.target.closest('.genre-filter-btn');
        if (!btn) return;
        activeGenre = btn.dataset.genre;
        genreBox.querySelectorAll('.genre-filter-btn').forEach(b => b.classList.toggle('active', b === btn));
        apply();
    });

    let timer;
    search.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(apply, 120); });

    // Lector dinámico de Playlists
    const playlistForm = document.getElementById('playlistForm');
    const playlistInput = document.getElementById('playlistInput');
    const playlistBtn = document.getElementById('playlistBtn');
    const playlistStatus = document.getElementById('playlistStatus');
    const metricSongs = document.getElementById('metricSongs');
    const metricArtists = document.getElementById('metricArtists');
    const metricGenres = document.getElementById('metricGenres');
    const spotifyLink = document.getElementById('spotifyPlaylistLink');

    if (playlistForm) {
        playlistForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const url = playlistInput.value.trim();
            if (!url) return;

            playlistBtn.disabled = true;
            playlistStatus.textContent = 'Cargando canciones de la playlist...';
            playlistStatus.className = 'playlist-status loading';

            try {
                const res = await fetch('api/spotify-playlist.php?url=' + encodeURIComponent(url));
                const data = await res.json();

                if (!data.success) {
                    playlistStatus.textContent = 'Error: ' + (data.error || 'No se pudo leer la playlist');
                    playlistStatus.className = 'playlist-status error';
                    playlistBtn.disabled = false;
                    return;
                }

                // Reemplazar tracks actuales con los de la playlist importada
                TRACKS.length = 0;
                const artistsSet = new Set();
                const genresMap = {};

                data.tracks.forEach(t => {
                    t.hay = (t.title + ' ' + t.artist + ' ' + t.album + ' ' + (t.genres || []).join(' ')).toLowerCase();
                    TRACKS.push(t);
                    if (t.artist) {
                        t.artist.split(', ').forEach(a => artistsSet.add(a.trim()));
                    }
                    (t.genres || []).forEach(g => {
                        genresMap[g] = (genresMap[g] || 0) + 1;
                    });
                });

                // Actualizar métricas visuales
                if (metricSongs) metricSongs.textContent = TRACKS.length;
                if (metricArtists) metricArtists.textContent = artistsSet.size;
                if (metricGenres) metricGenres.textContent = Object.keys(genresMap).length;
                if (spotifyLink) spotifyLink.href = data.playlist_url;

                // Reconstruir botones de géneros si los hay
                genreBox.innerHTML = `<button type="button" class="genre-filter-btn active" data-genre="">todos (${TRACKS.length})</button>`;
                Object.entries(genresMap).sort((a,b) => b[1] - a[1]).forEach(([g, n]) => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'genre-filter-btn';
                    btn.dataset.genre = g;
                    btn.textContent = `${g} (${n})`;
                    genreBox.appendChild(btn);
                });

                // Actualizar las portadas del hero stack con las de la nueva playlist
                const stackImgs = document.querySelectorAll('.cd-stack .stack-img');
                if (stackImgs.length && data.tracks.length) {
                    stackImgs.forEach((img, idx) => {
                        if (data.tracks[idx] && data.tracks[idx].img) {
                            img.src = data.tracks[idx].img;
                            img.alt = data.tracks[idx].album || data.tracks[idx].title;
                        }
                    });
                }

                playlistStatus.textContent = `✓ Playlist "${data.playlist_name}" cargada con éxito (${data.track_count} canciones).`;
                playlistStatus.className = 'playlist-status success';
                activeGenre = '';
                search.value = '';
                apply();
            } catch (err) {
                console.error(err);
                playlistStatus.textContent = 'Error de conexión al cargar la playlist.';
                playlistStatus.className = 'playlist-status error';
            } finally {
                playlistBtn.disabled = false;
            }
        });
    }

    apply();
})();

function openCdModal(t, imgSrc) {
    // Reutiliza la portada ya cargada en la tarjeta para abrir sin esperar red
    document.getElementById('modalImg').src = imgSrc;
    document.getElementById('modalTitle').textContent = t.title;
    document.getElementById('modalArtist').textContent = t.artist;
    document.getElementById('modalNote').textContent = t.album + ' · ' + t.year + (t.genres.length ? ' · ' + t.genres.join(', ') : '');
    document.getElementById('modalSpotifyLink').href = t.url;

    const rating = Math.max(1, Math.min(5, Math.round(t.pop / 20)));
    document.getElementById('modalRating').textContent = '★'.repeat(rating) + '☆'.repeat(5 - rating);

    document.getElementById('cdModal').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeCdModal() {
    document.getElementById('cdModal').classList.remove('active');
    document.body.style.overflow = '';
}
</script>

<?php include 'includes/footer.php'; ?>
