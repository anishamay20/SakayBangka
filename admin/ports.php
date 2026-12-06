<?php
require __DIR__ . '/_auth.php';
$db = getFirestore();
$collection = $db->collection('ports');
$message = '';

// CREATE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'create') {
    $collection->add([
        'name'          => $_POST['name'],
        'address'       => $_POST['address'],
        'lat'           => (float) $_POST['lat'],
        'lng'           => (float) $_POST['lng'],
        'map_embed_url' => $_POST['map_embed_url'],
    ]);
    $message = 'Port created.';
}

// UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'update') {
    $collection->document($_POST['id'])->set([
        'name'          => $_POST['name'],
        'address'       => $_POST['address'],
        'lat'           => (float) $_POST['lat'],
        'lng'           => (float) $_POST['lng'],
        'map_embed_url' => $_POST['map_embed_url'],
    ], ['merge' => true]);
    $message = 'Port updated.';
}

// DELETE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'delete') {
    $collection->document($_POST['id'])->delete();
    $message = 'Port deleted.';
}

// Load record for editing
$editing = null;
if (isset($_GET['edit'])) {
    $snap = $collection->document($_GET['edit'])->snapshot();
    if ($snap->exists()) $editing = ['id' => $snap->id()] + $snap->data();
}

$ports = $collection->orderBy('name')->documents();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Ports | SakayBangka Admin</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<header class="admin-header">
    <a href="dashboard.php">← Dashboard</a>
    <h1>Ports</h1>
    <a class="admin-logout" href="logout.php">Log out</a>
</header>
<main class="page-content">
<?php if ($message): ?><p class="success"><?= htmlspecialchars($message) ?></p><?php endif; ?>

<form method="post" class="admin-form">
    <h2><?= $editing ? 'Edit Port' : 'New Port' ?></h2>
    <input type="hidden" name="action" value="<?= $editing ? 'update' : 'create' ?>">
    <?php if ($editing): ?><input type="hidden" name="id" value="<?= htmlspecialchars($editing['id']) ?>"><?php endif; ?>

    <input name="name" placeholder="Port name" required
           value="<?= $editing ? htmlspecialchars($editing['name']) : '' ?>">
    <input name="address" placeholder="Full address" required
           value="<?= $editing ? htmlspecialchars($editing['address']) : '' ?>">
    <input name="lat" type="number" step="any" placeholder="Latitude (e.g. 13.7565)" required
           value="<?= $editing ? htmlspecialchars($editing['lat']) : '' ?>">
    <input name="lng" type="number" step="any" placeholder="Longitude (e.g. 121.0583)" required
           value="<?= $editing ? htmlspecialchars($editing['lng']) : '' ?>">
    <textarea name="map_embed_url" placeholder="Google Maps embed URL (src value only)" required><?= $editing ? htmlspecialchars($editing['map_embed_url']) : '' ?></textarea>

    <button type="submit"><?= $editing ? 'Update' : 'Create' ?></button>
    <?php if ($editing): ?><a href="ports.php">Cancel</a><?php endif; ?>
</form>

<table class="admin-table">
    <thead>
        <tr><th>Name</th><th>Address</th><th>Coordinates</th><th>Actions</th></tr>
    </thead>
    <tbody>
    <?php foreach ($ports as $doc): if (!$doc->exists()) continue; $p = $doc->data(); ?>
        <tr>
            <td><?= htmlspecialchars($p['name']) ?></td>
            <td><?= htmlspecialchars($p['address']) ?></td>
            <td><?= htmlspecialchars($p['lat']) ?>, <?= htmlspecialchars($p['lng']) ?></td>
            <td>
                <a href="?edit=<?= htmlspecialchars($doc->id()) ?>">Edit</a>
                <form method="post" style="display:inline" onsubmit="return confirm('Delete this port?');">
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