<?php
require_once __DIR__ . '/lang.php';
$currentPage = $currentPage ?? '';
$pageTitle = $pageTitle ?? 'Portafolio';
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo ($pageTitle !== 'Portafolio') ? $pageTitle . ' — Portafolio' : 'Portafolio'; ?></title>

    <!-- Fuentes tipográficas (DM Mono & Instrument Sans) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:ital,wght@0,300;0,400;0,500;1,400&family=Instrument+Sans:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">

    <!-- Font Awesome Icons CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.0/css/all.min.css" integrity="sha512-9uX65/EOBCZ7wLvq1SGhuP37a+RPTGbJ5NJPk7P7ShcFMw6KjundLND3nW0LSWzjmFSaIral6l+eCwycPPtNuA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Estilos globales CSS -->
    <link rel="stylesheet" href="assets/css/styles.css?v=<?php echo time(); ?>">
    <script src="assets/js/theme.js"></script>
</head>

<body data-page="<?php echo $currentPage; ?>">
    <header class="site-header">
        <div class="header-inner">
            <a href="index.php" class="site-brand">
                <span class="brand-dot"></span>
                <span class="brand-name">home</span>
            </a>

            <nav class="nav-links">
                <a href="index.php" class="<?php echo ($currentPage == 'index') ? 'active' : ''; ?>"><?php echo t('nav_index'); ?></a>
                <a href="profile.php" class="<?php echo ($currentPage == 'profile') ? 'active' : ''; ?>"><?php echo t('nav_profile'); ?></a>
                <a href="work.php" class="<?php echo ($currentPage == 'work') ? 'active' : ''; ?>"><?php echo t('nav_work'); ?></a>
                <a href="toolkit.php" class="<?php echo ($currentPage == 'toolkit') ? 'active' : ''; ?>"><?php echo t('nav_toolkit'); ?></a>
                <a href="guestbook.php" class="<?php echo ($currentPage == 'guestbook') ? 'active' : ''; ?>"><?php echo t('nav_guestbook'); ?></a>
                <a href="cd-archive.php" class="<?php echo ($currentPage == 'cd-archive') ? 'active' : ''; ?>"><?php echo t('nav_cd'); ?></a>
            </nav>

            <div class="header-status">
                <div class="lang-menu">
                    <img src="assets/img/idioma.png" alt="Idioma" class="lang-icon">
                    <button class="status-text" type="button"><?php echo t('lang_label'); ?>: <?php echo strtoupper($lang); ?> ▾</button>
                    <ul class="lang-options">
                        <li><a href="?lang=es">Español</a></li>
                        <li><a href="?lang=en">English</a></li>
                    </ul>
                </div>

                <button class="theme-toggle" id="theme-toggle" title="Toggle dark/light mode" aria-label="Toggle theme">
                    <i class="fas fa-moon"></i>
                </button>
            </div>
        </div>
    </header>

    <div class="site-container">
        <main class="site-content">