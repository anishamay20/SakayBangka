<?php
require __DIR__ . '/_auth.php';
$db = getFirestore();
$collection = $db->collection('routes');
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'create') {
    $collection->add([
        'origin'      => $_POST['origin'],
        'destination' => $_POST['destination'],
        'duration'    => $_POST['duration'],
        'description' => $_POST['description'],
    ]);
    $message = 'Route created.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'update') {
    $collection->document($_POST['id'])->set([
        'origin'      => $_POST['origin'],
        'destination' => $_POST['destination'],
        'duration'    => $_POST['duration'],
        'description' => $_POST['description'],
    ], ['merge' => true]);
    $message = 'Route updated.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'delete') {
    $collection->document($_POST['id'])->delete();
    $message = 'Route deleted.';
}

$editing = null;
if (isset($_GET['edit'])) {
    $snap = $collection->document($_GET['edit'])->snapshot();
    if ($snap->exists()) $editing = ['id' => $snap->id()] + $snap->data();
}

$routes = $collection->orderBy('origin')->documents();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><title>Manage Routes</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<header class="admin-header"><a href="dashboard.php">← Dashboard</a><h1>Routes</h1><a class="admin-logout" href="logout.php">Log out</a></header>
<main class="page-content">
<?php if ($message): ?><p class="success"><?= htmlspecialchars($message) ?></p><?php endif; ?>

<form method="post" class="admin-form">
    <h2><?= $editing ? 'Edit Route' : 'New Route' ?></h2>
    <input type="hidden" name="action" value="<?= $editing ? 'update' : 'create' ?>">
    <?php if ($editing): ?><input type="hidden" name="id" value="<?= htmlspecialchars($editing['id']) ?>"><?php endif; ?>
    <input name="origin" placeholder="Origin" required value="<?= $editing ? htmlspecialchars($editing['origin']) : '' ?>">
    <input name="destination" placeholder="Destination" required value="<?= $editing ? htmlspecialchars($editing['destination']) : '' ?>">
    <input name="duration" placeholder="Duration (e.g. 1h 30m)" required value="<?= $editing ? htmlspecialchars($editing['duration']) : '' ?>">
    <textarea name="description" placeholder="Description"><?= $editing ? htmlspecialchars($editing['description']) : '' ?></textarea>
    <button type="submit"><?= $editing ? 'Update' : 'Create' ?></button>
    <?php if ($editing): ?><a href="routes.php">Cancel</a><?php endif; ?>
</form>

<table class="admin-table">
    <thead><tr><th>Origin</th><th>Destination</th><th>Duration</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($routes as $doc): if (!$doc->exists()) continue; $r = $doc->data(); ?>
        <tr>
            <td><?= htmlspecialchars($r['origin']) ?></td>
            <td><?= htmlspecialchars($r['destination']) ?></td>
            <td><?= htmlspecialchars($r['duration']) ?></td>
            <td>
                <a href="?edit=<?= htmlspecialchars($doc->id()) ?>">Edit</a>
                <form method="post" style="display:inline" onsubmit="return confirm('Delete this route?');">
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