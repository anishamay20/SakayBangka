<?php
require __DIR__ . '/_auth.php';
$db = getFirestore();
$collection = $db->collection('announcements');
$message = '';

// CREATE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    $collection->add([
        'title'      => $_POST['title'],
        'body'       => $_POST['body'],
        'type'       => $_POST['type'],
        'created_at' => new \Google\Cloud\Core\Timestamp(new \DateTime()),
    ]);
    $message = 'Announcement created.';
}

// UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'update') {
    $collection->document($_POST['id'])->set([
        'title'      => $_POST['title'],
        'body'       => $_POST['body'],
        'type'       => $_POST['type'],
        'created_at' => new \Google\Cloud\Core\Timestamp(new \DateTime()),
    ], ['merge' => true]);
    $message = 'Announcement updated.';
}

// DELETE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'delete') {
    $collection->document($_POST['id'])->delete();
    $message = 'Announcement deleted.';
}

$editing = null;
if (isset($_GET['edit'])) {
    $snap = $collection->document($_GET['edit'])->snapshot();
    if ($snap->exists()) $editing = ['id' => $snap->id()] + $snap->data();
}

$announcements = $collection->orderBy('created_at', 'DESC')->documents();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Announcements</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<header class="admin-header">
    <a href="dashboard.php">← Dashboard</a>
    <h1>Announcements</h1>
    <a class="admin-logout" href="logout.php">Log out</a>
</header>
<main class="page-content">
<?php if ($message): ?><p class="success"><?= htmlspecialchars($message) ?></p><?php endif; ?>

<form method="post" class="admin-form">
    <h2><?= $editing ? 'Edit Announcement' : 'New Announcement' ?></h2>
    <input type="hidden" name="action" value="<?= $editing ? 'update' : 'create' ?>">
    <?php if ($editing): ?><input type="hidden" name="id" value="<?= htmlspecialchars($editing['id']) ?>"><?php endif; ?>
    <input name="title" placeholder="Title" required value="<?= $editing ? htmlspecialchars($editing['title']) : '' ?>">
    <textarea name="body" placeholder="Body" required><?= $editing ? htmlspecialchars($editing['body']) : '' ?></textarea>
    <select name="type">
        <?php foreach (['info','delay','cancellation','change'] as $t): ?>
            <option value="<?= $t ?>" <?= $editing && $editing['type'] === $t ? 'selected' : '' ?>><?= ucfirst($t) ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit"><?= $editing ? 'Update' : 'Create' ?></button>
    <?php if ($editing): ?><a href="announcements.php">Cancel</a><?php endif; ?>
</form>

<table class="admin-table">
    <thead><tr><th>Title</th><th>Type</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($announcements as $doc): if (!$doc->exists()) continue; $a = $doc->data(); ?>
        <tr>
            <td><?= htmlspecialchars($a['title']) ?></td>
            <td><?= htmlspecialchars($a['type']) ?></td>
            <td>
                <a href="?edit=<?= htmlspecialchars($doc->id()) ?>">Edit</a>
                <form method="post" style="display:inline" onsubmit="return confirm('Delete this announcement?');">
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