<?php
session_start();
if (isset($_SESSION['admin'])) { header('Location: dashboard.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // For a school project: hardcoded credentials.
    // In production, store a hashed password in Firestore or env vars.
    $user = $_POST['username'] ?? '';
    $pass = $_POST['password'] ?? '';
    if ($user === 'admin' && $pass === 'sakaybangka2024') {
        $_SESSION['admin'] = true;
        header('Location: dashboard.php');
        exit;
    }
    $error = 'Invalid credentials.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login | SakayBangka</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<main class="login-box">
    <a class="brand" href="../index.php">
        <span class="brand-mark" aria-hidden="true">S</span>
        <span>Sakay<span class="brand-accent">Bangka</span></span>
    </a>
    <h1>Admin Login</h1>
    <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <form method="post">
        <input name="username" placeholder="Username" required>
        <input name="password" type="password" placeholder="Password" required>
        <button type="submit">Log In</button>
    </form>
</main>
</body>
</html>