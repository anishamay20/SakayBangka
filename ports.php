<?php
require __DIR__ . '/seo.php';
$currentPage = 'ports';
require __DIR__ . '/header.php';
require __DIR__ . '/firebase.php';

$ports = getFirestore()->collection('ports')->orderBy('name')->documents();
?>
<section class="page-intro">
    <p class="eyebrow">Where to board</p>
    <h1><?= htmlspecialchars($seo['h1']) ?></h1>
    <p>Get directions to passenger terminals and check your departure port before leaving.</p>
</section>

<section class="ports-grid" aria-label="Passenger port locations">
    <?php $portCount = 0; ?>
    <?php foreach ($ports as $doc): ?>
        <?php if (!$doc->exists()) continue; $port = $doc->data(); $portCount++; ?>
        <article class="port-card">
            <?php if (!empty($port['map_embed_url'])): ?>
                <iframe class="map-frame"
                        src="<?= htmlspecialchars($port['map_embed_url']) ?>"
                        title="Map showing <?= htmlspecialchars($port['name'] ?? 'port location') ?>"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen></iframe>
            <?php endif; ?>
            <div class="port-copy">
                <p class="eyebrow">Passenger terminal</p>
                <h2><?= htmlspecialchars($port['name'] ?? 'Port') ?></h2>
                <p><?= htmlspecialchars($port['address'] ?? 'Address not provided') ?></p>
                <?php if (isset($port['lat'], $port['lng'])): ?>
                    <p class="card-copy">Coordinates: <?= htmlspecialchars((string) $port['lat']) ?>, <?= htmlspecialchars((string) $port['lng']) ?></p>
                <?php endif; ?>
            </div>
        </article>
    <?php endforeach; ?>
    <?php if ($portCount === 0): ?>
        <p class="empty-state">Port information will appear here when it is published.</p>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/footer.php'; ?>
