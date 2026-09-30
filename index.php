<?php
$pageTitle = "home";
$currentPage = "index";
include 'includes/header.php';
?>

<div class="home-grid">
    <!-- Columna Izquierda: Presentación e Índice -->
    <aside class="home-sidebar">
        <span class="sub-heading">home</span>
        <h1 class="main-title">tu_alias</h1>
        <p class="bio-text">
            Estudiante de 1.º de DAW y desarrollador en formación. 
            Apasionado por la creación de herramientas web, bases de datos y software funcional.
        </p>

        <nav class="sections-menu">
            <span class="sections-title">sections</span>
            <ul>
                <li><a href="index.php" class="active"><span class="nav-name">index</span> <span class="nav-desc">— home / 00</span></a></li>
                <li><a href="profile.php"><span class="nav-name">profile</span> <span class="nav-desc">— about / 01</span></a></li>
                <li><a href="work.php"><span class="nav-name">work</span> <span class="nav-desc">— projects / 02</span></a></li>
                <li><a href="toolkit.php"><span class="nav-name">toolkit</span> <span class="nav-desc">— stack / 03</span></a></li>
                <li><a href="guestbook.php"><span class="nav-name">guestbook</span> <span class="nav-desc">— messages / 04</span></a></li>
                <li><a href="cd-archive.php"><span class="nav-name">cd archive</span> <span class="nav-desc">— collection / 05</span></a></li>
                <li><a href="#socials"><span class="nav-name">socials</span> <span class="nav-desc">— links / 06</span></a></li>
            </ul>
        </nav>
    </aside>

    <!-- Columna Derecha: Tarjetas de Estado y Widgets -->
    <section class="home-widgets">
        <!-- Tarjeta Perfil / Discord -->
        <article class="widget-card profile-card">
            <img src="assets/img/avatar.png" alt="Avatar" class="profile-avatar">
            <div class="profile-info">
                <div class="profile-header">
                    <h2>tu_nombre <span class="user-handle">@tu_usuario</span></h2>
                    <span class="status-badge dnd">dnd</span>
                </div>
                <p class="status-quote">estudiando DAW / Java & PHP</p>
                <span class="since-date">member since 2026</span>
            </div>
        </article>

        <!-- Fila de Actividad y Cuenta Regresiva -->
        <div class="widgets-row">
            <article class="widget-card activity-card">
                <span class="widget-label">activity</span>
                <p class="activity-status">programando en local</p>
                <span class="widget-subtext">vscode is active</span>
            </article>

            <article class="widget-card status-card">
                <span class="widget-label">status</span>
                <p class="activity-status">en desarrollo</p>
                <span class="widget-subtext">maquetando portafolio</span>
            </article>
        </div>

        <!-- Tarjeta de Contribuciones / Github -->
        <article class="widget-card github-card">
            <div class="widget-header">
                <span class="widget-title">public development log</span>
                <a href="https://github.com" target="_blank" class="widget-link">@github ↗</a>
            </div>
            <h3>github contributions</h3>
            <!-- El gráfico de contribuciones se puede generar dinámicamente más adelante -->
            <div class="github-placeholder">
                <p>[ Cuadrícula de contribuciones de GitHub ]</p>
            </div>
        </article>

        <!-- Tarjeta Spotify / Música -->
        <article class="widget-card spotify-card">
            <div class="spotify-status">
                <span class="status-dot"></span>
                <span class="widget-label">live on spotify</span>
            </div>
            <p class="song-title">not listening</p>
            <span class="widget-subtext">nothing is playing</span>
        </article>
    </section>
</div>

<?php include 'includes/footer.php'; ?>