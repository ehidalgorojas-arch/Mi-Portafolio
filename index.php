<?php
$pageTitle = "Inicio";
$currentPage = "index";
include 'includes/header.php';
include 'includes/icon_helper.php';
?>

<div class="bento-container">

    <!-- Módulo Top Izquierda: Home + Menú de Secciones (5 Columnas) -->
    <article class="bento-card col-5">
        <span class="card-tag">home</span>
        <h1 class="brand-title">PuruR_In</h1>
        <p class="brand-bio">
            <?php echo t('home_bio'); ?>
        </p>

        <div class="sections-wrapper">
            <span class="sections-title"><?php echo t('sections_title'); ?></span>
            <nav class="sections-links">
                <a href="index.php" class="active">
                    <span class="sec-name"><?php echo t('nav_index'); ?></span>
                    <span class="sec-desc"><?php echo t('desc_home'); ?></span>
                </a>
                <a href="profile.php">
                    <span class="sec-name"><?php echo t('nav_profile'); ?></span>
                    <span class="sec-desc"><?php echo t('desc_about'); ?></span>
                </a>
                <a href="work.php">
                    <span class="sec-name"><?php echo t('nav_work'); ?></span>
                    <span class="sec-desc"><?php echo t('desc_projects'); ?></span>
                </a>
                <a href="toolkit.php">
                    <span class="sec-name"><?php echo t('nav_toolkit'); ?></span>
                    <span class="sec-desc"><?php echo t('desc_stack'); ?></span>
                </a>
                <a href="guestbook.php">
                    <span class="sec-name"><?php echo t('nav_guestbook'); ?></span>
                    <span class="sec-desc"><?php echo t('desc_messages'); ?></span>
                </a>
                <a href="cd-archive.php">
                    <span class="sec-name"><?php echo t('nav_cd'); ?></span>
                    <span class="sec-desc"><?php echo t('desc_collection'); ?></span>
                </a>
                <a href="#socials">
                    <span class="sec-name"><?php echo t('sec_socials'); ?></span>
                    <span class="sec-desc"><?php echo t('desc_links'); ?></span>
                </a>
            </nav>
        </div>
    </article>

    <!-- Módulo Top Derecha: Perfil, Avatar & Estado (7 Columnas) -->
    <article class="bento-card col-7 profile-bento-card">
        <div class="profile-header-bento">
            <div class="avatar-wrapper">
                <img src="assets/img/avatar.png" alt="Avatar" class="profile-avatar">
                <span class="status-dot dnd" title="Do Not Disturb"></span>
            </div>

            <div class="profile-meta-top">
                <div class="name-row">
                    <h2>PuruR_In</h2>
                    <span class="user-handle">@purur_in</span>
                    <span class="status-badge">dnd</span>
                </div>
                <span class="profile-role"><?php echo t('profile_role'); ?></span>
            </div>
        </div>

        <div class="profile-body-bento">
            <p>
                <?php echo t('profile_body1'); ?>
            </p>
            <p>
                <?php echo t('profile_body2'); ?>
            </p>
        </div>

        <div class="profile-footer-bento">
            <span><?php echo process_icons_in_text(t('profile_location')); ?></span>
            <span><?php echo process_icons_in_text(t('profile_member')); ?></span>
            <span><?php echo process_icons_in_text('⚡ VS / Eclipse'); ?></span>
        </div>
    </article>

    <!-- Módulo Spotify Live / Quiet (12 Columnas en el Bento) -->
    <article class="bento-card col-12 spotify-bento-card">
        <div id="spotify-widget" class="spotify-card quiet">
            <div class="spotify-cover-quiet">
                <span>spotify<br><?php echo t('spotify_quiet'); ?></span>
            </div>
            <div class="spotify-content">
                <div class="spotify-header">
                    <span class="spotify-badge muted"><?php echo t('spotify_live'); ?></span>
                    <a href="https://spotify.com" target="_blank" class="spotify-link-icon">↗</a>
                </div>
                
                <h3 class="spotify-title"><?php echo t('spotify_title'); ?></h3>
                <p class="spotify-artist"><?php echo t('spotify_artist'); ?></p>
                <p class="spotify-subtext"><?php echo t('spotify_sub'); ?></p>

                <div class="spotify-timeline">
                    <div class="spotify-line"></div>
                    <div class="spotify-times">
                        <span>--:--</span>
                        <span>--:--</span>
                    </div>
                </div>
            </div>
        </div>
    </article>

    <!-- Módulo Central: Public Development Log / GitHub (12 Columnas) -->
    <article class="bento-card col-12 github-card">
        <div class="card-header-flex">
            <span class="card-tag"><?php echo t('github_tag'); ?></span>
            <a href="https://github.com" target="_blank" class="github-link">@github ↗</a>
        </div>

        <h2 class="card-title-lg"><?php echo t('github_title'); ?></h2>

        <div class="github-graph-container">
            <div class="graph-months">
                <span>Oct</span><span>Nov</span><span>Dic</span><span>Ene</span>
                <span>Feb</span><span>Mar</span><span>Abr</span><span>May</span>
                <span>Jun</span><span>Jul</span><span>Ago</span><span>Sep</span>
            </div>
            <div class="graph-grid">
                <?php
                for ($i = 0; $i < 96; $i++):
                    $rand = rand(0, 10);
                    $levelClass = '';
                    if ($rand > 8) $levelClass = 'lvl-4';
                    elseif ($rand > 6) $levelClass = 'lvl-3';
                    elseif ($rand > 4) $levelClass = 'lvl-2';
                    elseif ($rand > 2) $levelClass = 'lvl-1';
                ?>
                    <div class="graph-cell <?php echo $levelClass; ?>"></div>
                <?php endfor; ?>
            </div>
        </div>
    </article>

    <!-- Módulo Inferior Izquierda: Core Stack (6 Columnas) -->
    <article class="bento-card col-6">
        <span class="card-tag"><?php echo t('core_stack_tag'); ?></span>
        <h3><?php echo t('core_stack_title'); ?></h3>
        <ul class="stack-list">
            <li><span class="tech-name">Java & Swing</span> <span class="tech-desc"><?php echo t('stack_desktop'); ?></span></li>
            <li><span class="tech-name">MySQL</span> <span class="tech-desc"><?php echo t('stack_mysql'); ?></span></li>
            <li><span class="tech-name">PHP & HTML5</span> <span class="tech-desc"><?php echo t('stack_web'); ?></span></li>
            <li><span class="tech-name">Git & VS Code</span> <span class="tech-desc"><?php echo t('stack_git'); ?></span></li>
        </ul>
    </article>

    <!-- Módulo Inferior Derecha: Proyecto Destacado (6 Columnas) -->
    <article class="bento-card col-6">
        <span class="card-tag"><?php echo t('featured_tag'); ?></span>
        <h3><?php echo t('featured_title'); ?></h3>
        <p>
            <?php echo t('featured_text'); ?>
        </p>
        <div class="card-action">
            <a href="work.php" class="link-arrow"><?php echo t('featured_link'); ?></a>
        </div>
    </article>

    <!-- Módulo Banner Final: Guestbook (12 Columnas) -->
    <article class="bento-card col-12 guestbook-card">
        <span class="card-tag"><?php echo t('guest_tag'); ?></span>
        <div class="guestbook-banner">
            <div>
                <h3><?php echo t('guest_title'); ?></h3>
                <p><?php echo t('guest_text'); ?></p>
            </div>
            <a href="guestbook.php" class="btn-guestbook"><?php echo t('guest_btn'); ?></a>
        </div>
    </article>

</div>

<?php include 'includes/footer.php'; ?>