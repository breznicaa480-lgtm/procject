<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if (!empty($_SESSION['admin_id'])) {
    redirect('dashboard.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT id, username, password_hash FROM admins WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int)$admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        redirect('dashboard.php');
    }
    $error = 'Emri i përdoruesit ose fjalëkalimi është gabim.';
}
?>
<!doctype html>
<html lang="sq">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hyrja e administratorit</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="login-page">
    <form class="login-card" method="post">
        <a class="back-link" href="../index.php">← Kthehu te menuja</a>
        <div class="login-mark">R</div>
        <p class="eyebrow">ZONË PRIVATE</p>
        <h1>Mirë se u kthyet</h1>
        <p class="login-subtitle">Hyni në llogarinë e administratorit.</p>
        <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label for="username">Emri i përdoruesit</label>
        <input id="username" name="username" type="text" required autocomplete="username">
        <label for="password">Fjalëkalimi</label>
        <input id="password" name="password" type="password" required autocomplete="current-password">
        <button class="primary-button full-width" type="submit">Hyr në panel</button>
    </form>
</body>
</html>