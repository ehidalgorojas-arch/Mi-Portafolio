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
            <h1 class="toolkit-title"><?php echo t('tk_title'); ?></h1>
        </div>
        <p class="toolkit-description">
            <?php echo t('tk_desc'); ?>
        </p>
    </header>

    <!-- Rejilla Principal de Toolkit -->
    <div class="toolkit-grid">

        <!-- Módulo 1: Lenguajes & Backend (6 Columnas) -->
        <article class="toolkit-card toolkit-col-6">
            <span class="mono-label">01 / CORE LANGUAGES</span>
            <h3><?php echo t('tk_c1_title'); ?></h3>
            <p class="toolkit-card-sub"><?php echo t('tk_c1_sub'); ?></p>

            <ul class="toolkit-list">
                <li class="toolkit-item">
                    <div class="item-info">
                        <span class="tech-title">Java 17 / 21</span>
                        <span class="tech-sub"><?php echo t('tk_java'); ?></span>
                    </div>
                    <span class="skill-badge primary"><?php echo t('tk_primary'); ?></span>
                </li>
                <li class="toolkit-item">
                    <div class="item-info">
                        <span class="tech-title">PHP 8.x</span>
                        <span class="tech-sub"><?php echo t('tk_php'); ?></span>
                    </div>
                    <span class="skill-badge primary"><?php echo t('tk_primary'); ?></span>
                </li>
                <li class="toolkit-item">
                    <div class="item-info">
                        <span class="tech-title">SQL (MySQL)</span>
                        <span class="tech-sub"><?php echo t('tk_sql'); ?></span>
                    </div>
                    <span class="skill-badge primary"><?php echo t('tk_primary'); ?></span>
                </li>
                <li class="toolkit-item">
                    <div class="item-info">
                        <span class="tech-title">HTML5 & CSS3</span>
                        <span class="tech-sub"><?php echo t('tk_html'); ?></span>
                    </div>
                    <span class="skill-badge secondary">Frontend</span>
                </li>
            </ul>
        </article>

        <!-- Módulo 2: Entorno & Herramientas de Desarrollo (6 Columnas) -->
        <article class="toolkit-card toolkit-col-6">
            <span class="mono-label">02 / DEV ENVIRONMENT</span>
            <h3><?php echo t('tk_c2_title'); ?></h3>
            <p class="toolkit-card-sub"><?php echo t('tk_c2_sub'); ?></p>

            <ul class="toolkit-list">
                <li class="toolkit-item">
                    <div class="item-info">
                        <span class="tech-title">VS Code & NetBeans / IntelliJ</span>
                        <span class="tech-sub"><?php echo t('tk_ide'); ?></span>
                    </div>
                    <span class="skill-badge tag">IDE</span>
                </li>
                <li class="toolkit-item">
                    <div class="item-info">
                        <span class="tech-title">Git & GitHub</span>
                        <span class="tech-sub"><?php echo t('tk_git'); ?></span>
                    </div>
                    <span class="skill-badge tag">VCS</span>
                </li>
                <li class="toolkit-item">
                    <div class="item-info">
                        <span class="tech-title">MySQL Workbench</span>
                        <span class="tech-sub"><?php echo t('tk_wb'); ?></span>
                    </div>
                    <span class="skill-badge tag"><?php echo t('tk_database'); ?></span>
                </li>
                <li class="toolkit-item">
                    <div class="item-info">
                        <span class="tech-title">XAMPP / Apache</span>
                        <span class="tech-sub"><?php echo t('tk_xampp'); ?></span>
                    </div>
                    <span class="skill-badge tag"><?php echo t('tk_server'); ?></span>
                </li>
            </ul>
        </article>

        <!-- Módulo 3: Sistemas & Filosofía (4 Columnas) -->
        <article class="toolkit-card toolkit-col-4">
            <span class="mono-label">03 / OS & TERMINAL</span>
            <h3><?php echo t('tk_c3_title'); ?></h3>
            <ul class="toolkit-simple-list">
                <li>
                    <strong>Windows 11:</strong> <?php echo t('tk_win'); ?>
                </li>
                <li>
                    <strong>Linux (Debian / WSL):</strong> <?php echo t('tk_linux'); ?>
                </li>
            </ul>
        </article>

        <!-- Módulo 4: Buenas Prácticas (4 Columnas) -->
        <article class="toolkit-card toolkit-col-4">
            <span class="mono-label">04 / PRACTICES</span>
            <h3><?php echo t('tk_c4_title'); ?></h3>
            <ul class="toolkit-simple-list">
                <li><?php echo t('tk_c4_1'); ?></li>
                <li><?php echo t('tk_c4_2'); ?></li>
                <li><?php echo t('tk_c4_3'); ?></li>
            </ul>
        </article>

        <!-- Módulo 5: En Aprendizaje / Futuro (4 Columnas) -->
        <article class="toolkit-card toolkit-col-4">
            <span class="mono-label">05 / LEARNING NEXT</span>
            <h3><?php echo t('tk_c5_title'); ?></h3>
            <ul class="toolkit-simple-list">
                <li><?php echo t('tk_c5_1'); ?></li>
                <li><?php echo t('tk_c5_2'); ?></li>
                <li><?php echo t('tk_c5_3'); ?></li>
            </ul>
        </article>

    </div>

</div>

<?php include 'includes/footer.php'; ?>