<?php
$pageTitle = "CD Archive";
$currentPage = "cd-archive";
include 'includes/header.php';
?>

<div class="cd-container">

    <!-- Hero Asimétrico -->
    <section class="cd-hero">
        <div class="cd-hero-info">
            <div>
                <span class="mono-label"><?php echo t('cd_index'); ?></span>
                <h1 class="cd-title"><?php echo t('nav_cd'); ?></h1>
                <p class="cd-description">
                    <?php echo t('cd_desc'); ?>
                </p>
                <span class="cd-format-tag"><?php echo t('cd_format'); ?></span>
            </div>

            <div class="cd-ledger">
                <span class="mono-label"><?php echo t('cd_ledger'); ?></span>
                <div class="cd-ledger-counts">
                    <div class="count-item">
                        <span class="count-num">19</span>
                        <span class="count-lbl"><?php echo t('cd_owned'); ?></span>
                    </div>
                    <div class="count-item">
                        <span class="count-num">43</span>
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
                    <img src="https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?w=400&q=80" class="stack-img stack-1" alt="Album 1">
                    <img src="https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=400&q=80" class="stack-img stack-2" alt="Album 2">
                    <img src="https://images.unsplash.com/photo-1470225620780-dba8ba36b745?w=400&q=80" class="stack-img stack-3" alt="Album 3">
                </div>

                <span class="visual-badge-bottom"><?php echo t('cd_badge_bottom'); ?></span>
            </div>
        </div>
    </section>

    <!-- Controles & Métricas -->
    <section class="cd-controls-section">
        <div class="cd-search-group">
            <span class="mono-label"><?php echo t('cd_search'); ?></span>
            <input type="text" placeholder="<?php echo t('cd_search_ph'); ?>" class="cd-search-input">
        </div>

        <div class="cd-controls-bar">
            <div class="cd-tabs">
                <button class="cd-tab active"><?php echo t('cd_tab_collection'); ?></button>
                <button class="cd-tab"><?php echo t('cd_tab_wishlist'); ?></button>
                <a href="https://discogs.com" target="_blank" class="cd-tab-link">discogs ↗</a>
            </div>

            <div class="cd-metrics">
                <div class="metric-box">
                    <span class="mono-label"><?php echo t('cd_m1'); ?></span>
                    <span class="metric-value">19</span>
                </div>
                <div class="metric-box">
                    <span class="mono-label"><?php echo t('cd_m2'); ?></span>
                    <span class="metric-value">2</span>
                </div>
                <div class="metric-box">
                    <span class="mono-label"><?php echo t('cd_m3'); ?></span>
                    <span class="metric-value">13</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Rejilla de Colección -->
    <section id="shelf" class="cd-shelf-section">
        <div class="shelf-header">
            <div>
                <span class="mono-label">shelf / 01</span>
                <h2 class="shelf-title"><?php echo t('cd_collection'); ?></h2>
            </div>
            <p class="shelf-subtitle"><?php echo t('cd_shelf_sub'); ?></p>
        </div>

        <div class="cd-grid">

            <!-- Disco 1 -->
            <article class="cd-card" onclick="openCdModal(this)"
                     data-title="At Komorebi St."
                     data-artist="Lamp"
                     data-year="2005"
                     data-genre="shibuya-kei"
                     data-price="$$$"
                     data-rating="5"
                     data-note="Lamp's third album, released in 2005. Its title refers to komorebi: sunlight filtering through trees."
                     data-img="https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?w=600&q=80">
                <div class="cd-cover-wrapper">
                    <img src="https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?w=600&q=80" class="cd-cover" alt="At Komorebi St.">
                </div>
                <div class="cd-card-body">
                    <h3 class="cd-card-title">At Komorebi St.</h3>
                    <p class="cd-card-artist">Lamp</p>
                    <div class="cd-card-meta">
                        <span>2005</span>
                        <span>shibuya-kei</span>
                        <span>$$$</span>
                    </div>
                    <p class="cd-card-desc">Lamp's third album, released in 2005. Its title refers to komorebi: sunlight filtering through trees.</p>
                </div>
            </article>

            <!-- Disco 2 -->
            <article class="cd-card" onclick="openCdModal(this)"
                     data-title="Lamp Phantasma"
                     data-artist="Lamp"
                     data-year="2008"
                     data-genre="shibuya-kei"
                     data-price="$$$"
                     data-rating="5"
                     data-note="Lamp's fourth full-length album, released in 2008. The title plays on illusion, fantasy, dreams, and atmosphere."
                     data-img="https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=600&q=80">
                <div class="cd-cover-wrapper">
                    <img src="https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=600&q=80" class="cd-cover" alt="Lamp Phantasma">
                </div>
                <div class="cd-card-body">
                    <h3 class="cd-card-title">Lamp Phantasma</h3>
                    <p class="cd-card-artist">Lamp</p>
                    <div class="cd-card-meta">
                        <span>2008</span>
                        <span>shibuya-kei</span>
                        <span>$$$</span>
                    </div>
                    <p class="cd-card-desc">Lamp's fourth full-length album, released in 2008. The title plays on illusion, fantasy, dreams, and...</p>
                </div>
            </article>

            <!-- Disco 3 -->
            <article class="cd-card" onclick="openCdModal(this)"
                     data-title="残光 (Afterglow)"
                     data-artist="Lamp"
                     data-year="2007"
                     data-genre="shibuya-kei"
                     data-price="$$$"
                     data-rating="4"
                     data-note="shorter and quieter. this EP was sooooooo good!"
                     data-img="https://images.unsplash.com/photo-1470225620780-dba8ba36b745?w=600&q=80">
                <div class="cd-cover-wrapper">
                    <img src="https://images.unsplash.com/photo-1470225620780-dba8ba36b745?w=600&q=80" class="cd-cover" alt="残光">
                </div>
                <div class="cd-card-body">
                    <h3 class="cd-card-title">残光</h3>
                    <p class="cd-card-artist">Lamp</p>
                    <div class="cd-card-meta">
                        <span>2007</span>
                        <span>shibuya-kei</span>
                        <span>$$$</span>
                    </div>
                    <p class="cd-card-desc">A 2007 compilation EP with six tracks, including 4 AM from Lamp's early demo recordings.</p>
                </div>
            </article>

            <!-- Disco 4 -->
            <article class="cd-card" onclick="openCdModal(this)"
                     data-title="Soyokaze Apartment Room 201"
                     data-artist="Lamp"
                     data-year="2003"
                     data-genre="shibuya-kei"
                     data-price="$$$"
                     data-rating="5"
                     data-note="Lamp's first album, released in 2003. Soyokaze means breeze, chosen to match the easy-going vibe."
                     data-img="https://images.unsplash.com/photo-1498038432885-c6f3f1b912ee?w=600&q=80">
                <div class="cd-cover-wrapper">
                    <img src="https://images.unsplash.com/photo-1498038432885-c6f3f1b912ee?w=600&q=80" class="cd-cover" alt="Soyokaze Apartment">
                </div>
                <div class="cd-card-body">
                    <h3 class="cd-card-title">Soyokaze Apartment Room 201</h3>
                    <p class="cd-card-artist">Lamp</p>
                    <div class="cd-card-meta">
                        <span>2003</span>
                        <span>shibuya-kei</span>
                        <span>$$$</span>
                    </div>
                    <p class="cd-card-desc">Lamp's first album, released in 2003. Soyokaze means breeze, chosen to match the easy-going...</p>
                </div>
            </article>

        </div>
    </section>

