<?php
require __DIR__ . '/_auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | SakayBangka</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<header class="admin-header">
    <a href="../index.php">← View website</a>
    <h1>Admin dashboard</h1>
    <a class="admin-logout" href="logout.php">Log out</a>
</header>
<main class="page-content">
    <section class="page-intro">
        <p class="eyebrow">SakayBangka management</p>
        <h1>Keep every crossing up to date.</h1>
        <p>Manage the schedules, routes, port locations, and announcements passengers see on the website.</p>
    </section>
    <section class="admin-grid" aria-label="Admin sections">
        <a class="admin-link-card" href="schedules.php"><strong>Boat schedules</strong><span>Add, update, and remove departures.</span></a>
        <a class="admin-link-card" href="routes.php"><strong>Routes &amp; destinations</strong><span>Maintain crossings and trip details.</span></a>
        <a class="admin-link-card" href="ports.php"><strong>Port locations</strong><span>Update addresses and map links.</span></a>
        <a class="admin-link-card" href="announcements.php"><strong>Announcements</strong><span>Publish delays and travel updates.</span></a>
    </section>
    <p><a class="button button-outline" href="../index.php">Back to passenger website</a></p>
</main>
</body>
</html>
