<?php
$currentPage = $currentPage ?? '';
$pageTitle = $pageTitle ?? 'Portafolio';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo ($pageTitle !== 'Portafolio') ? $pageTitle . ' — Portafolio' : 'Portafolio'; ?></title>
    
    <!-- Fuentes tipográficas (DM Mono & Instrument Sans) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:ital,wght@0,300;0,400;0,500;1,400&family=Instrument+Sans:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
    
    <!-- Estilos globales CSS -->
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <div class="site-container">
        <header class="site-header">
            <a href="index.php" class="site-brand">
                <span class="brand-dot"></span>
                <span class="brand-name">dev.daw</span>
            </a>

            <nav class="nav-links">
                <a href="index.php" class="<?php echo ($currentPage == 'index') ? 'active' : ''; ?>"><span class="nav-num">00.</span> index</a>
                <a href="profile.php" class="<?php echo ($currentPage == 'profile') ? 'active' : ''; ?>"><span class="nav-num">01.</span> profile</a>
                <a href="work.php" class="<?php echo ($currentPage == 'work') ? 'active' : ''; ?>"><span class="nav-num">02.</span> work</a>
                <a href="toolkit.php" class="<?php echo ($currentPage == 'toolkit') ? 'active' : ''; ?>"><span class="nav-num">03.</span> toolkit</a>
                <a href="guestbook.php" class="<?php echo ($currentPage == 'guestbook') ? 'active' : ''; ?>"><span class="nav-num">04.</span> guestbook</a>
                <a href="cd-archive.php" class="<?php echo ($currentPage == 'cd-archive') ? 'active' : ''; ?>"><span class="nav-num">05.</span> cd archive</a>
            </nav>

            <div class="header-status">
                <span class="status-pulse"></span>
                <span class="status-text">1.º DAW Student</span>
            </div>
        </header>

        <main class="site-content">