</div>

<!-- Modal Popup (Archive Note) -->
<div id="cdModal" class="cd-modal-overlay" onclick="closeCdModal(event)">
    <div class="cd-modal-card" onclick="event.stopPropagation()">
        <button class="cd-modal-close" onclick="closeCdModal(event)"><?php echo t('cd_close'); ?></button>
        
        <div class="cd-modal-left">
            <img id="modalImg" src="" alt="Album Cover" class="cd-modal-cover">
        </div>

        <div class="cd-modal-right">
            <div>
                <span class="mono-label"><?php echo t('cd_note'); ?></span>
                <h2 id="modalTitle" class="cd-modal-title">Afterglow</h2>
                <p id="modalArtist" class="cd-modal-artist">Lamp</p>
                <div id="modalRating" class="cd-modal-rating">★★★★☆</div>
            </div>

            <hr class="cd-modal-divider">

            <p id="modalNote" class="cd-modal-note">shorter and quieter. this EP was sooooooo good!</p>
        </div>
    </div>
</div>

<script>
function openCdModal(card) {
    const modal = document.getElementById('cdModal');
    const img = card.getAttribute('data-img');
    const title = card.getAttribute('data-title');
    const artist = card.getAttribute('data-artist');
    const rating = parseInt(card.getAttribute('data-rating') || '5');
    const note = card.getAttribute('data-note');

    document.getElementById('modalImg').src = img;
    document.getElementById('modalTitle').textContent = title;
    document.getElementById('modalArtist').textContent = artist;
    document.getElementById('modalNote').textContent = note;

    let stars = '';
    for (let i = 1; i <= 5; i++) {
        stars += (i <= rating) ? '★' : '☆';
    }
    document.getElementById('modalRating').textContent = stars;

    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeCdModal(event) {
    const modal = document.getElementById('cdModal');
    modal.classList.remove('active');
    document.body.style.overflow = '';
}
</script>

<?php include 'includes/footer.php'; ?>