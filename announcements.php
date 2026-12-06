<?php
require __DIR__ . '/seo.php';
$currentPage = 'announcements';
require __DIR__ . '/header.php';
require __DIR__ . '/firebase.php';

$announcements = getFirestore()->collection('announcements')
    ->orderBy('created_at', 'DESC')
    ->documents();
?>
<section class="page-intro">
    <p class="eyebrow">Before you sail</p>
    <h1><?= htmlspecialchars($seo['h1']) ?></h1>
    <p>Check for important travel notices, delays, cancellations, and schedule changes.</p>
</section>

<section class="announcement-list" aria-label="Travel announcements">
    <?php $announcementCount = 0; ?>
    <?php foreach ($announcements as $doc): ?>
        <?php if (!$doc->exists()) continue; $announcement = $doc->data(); $announcementCount++; ?>
        <article class="announcement-card">
            <div class="announcement-topline">
                <span class="announcement-type"><?= htmlspecialchars($announcement['type'] ?? 'update') ?></span>
            </div>
            <h2><?= htmlspecialchars($announcement['title'] ?? 'Travel update') ?></h2>
            <p><?= nl2br(htmlspecialchars($announcement['body'] ?? '')) ?></p>
        </article>
    <?php endforeach; ?>
    <?php if ($announcementCount === 0): ?>
        <p class="empty-state">There are no current announcements. Check again before your trip.</p>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/footer.php'; ?>
