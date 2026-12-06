<?php
require __DIR__ . '/seo.php';
$currentPage = 'schedule';
require __DIR__ . '/header.php';
require __DIR__ . '/firebase.php';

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
<section class="page-intro">
    <p class="eyebrow">Departures &amp; arrivals</p>
    <h1><?= htmlspecialchars($seo['h1']) ?></h1>
    <p>Find the latest boat times and trip status before you head to the port.</p>
</section>

<section class="panel">
    <form method="get" class="filter-form">
        <div class="form-field">
            <label for="destination">Filter by destination</label>
            <input class="field-control" id="destination" name="destination" type="search"
                   value="<?= htmlspecialchars($destinationFilter) ?>" placeholder="e.g. Tagbilaran">
        </div>
        <button type="submit">Search schedule</button>
        <?php if ($destinationFilter): ?><a class="button button-outline" href="schedule.php">Clear</a><?php endif; ?>
    </form>
</section>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Boat</th><th>Departure</th><th>Arrival</th><th>Destination</th><th>Trip status</th>
            </tr>
        </thead>
        <tbody>
        <?php $scheduleCount = 0; ?>
        <?php foreach ($schedules as $doc): ?>
            <?php if (!$doc->exists()) continue; $d = $doc->data(); $scheduleCount++; ?>
            <?php $status = $d['status'] ?? 'Unknown'; ?>
            <tr>
                <td><?= htmlspecialchars($d['boat_name'] ?? '—') ?></td>
                <td><?= htmlspecialchars($d['departure_time'] ?? '—') ?></td>
                <td><?= htmlspecialchars($d['arrival_time'] ?? '—') ?></td>
                <td><?= htmlspecialchars($d['destination'] ?? '—') ?></td>
                <td><span class="status-pill status-<?= strtolower(preg_replace('/[^a-z]+/i', '-', $status)) ?>"><?= htmlspecialchars($status) ?></span></td>
            </tr>
        <?php endforeach; ?>
        <?php if ($scheduleCount === 0): ?>
            <tr><td colspan="5">No boat schedules match this search.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/footer.php'; ?>