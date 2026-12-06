<?php
require __DIR__ . '/seo.php';
$currentPage = 'routes';
require __DIR__ . '/header.php';
require __DIR__ . '/firebase.php';

$routes = getFirestore()->collection('routes')->orderBy('origin')->documents();
?>
<section class="page-intro">
    <p class="eyebrow">Island crossings</p>
    <h1><?= htmlspecialchars($seo['h1']) ?></h1>
    <p>Find a crossing, compare trip details, and check the schedule before you travel.</p>
</section>

<section class="route-grid" aria-label="Available boat routes">
    <?php $routeNumber = 0; ?>
    <?php foreach ($routes as $doc): ?>
        <?php if (!$doc->exists()) continue; $route = $doc->data(); $routeNumber++; ?>
        <a class="route-card" href="schedule.php?destination=<?= rawurlencode($route['destination'] ?? '') ?>">
            <div class="route-topline">
                <span class="route-number">Crossing <?= sprintf('%02d', $routeNumber) ?></span>
                <span class="route-arrow" aria-hidden="true">↗</span>
            </div>
            <h3><?= htmlspecialchars($route['origin'] ?? 'Port') ?> → <?= htmlspecialchars($route['destination'] ?? 'Island') ?></h3>
            <p class="route-meta"><?= htmlspecialchars($route['description'] ?? $route['duration'] ?? 'See available departures') ?></p>
            <span class="route-cta">View route &amp; departure ports <span aria-hidden="true">→</span></span>
        </a>
    <?php endforeach; ?>
    <?php if ($routeNumber === 0): ?>
        <p class="empty-state">No routes have been published yet. Please check back soon.</p>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/footer.php'; ?>
