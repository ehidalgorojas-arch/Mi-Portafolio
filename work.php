<?php
$pageTitle = "Proyectos";
$currentPage = "work";
include 'includes/header.php';
?>

<div class="work-container">

    <!-- Encabezado de la página -->
    <header class="work-header">
        <div>
            <span class="mono-label">work / 02</span>
            <h1 class="work-title">proyectos y trabajos</h1>
        </div>
        <p class="work-description">
            Una selección de aplicaciones de escritorio, herramientas web y sistemas de bases de datos desarrollados durante DAW y de forma independiente.
        </p>
    </header>

    <!-- Proyecto Destacado (Ancho completo) -->
    <article class="work-featured-card">
        <div class="featured-badge">PROYECTO DESTACADO</div>
        
        <div class="featured-content">
            <div class="featured-main-info">
                <span class="work-tech-tag">Java Swing + PHP + MySQL</span>
                <h2 class="featured-title">Sistema de Gestión para Federación Deportiva</h2>
                <p class="featured-desc">
                    Plataforma híbrida compuesta por un cliente de escritorio en Java para árbitros/administradores y una aplicación web en PHP para consulta de clasificaciones, actas y estadísticas en tiempo real.
                </p>
                
                <div class="work-tags-list">
                    <span class="tag-item">Java Swing</span>
                    <span class="tag-item">PHP 8</span>
                    <span class="tag-item">MySQL Triggers</span>
                    <span class="tag-item">JDBC</span>
                    <span class="tag-item">Arquitectura MVC</span>
                </div>
            </div>

            <div class="featured-actions">
                <span class="project-status completed">● Completado</span>
                <a href="https://github.com" target="_blank" class="work-link-btn">Ver repositorio ↗</a>
            </div>
        </div>
    </article>

    <!-- Rejilla de Proyectos Secundarios / Módulos -->
    <div class="work-grid">

        <!-- Proyecto 1 -->
        <article class="work-card">
            <div class="card-top-meta">
                <span class="work-cat">01 / BACKEND & BDD</span>
                <span class="project-status completed">● Completado</span>
            </div>
            
            <h3 class="card-work-title">Diseño BDD & Triggers Tienda Online</h3>
            <p class="card-work-desc">
                Modelo relacional completo en MySQL con procedimientos almacenados para control de stock, triggers de auditoría y cálculo automático de facturación.
            </p>
            
            <div class="card-work-footer">
                <div class="work-tags-list">
                    <span class="tag-item">MySQL</span>
                    <span class="tag-item">SQL Workbench</span>
                </div>
                <a href="https://github.com" target="_blank" class="work-link-icon">↗</a>
            </div>
        </article>

        <!-- Proyecto 2 -->
        <article class="work-card">
            <div class="card-top-meta">
                <span class="work-cat">02 / JAVA DESKTOP</span>
                <span class="project-status in-progress">◐ En desarrollo</span>
            </div>
            
            <h3 class="card-work-title">Gestor de Archivos y Tareas CLI/GUI</h3>
            <p class="card-work-desc">
                Herramienta en Java para organización automática de descargas, renombrado masivo de archivos y ejecución de scripts de limpieza en el sistema.
            </p>
            
            <div class="card-work-footer">
                <div class="work-tags-list">
                    <span class="tag-item">Java 17</span>
                    <span class="tag-item">IO / Files API</span>
                </div>
                <a href="https://github.com" target="_blank" class="work-link-icon">↗</a>
            </div>
        </article>

        <!-- Proyecto 3 -->
        <article class="work-card">
            <div class="card-top-meta">
                <span class="work-cat">03 / WEB INTERFACE</span>
                <span class="project-status completed">● Completado</span>
            </div>
            
            <h3 class="card-work-title">Portafolio Personal Minimalista</h3>
            <p class="card-work-desc">
                Este sitio web. Diseñado con arquitectura modular PHP, CSS Grid en formato Bento y estética editorial orientada a desarrolladores.
            </p>
            
            <div class="card-work-footer">
                <div class="work-tags-list">
                    <span class="tag-item">PHP</span>
                    <span class="tag-item">HTML5 / CSS3</span>
                </div>
                <a href="https://github.com" target="_blank" class="work-link-icon">↗</a>
            </div>
        </article>

        <!-- Proyecto 4 -->
        <article class="work-card">
            <div class="card-top-meta">
                <span class="work-cat">04 / UTILITY</span>
                <span class="project-status planned">○ Planeado</span>
            </div>
            
            <h3 class="card-work-title">Lector de CDs y Colección Musical</h3>
            <p class="card-work-desc">
                API local en PHP para catálogo de álbumes en formato CD, vinculada con la sección CD Archive del portafolio.
            </p>
            
            <div class="card-work-footer">
                <div class="work-tags-list">
                    <span class="tag-item">PHP API</span>
                    <span class="tag-item">JSON DB</span>
                </div>
                <a href="https://github.com" target="_blank" class="work-link-icon">↗</a>
            </div>
        </article>

    </div>

</div>

<?php include 'includes/footer.php'; ?>