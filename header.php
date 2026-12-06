<?php $seo = getSeo($currentPage); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($seo['title']) ?></title>
    <meta name="description" content="<?= htmlspecialchars($seo['desc']) ?>">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav>
    <a href="index.php">Home</a>
    <a href="schedule.php">Schedule</a>
    <a href="routes.php">Routes</a>
    <a href="ports.php">Ports</a>
    <a href="announcements.php">Announcements</a>
    <a href="admin/login.php">Admin</a>
</nav>
<main>