<?php
require 'includes/seo.php';
$currentPage = 'home';
require 'includes/header.php';
require 'config/firebase.php';
?>
<section class="hero">
    <h1><?= htmlspecialchars($seo['h1']) ?></h1>
    <form action="schedule.php" method="get" class="search-form">
        <input type="text" name="destination" placeholder="Enter destination..." aria-label="Search destination">
        <button type="submit">Search Trips</button>
    </form>
</section>

<section class="announcements-preview">
    <h2>Latest Announcements</h2>
    <?php
    $db = getFirestore();
    $announcements = $db->collection('announcements')
        ->orderBy('created_at', 'DESC')
        ->limit(3)
        ->documents();
    foreach ($announcements as $doc) {
        if ($doc->exists()) {
            $d = $doc->data();
            echo '<article><h3>' . htmlspecialchars($d['title']) . '</h3>';
            echo '<p>' . htmlspecialchars($d['body']) . '</p></article>';
        }
    }
    ?>
</section>
<?php require 'includes/footer.php'; ?>