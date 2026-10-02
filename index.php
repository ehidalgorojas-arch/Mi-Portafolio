<?php
$pageTitle = "Inicio";
$currentPage = "index";
include 'includes/header.php';
?>

<div class="bento-container">

    <!-- Módulo Top Izquierda: Home + Menú de Secciones (5 Columnas) -->
    <article class="bento-card col-5">
        <span class="card-tag">home</span>
        <h1 class="brand-title">PuruR_In</h1>
        <p class="brand-bio">
            20-year-old Web Development student and independent developer. I build web tools, user interfaces, and relational software.
        </p>

        <div class="sections-wrapper">
            <span class="sections-title">sections</span>
            <nav class="sections-links">
                <a href="index.php" class="active">
                    <span class="sec-name">index</span>
                    <span class="sec-desc">— home </span>
                </a>
                <a href="profile.php">
                    <span class="sec-name">profile</span>
                    <span class="sec-desc">— about </span>
                </a>
                <a href="work.php">
                    <span class="sec-name">work</span>
                    <span class="sec-desc">— projects </span>
                </a>
                <a href="toolkit.php">
                    <span class="sec-name">toolkit</span>
                    <span class="sec-desc">— stack </span>
                </a>
                <a href="guestbook.php">
                    <span class="sec-name">guestbook</span>
                    <span class="sec-desc">— messages </span>
                </a>
                <a href="cd-archive.php">
                    <span class="sec-name">cd archive</span>
                    <span class="sec-desc">— collection </span>
                </a>
                <a href="#socials">
                    <span class="sec-name">socials</span>
                    <span class="sec-desc">— links </span>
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
                <span class="profile-role">DAW Student & Backend Developer</span>
            </div>
        </div>

        <div class="profile-body-bento">
            <p>
                Focused on business logic using Java and PHP, relational database design with MySQL (queries, triggers, and stored procedures), and version control with Git.
            </p>
            <p>
                (For now.)
            </p>
        </div>

        <div class="profile-footer-bento">
            <span>📍 Spain</span>
            <span>📅 Member since 2026</span>
            <span>⚡ VS / Eclipse </span>
        </div>
    </article>

    <!-- Módulo Spotify Live / Quiet (12 Columnas en el Bento) -->
    <article class="bento-card col-12 spotify-bento-card">
        <div id="spotify-widget" class="spotify-card quiet">
            <div class="spotify-cover-quiet">
                <span>spotify<br>quiet</span>
            </div>
            <div class="spotify-content">
                <div class="spotify-header">
                    <span class="spotify-badge muted">● live on spotify</span>
                    <a href="https://spotify.com" target="_blank" class="spotify-link-icon">↗</a>
                </div>
                
                <h3 class="spotify-title">not listening</h3>
                <p class="spotify-artist">nothing is playing</p>
                <p class="spotify-subtext">spotify activity will appear here</p>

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
            <span class="card-tag">public development log</span>
            <a href="https://github.com" target="_blank" class="github-link">@github ↗</a>
        </div>

        <h2 class="card-title-lg">github contributions</h2>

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
        <span class="card-tag">01 / CORE STACK</span>
        <h3>Tecnologías clave</h3>
        <ul class="stack-list">
            <li><span class="tech-name">Java & Swing</span> <span class="tech-desc">Desktop Apps</span></li>
            <li><span class="tech-name">MySQL</span> <span class="tech-desc">Triggers & Procedures</span></li>
            <li><span class="tech-name">PHP & HTML5</span> <span class="tech-desc">Web backend</span></li>
            <li><span class="tech-name">Git & VS Code</span> <span class="tech-desc">Control de versiones</span></li>
        </ul>
    </article>

    <!-- Módulo Inferior Derecha: Proyecto Destacado (6 Columnas) -->
    <article class="bento-card col-6">
        <span class="card-tag">02 / DESTACADO</span>
        <h3>Federación Deportiva</h3>
        <p>
            Sistema integral con app Java Swing conectada a portal web en PHP/MySQL para gestión de partidos.
        </p>
        <div class="card-action">
            <a href="work.php" class="link-arrow">Ver proyectos ↗</a>
        </div>
    </article>

    <!-- Módulo Banner Final: Guestbook (12 Columnas) -->
    <article class="bento-card col-12 guestbook-card">
        <span class="card-tag">03 / INTERACCIÓN</span>
        <div class="guestbook-banner">
            <div>
                <h3>Libro de Visitas</h3>
                <p>¿Tienes alguna sugerencia o quieres dejar un mensaje público?</p>
            </div>
            <a href="guestbook.php" class="btn-guestbook">Firmar Guestbook</a>
        </div>
    </article>

</div>

<?php include 'includes/footer.php'; ?>