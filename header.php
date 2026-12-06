<?php $seo = getSeo($currentPage); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($seo['title']) ?></title>
    <meta name="description" content="<?= htmlspecialchars($seo['desc']) ?>">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="site-shell">
    <header class="site-header">
        <a class="brand" href="index.php" aria-label="SakayBangka home">
            <span class="brand-mark" aria-hidden="true">S</span>
            <span>Sakay<span class="brand-accent">Bangka</span></span>
        </a>
        <nav class="site-nav" aria-label="Main navigation">
            <?php
            $navigation = [
                'home' => ['index.php', 'Home'],
                'schedule' => ['schedule.php', 'Boat schedule'],
                'routes' => ['routes.php', 'Routes'],
                'ports' => ['ports.php', 'Ports'],
                'announcements' => ['announcements.php', 'Announcements'],
            ];
            foreach ($navigation as $page => [$url, $label]):
            ?>
                <a href="<?= $url ?>" class="<?= $currentPage === $page ? 'active' : '' ?>"
                   <?= $currentPage === $page ? 'aria-current="page"' : '' ?>><?= $label ?></a>
            <?php endforeach; ?>
            <a class="nav-admin" href="admin/login.php">Admin dashboard</a>
        </nav>
    </header>
    <main class="page-content">