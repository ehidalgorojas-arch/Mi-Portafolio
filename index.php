<?php
$pageTitle = "Inicio";
$currentPage = "index";
include 'includes/header.php';
?>

<!-- Tarjeta de Perfil Hero Superior -->
<section class="profile-hero-card">
    <div class="avatar-wrapper">
        <img src="assets/img/avatar.png" alt="Avatar" class="profile-avatar">
        <span class="status-dot dnd" title="Do Not Disturb"></span>
    </div>
    
    <div class="profile-hero-info">
        <div class="profile-top-row">
            <div class="identity">
                <h1 class="user-name">tu_nombre</h1>
                <span class="user-handle">@tu_usuario</span>
            </div>
            <span class="status-badge">dnd</span>
        </div>

        <p class="profile-tagline">1.º DAW Student & Backend Developer</p>

        <p class="profile-bio">
            Enfocado en la lógica de negocio con Java y PHP, diseño de bases de datos relacionales en MySQL (consultas, triggers, procedimientos) y control de versiones con Git.
        </p>

        <div class="profile-meta-footer">
            <span class="meta-item">📍 España</span>
            <span class="meta-item">📅 Member since 2026</span>
        </div>
    </div>
</section>

<!-- Grilla Principal (Bento Grid) -->
<section class="bento-grid">

    <!-- Bloque 1: Public Development Log (GitHub Contributions) -->
    <article class="bento-card card-wide github-card">
        <div class="card-header-flex">
            <span class="card-tag">public development log</span>
            <a href="https://github.com" target="_blank" class="github-link">@github ↗</a>
        </div>
        
        <h2 class="card-title-lg">github contributions</h2>

        <!-- Cuadrícula de contribuciones simulación GitHub -->
        <div class="github-graph-container">
            <div class="graph-months">
                <span>Oct</span><span>Nov</span><span>Dic</span><span>Ene</span>
                <span>Feb</span><span>Mar</span><span>Abr</span><span>May</span>
                <span>Jun</span><span>Jul</span><span>Ago</span><span>Sep</span>
            </div>
            <div class="graph-grid">
                <?php 
                // Genera una matriz visual con intensidades de verde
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

    <!-- Bloque 2: Core Stack -->
    <article class="bento-card">
        <span class="card-tag">01 / CORE STACK</span>
        <h3>Tecnologías clave</h3>
        <ul class="stack-list">
            <li><span class="tech-name">Java & Swing</span> <span class="tech-desc">Desktop Apps</span></li>
            <li><span class="tech-name">MySQL</span> <span class="tech-desc">Triggers & Procedures</span></li>
            <li><span class="tech-name">PHP & HTML5</span> <span class="tech-desc">Web backend</span></li>
            <li><span class="tech-name">Git & VS Code</span> <span class="tech-desc">Control de versiones</span></li>
        </ul>
    </article>

    <!-- Bloque 3: Proyecto Destacado -->
    <article class="bento-card">
        <span class="card-tag">02 / DESTACADO</span>
        <h3>Federación Deportiva</h3>
        <p>
            Sistema integral con app Java Swing conectada simultáneamente a un portal web en PHP/MySQL para gestión de partidos, clasificaciones y permisos.
        </p>
        <div class="card-action">
            <a href="work.php" class="link-arrow">Ver todos los proyectos ↗</a>
        </div>
    </article>

    <!-- Bloque 4: Guestbook CTA -->
    <article class="bento-card card-wide">
        <span class="card-tag">03 / INTERACCIÓN</span>
        <div class="guestbook-banner">
            <div>
                <h3>Libro de Visitas</h3>
                <p>¿Tienes alguna sugerencia o quieres dejar un mensaje público?</p>
            </div>
            <a href="guestbook.php" class="btn-guestbook">Firmar Guestbook</a>
        </div>
    </article>

</section>

<?php include 'includes/footer.php'; ?>