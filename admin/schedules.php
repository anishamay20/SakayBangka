<?php
require __DIR__ . '/_auth.php';
$db = getFirestore();
$collection = $db->collection('schedules');
$message = '';

// CREATE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'create') {
    $collection->add([
        'boat_name'      => $_POST['boat_name'],
        'departure_time' => $_POST['departure_time'],
        'arrival_time'   => $_POST['arrival_time'],
        'destination'    => $_POST['destination'],
        'status'         => $_POST['status'],
        'created_at'     => new \Google\Cloud\Core\Timestamp(new \DateTime()),
    ]);
    $message = 'Schedule created.';
}

// UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'update') {
    $collection->document($_POST['id'])->set([
        'boat_name'      => $_POST['boat_name'],
        'departure_time' => $_POST['departure_time'],
        'arrival_time'   => $_POST['arrival_time'],
        'destination'    => $_POST['destination'],
        'status'         => $_POST['status'],
    ], ['merge' => true]);
    $message = 'Schedule updated.';
}

// DELETE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'delete') {
    $collection->document($_POST['id'])->delete();
    $message = 'Schedule deleted.';
}

// Load record for editing
$editing = null;
if (isset($_GET['edit'])) {
    $snap = $collection->document($_GET['edit'])->snapshot();
    if ($snap->exists()) $editing = ['id' => $snap->id()] + $snap->data();
}

$schedules = $collection->orderBy('departure_time')->documents();
$statuses  = ['On Time', 'Delayed', 'Cancelled', 'Boarding'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Schedules | SakayBangka Admin</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<header class="admin-header">
    <a href="dashboard.php">← Dashboard</a>
    <h1>Boat Schedules</h1>
    <a class="admin-logout" href="logout.php">Log out</a>
</header>
<main class="page-content">
<?php if ($message): ?><p class="success"><?= htmlspecialchars($message) ?></p><?php endif; ?>

<form method="post" class="admin-form">
    <h2><?= $editing ? 'Edit Schedule' : 'New Schedule' ?></h2>
    <input type="hidden" name="action" value="<?= $editing ? 'update' : 'create' ?>">
    <?php if ($editing): ?><input type="hidden" name="id" value="<?= htmlspecialchars($editing['id']) ?>"><?php endif; ?>

    <input name="boat_name" placeholder="Boat Name" required
           value="<?= $editing ? htmlspecialchars($editing['boat_name']) : '' ?>">
    <input name="departure_time" type="time" required
           value="<?= $editing ? htmlspecialchars($editing['departure_time']) : '' ?>">
    <input name="arrival_time" type="time" required
           value="<?= $editing ? htmlspecialchars($editing['arrival_time']) : '' ?>">
    <input name="destination" placeholder="Destination" required
           value="<?= $editing ? htmlspecialchars($editing['destination']) : '' ?>">
    <select name="status">
        <?php foreach ($statuses as $s): ?>
            <option value="<?= $s ?>" <?= $editing && $editing['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
        <?php endforeach; ?>
    </select>

    <button type="submit"><?= $editing ? 'Update' : 'Create' ?></button>
    <?php if ($editing): ?><a href="schedules.php">Cancel</a><?php endif; ?>
</form>

<table class="admin-table">
    <thead>
        <tr><th>Boat</th><th>Depart</th><th>Arrive</th><th>Destination</th><th>Status</th><th>Actions</th></tr>
    </thead>
    <tbody>
    <?php foreach ($schedules as $doc): if (!$doc->exists()) continue; $s = $doc->data(); ?>
        <tr>
            <td><?= htmlspecialchars($s['boat_name']) ?></td>
            <td><?= htmlspecialchars($s['departure_time']) ?></td>
            <td><?= htmlspecialchars($s['arrival_time']) ?></td>
            <td><?= htmlspecialchars($s['destination']) ?></td>
            <td><?= htmlspecialchars($s['status']) ?></td>
            <td>
                <a href="?edit=<?= htmlspecialchars($doc->id()) ?>">Edit</a>
                <form method="post" style="display:inline" onsubmit="return confirm('Delete this schedule?');">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($doc->id()) ?>">
                    <button type="submit" class="danger">Delete</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</main>
</body>
</html>