<?php
require __DIR__ . '/seo.php';
$currentPage = 'home';
require __DIR__ . '/header.php';
require __DIR__ . '/firebase.php';

$db = getFirestore();
$routes = $db->collection('routes')->orderBy('origin')->limit(3)->documents();
$announcements = $db->collection('announcements')
    ->orderBy('created_at', 'DESC')
    ->limit(2)
    ->documents();
?>
<section class="hero">
    <div class="hero-content">
        <p class="eyebrow">Your island trip starts here</p>
        <h1><?= htmlspecialchars($seo['h1']) ?></h1>
        <p class="hero-copy">SakayBangka brings boat schedules, island routes, port information, and travel updates together in one easy place.</p>
        <form action="schedule.php" method="get" class="search-form">
            <input type="search" name="destination" placeholder="Where would you like to go?"
                   aria-label="Search boat schedules by destination">
            <button type="submit" class="button-light">Find a boat</button>
        </form>
    </div>
</section>

<section class="content-section" aria-labelledby="routes-title">
    <div class="section-heading">
        <div>
            <p class="eyebrow">Popular crossings</p>
            <h2 id="routes-title">Different islands. One easy starting point.</h2>
            <p>Explore routes and plan your next trip across the islands.</p>
        </div>
        <a class="text-link" href="routes.php">Explore all routes <span aria-hidden="true">→</span></a>
    </div>
    <?php $routeNumber = 0; ?>
    <div class="route-grid">
        <?php foreach ($routes as $doc): ?>
            <?php if (!$doc->exists()) continue; $route = $doc->data(); $routeNumber++; ?>
            <a class="route-card" href="schedule.php?destination=<?= rawurlencode($route['destination'] ?? '') ?>">
                <div class="route-topline">
                    <span class="route-number">Crossing <?= sprintf('%02d', $routeNumber) ?></span>
                    <span class="route-arrow" aria-hidden="true">↗</span>
                </div>
                <h3><?= htmlspecialchars($route['origin'] ?? 'Port') ?> → <?= htmlspecialchars($route['destination'] ?? 'Island') ?></h3>
                <p class="route-meta"><?= htmlspecialchars($route['description'] ?? $route['duration'] ?? 'Check the latest boat schedule') ?></p>
                <span class="route-cta">View route &amp; departure ports <span aria-hidden="true">→</span></span>
            </a>
        <?php endforeach; ?>
    </div>
    <?php if ($routeNumber === 0): ?>
        <p class="empty-state">New island routes will appear here as soon as they are published.</p>
    <?php endif; ?>
</section>

<section class="content-section" aria-labelledby="travel-info-title">
    <div class="section-heading">
        <div>
            <p class="eyebrow">Plan with confidence</p>
            <h2 id="travel-info-title">Everything you need before boarding.</h2>
        </div>
    </div>
    <div class="info-grid">
        <a class="info-card" href="schedule.php">
            <p class="eyebrow">01 / Times</p><h3>Boat schedule</h3>
            <p>Check departure times, arrival times, and trip status.</p>
        </a>
        <a class="info-card" href="ports.php">
            <p class="eyebrow">02 / Places</p><h3>Port locations</h3>
            <p>Find terminal addresses and map directions.</p>
        </a>
        <a class="info-card" href="announcements.php">
            <p class="eyebrow">03 / Updates</p><h3>Travel announcements</h3>
            <p>Stay up to date with delays and schedule changes.</p>
        </a>
    </div>
</section>

<section class="content-section" aria-labelledby="announcements-title">
    <div class="section-heading">
        <div>
            <p class="eyebrow">Stay informed</p>
            <h2 id="announcements-title">Latest announcements</h2>
        </div>
        <a class="text-link" href="announcements.php">All announcements <span aria-hidden="true">→</span></a>
    </div>
    <div class="announcement-list">
        <?php $announcementCount = 0; ?>
        <?php foreach ($announcements as $doc): ?>
            <?php if (!$doc->exists()) continue; $announcement = $doc->data(); $announcementCount++; ?>
            <article class="announcement-card">
                <div class="announcement-topline">
                    <span class="announcement-type"><?= htmlspecialchars($announcement['type'] ?? 'update') ?></span>
                </div>
                <h3><?= htmlspecialchars($announcement['title'] ?? 'Travel update') ?></h3>
                <p><?= htmlspecialchars($announcement['body'] ?? '') ?></p>
            </article>
        <?php endforeach; ?>
        <?php if ($announcementCount === 0): ?>
            <p class="empty-state">There are no new announcements right now.</p>
        <?php endif; ?>
    </div>
</section>
<?php require __DIR__ . '/footer.php'; ?>