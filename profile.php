<?php
$pageTitle = "Perfil";
$currentPage = "profile";
include 'includes/header.php';
?>

<div class="profile-sticky-layout">

    <!-- Columna Izquierda: Estática / Fija al hacer Scroll -->
    <aside class="profile-sticky-sidebar">
        <span class="mono-label">profile / 01</span>
        <h1 class="profile-sticky-title"><?php echo t('nav_profile'); ?></h1>
        <p class="profile-sticky-bio">
            <?php echo t('pf_bio'); ?>
        </p>
    </aside>

    <!-- Columna Derecha: Contenido con Scroll -->
    <main class="profile-scroll-content">

        <!-- Sección 1: Working Thesis / Filosofía principal -->
        <section class="profile-block">
            <span class="mono-label"><?php echo t('pf_thesis'); ?></span>
            <h2 class="thesis-title">
                <?php echo t('pf_thesis_1'); ?><br>
                <span class="accent-green"><?php echo t('pf_thesis_2'); ?></span>
            </h2>
            
            <div class="block-divider"></div>

            <p class="section-lead-text">
                <?php echo t('pf_lead'); ?>
            </p>
        </section>

        <!-- Sección 2: Background / Trayectoria en 2 columnas de texto -->
        <section class="profile-block">
            <span class="mono-label"><?php echo t('pf_background'); ?></span>
            <div class="background-columns">
                <p>
                    <?php echo t('pf_bg_1'); ?>
                </p>
                <p>
                    <?php echo t('pf_bg_2'); ?>
                </p>
            </div>
        </section>

        <!-- Sección 3: Intereses / Enfoques rápidos -->
        <section class="profile-block focus-row">
            <div class="focus-item">
                <span class="focus-label"><?php echo t('pf_studying'); ?></span>
                <span class="focus-val"><?php echo t('pf_studying_v'); ?></span>
            </div>
            <div class="focus-item">
                <span class="focus-label"><?php echo t('pf_building'); ?></span>
                <span class="focus-val"><?php echo t('pf_building_v'); ?></span>
            </div>
            <div class="focus-item">
                <span class="focus-label"><?php echo t('pf_collecting'); ?></span>
                <span class="focus-val"><?php echo t('pf_collecting_v'); ?></span>
            </div>
        </section>

        <!-- Sección 4: Experiencia y Línea de Tiempo -->
        <section class="profile-block">
            <div class="block-header-flex">
                <span class="mono-label"><?php echo t('pf_timeline'); ?></span>
                <span class="mono-label muted">02 / steps</span>
            </div>

            <div class="timeline-minimal">
                <div class="timeline-row">
                    <span class="time-year"><?php echo t('pf_t1_year'); ?></span>
                    <div class="time-details">
                        <h4><?php echo t('pf_t1_title'); ?></h4>
                        <p><?php echo t('pf_t1_text'); ?></p>
                    </div>
                </div>
                <div class="timeline-row">
                    <span class="time-year">2024 — 2025</span>
                    <div class="time-details">
                        <h4><?php echo t('pf_t2_title'); ?></h4>
                        <p><?php echo t('pf_t2_text'); ?></p>
                    </div>
                </div>
            </div>
        </section>

    </main>
</div>

<?php include 'includes/footer.php'; ?>