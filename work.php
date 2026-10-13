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
            <h1 class="work-title"><?php echo t('wk_title'); ?></h1>
        </div>
        <p class="work-description">
            <?php echo t('wk_desc'); ?>
        </p>
    </header>

    <!-- Proyecto Destacado (Ancho completo) -->
    <article class="work-featured-card">
        <div class="featured-badge"><?php echo t('wk_featured_badge'); ?></div>
        
        <div class="featured-content">
            <div class="featured-main-info">
                <span class="work-tech-tag">Java Swing + PHP + MySQL</span>
                <h2 class="featured-title"><?php echo t('wk_f_title'); ?></h2>
                <p class="featured-desc">
                    <?php echo t('wk_f_desc'); ?>
                </p>
                
                <div class="work-tags-list">
                    <span class="tag-item">Java Swing</span>
                    <span class="tag-item">PHP 8</span>
                    <span class="tag-item">MySQL Triggers</span>
                    <span class="tag-item">JDBC</span>
                    <span class="tag-item"><?php echo t('wk_f_tag_mvc'); ?></span>
                </div>
            </div>

            <div class="featured-actions">
                <span class="project-status completed">● <?php echo t('wk_completed'); ?></span>
                <a href="https://github.com" target="_blank" class="work-link-btn"><?php echo t('wk_repo'); ?></a>
            </div>
        </div>
    </article>

    <!-- Rejilla de Proyectos Secundarios / Módulos -->
    <div class="work-grid">

        <!-- Proyecto 3 - COMPLETADO -->
        <article class="work-card">
            <div class="card-top-meta">
                <span class="work-cat">01 / WEB INTERFACE</span>
                <span class="project-status completed">● <?php echo t('wk_completed'); ?></span>
            </div>
            
            <h3 class="card-work-title"><?php echo t('wk_p3_title'); ?></h3>
            <p class="card-work-desc">
                <?php echo t('wk_p3_desc'); ?>
            </p>
            
            <div class="card-work-footer">
                <div class="work-tags-list">
                    <span class="tag-item">PHP</span>
                    <span class="tag-item">HTML5 / CSS3</span>
                </div>
                <a href="https://github.com" target="_blank" rel="noopener" class="work-link-icon">↗</a>
            </div>
        </article>

        <!-- Proyecto 4 - COMPLETADO -->
        <article class="work-card">
            <div class="card-top-meta">
                <span class="work-cat">02 / MUSIC LIBRARY</span>
                <span class="project-status completed">● <?php echo t('wk_completed'); ?></span>
            </div>
            
            <h3 class="card-work-title"><?php echo t('wk_p4_title'); ?></h3>
            <p class="card-work-desc">
                <?php echo t('wk_p4_desc'); ?>
            </p>
            
            <div class="card-work-footer">
                <div class="work-tags-list">
                    <span class="tag-item">PHP Backend</span>
                    <span class="tag-item">Spotify API</span>
                    <span class="tag-item">Filtrado Dinámico</span>
                </div>
                <a href="https://github.com" target="_blank" rel="noopener" class="work-link-icon">↗</a>
            </div>
        </article>

        <!-- Proyecto 1 - EN DESARROLLO -->
        <article class="work-card">
            <div class="card-top-meta">
                <span class="work-cat">03 / JAVA DESKTOP</span>
                <span class="project-status in-progress">◐ <?php echo t('wk_inprogress'); ?></span>
            </div>
            
            <h3 class="card-work-title"><?php echo t('wk_p1_title'); ?></h3>
            <p class="card-work-desc">
                <?php echo t('wk_p1_desc'); ?>
            </p>
            
            <div class="card-work-footer">
                <div class="work-tags-list">
                    <span class="tag-item">Java 17</span>
                    <span class="tag-item">Swing GUI</span>
                </div>
                <a href="https://github.com" target="_blank" rel="noopener" class="work-link-icon">↗</a>
            </div>
        </article>

        <!-- Proyecto 2 - EN DESARROLLO -->
        <article class="work-card">
            <div class="card-top-meta">
                <span class="work-cat">04 / AI & AUTOMATION</span>
                <span class="project-status in-progress">◐ <?php echo t('wk_inprogress'); ?></span>
            </div>
            
            <h3 class="card-work-title"><?php echo t('wk_p2_title'); ?></h3>
            <p class="card-work-desc">
                <?php echo t('wk_p2_desc'); ?>
            </p>
            
            <div class="card-work-footer">
                <div class="work-tags-list">
                    <span class="tag-item">Python</span>
                    <span class="tag-item">AI / Text Processing</span>
                </div>
                <a href="https://github.com" target="_blank" rel="noopener" class="work-link-icon">↗</a>
            </div>
        </article>

    </div>

</div>

<?php include 'includes/footer.php'; ?>