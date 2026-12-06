<?php
require 'includes/seo.php';
$currentPage = 'schedule';
require 'includes/header.php';
require 'config/firebase.php';

$db = getFirestore();
$destinationFilter = $_GET['destination'] ?? '';

if ($destinationFilter) {
    $query = $db->collection('schedules')
        ->where('destination', '=', $destinationFilter)
        ->orderBy('departure_time');
} else {
    $query = $db->collection('schedules')->orderBy('departure_time');
}

$schedules = $query->documents();
?>
<h1><?= htmlspecialchars($seo['h1']) ?></h1>
<table>
    <thead>
        <tr>
            <th>Boat Name</th><th>Departure</th><th>Arrival</th><th>Destination</th><th>Status</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($schedules as $doc): ?>
        <?php if (!$doc->exists()) continue; $d = $doc->data(); ?>
        <tr>
            <td><?= htmlspecialchars($d['boat_name']) ?></td>
            <td><?= htmlspecialchars($d['departure_time']) ?></td>
            <td><?= htmlspecialchars($d['arrival_time']) ?></td>
            <td><?= htmlspecialchars($d['destination']) ?></td>
            <td><?= htmlspecialchars($d['status']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php require 'includes/footer.php'; ?>