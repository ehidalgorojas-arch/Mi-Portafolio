<?php
$pageTitle = "Toolkit";
$currentPage = "toolkit";
include 'includes/header.php';
?>

<div class="toolkit-container">

    <!-- Encabezado de la página -->
    <header class="toolkit-header">
        <div>
            <span class="mono-label">toolkit / 03</span>
            <h1 class="toolkit-title">stack & herramientas</h1>
        </div>
        <p class="toolkit-description">
            El conjunto de lenguajes, entornos, bases de datos y herramientas de desarrollo que utilizo en mi día a día para construir aplicaciones.
        </p>
    </header>

    <!-- Rejilla Principal de Toolkit -->
    <div class="toolkit-grid">

        <!-- Módulo 1: Lenguajes & Backend (6 Columnas) -->
        <article class="toolkit-card toolkit-col-6">
            <span class="mono-label">01 / CORE LANGUAGES</span>
            <h3>Lenguajes y Backend</h3>
            <p class="toolkit-card-sub">Fundamentos de lógica, desarrollo web y programación orientada a objetos.</p>

            <ul class="toolkit-list">
                <li class="toolkit-item">
                    <div class="item-info">
                        <span class="tech-title">Java 17 / 21</span>
                        <span class="tech-sub">POO, Swing, Estructuras de Datos, JDBC</span>
                    </div>
                    <span class="skill-badge primary">Principal</span>
                </li>
                <li class="toolkit-item">
                    <div class="item-info">
                        <span class="tech-title">PHP 8.x</span>
                        <span class="tech-sub">Desarrollo backend, PDO, Arquitectura MVC</span>
                    </div>
                    <span class="skill-badge primary">Principal</span>
                </li>
                <li class="toolkit-item">
                    <div class="item-info">
                        <span class="tech-title">SQL (MySQL)</span>
                        <span class="tech-sub">Consultas complejas, Joins, Triggers, Vistas</span>
                    </div>
                    <span class="skill-badge primary">Principal</span>
                </li>
                <li class="toolkit-item">
                    <div class="item-info">
                        <span class="tech-title">HTML5 & CSS3</span>
                        <span class="tech-sub">Layouts modernos, CSS Grid, Flexbox, UI Minimalista</span>
                    </div>
                    <span class="skill-badge secondary">Frontend</span>
                </li>
            </ul>
        </article>

        <!-- Módulo 2: Entorno & Herramientas de Desarrollo (6 Columnas) -->
        <article class="toolkit-card toolkit-col-6">
            <span class="mono-label">02 / DEV ENVIRONMENT</span>
            <h3>Entorno & Herramientas</h3>
            <p class="toolkit-card-sub">Software y utilidades para el flujo de trabajo diario.</p>

            <ul class="toolkit-list">
                <li class="toolkit-item">
                    <div class="item-info">
                        <span class="tech-title">VS Code & NetBeans / IntelliJ</span>
                        <span class="tech-sub">IDEs principales para desarrollo Web y Java</span>
                    </div>
                    <span class="skill-badge tag">IDE</span>
                </li>
                <li class="toolkit-item">
                    <div class="item-info">
                        <span class="tech-title">Git & GitHub</span>
                        <span class="tech-sub">Control de versiones, flujo de ramas, Commits atómicos</span>
                    </div>
                    <span class="skill-badge tag">VCS</span>
                </li>
                <li class="toolkit-item">
                    <div class="item-info">
                        <span class="tech-title">MySQL Workbench</span>
                        <span class="tech-sub">Modelado E/R, administración de esquemas BDD</span>
                    </div>
                    <span class="skill-badge tag">Database</span>
                </li>
                <li class="toolkit-item">
                    <div class="item-info">
                        <span class="tech-title">XAMPP / Apache</span>
                        <span class="tech-sub">Servidor local y entorno de pruebas PHP</span>
                    </div>
                    <span class="skill-badge tag">Server</span>
                </li>
            </ul>
        </article>

        <!-- Módulo 3: Sistemas & Filosofía (4 Columnas) -->
        <article class="toolkit-card toolkit-col-4">
            <span class="mono-label">03 / OS & TERMINAL</span>
            <h3>Sistemas Operativos</h3>
            <ul class="toolkit-simple-list">
                <li>
                    <strong>Windows 11:</strong> Entorno principal de desarrollo y suite DAW.
                </li>
                <li>
                    <strong>Linux (Debian / WSL):</strong> Terminal Bash, comandos de sistema y scripts.
                </li>
            </ul>
        </article>

        <!-- Módulo 4: Buenas Prácticas (4 Columnas) -->
        <article class="toolkit-card toolkit-col-4">
            <span class="mono-label">04 / PRACTICES</span>
            <h3>Principios de Código</h3>
            <ul class="toolkit-simple-list">
                <li>Normalización de Bases de Datos (1FN, 2FN, 3FN).</li>
                <li>Estructuración limpia de carpetas y archivos PHP.</li>
                <li>Comentarios descriptivos y documentación de código.</li>
            </ul>
        </article>

        <!-- Módulo 5: En Aprendizaje / Futuro (4 Columnas) -->
        <article class="toolkit-card toolkit-col-4">
            <span class="mono-label">05 / LEARNING NEXT</span>
            <h3>Explorando actualmente</h3>
            <ul class="toolkit-simple-list">
                <li>Patrones de diseño en Java (DAO, Singleton).</li>
                <li>Seguridad web básica (prevención SQLi y XSS).</li>
                <li>Despliegue en VPS Linux con Apache/Nginx.</li>
            </ul>
        </article>

    </div>

</div>

<?php include 'includes/footer.php'; ?>