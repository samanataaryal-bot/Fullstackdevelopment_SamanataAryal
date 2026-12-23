<?php
require_once __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$error = '';
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyToken();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && strlen($password) <= 72 && strpos($password, "\0") === false
        && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['token'] = bin2hex(random_bytes(32));

        header('Location: index.php');
        exit;
    }

    $error = 'Incorrect username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Learnora</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
    <div class="header-inner">
        <a href="index.php" class="logo">Learn<span>ora.</span></a>
        <nav class="main-nav">
            <a href="index.php">Home</a>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        </nav>
    </div>
</header>
<main class="page workshop-form">
    <h1>Login</h1>
    <?php if ($error): ?>
        <p class="errors"><?= escape($error) ?></p>
    <?php endif; ?>
    <form method="post">
        <input type="hidden" name="token" value="<?= escape($_SESSION['token']) ?>">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" maxlength="50" value="<?= escape($username) ?>" autocomplete="username">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" autocomplete="current-password">
        <button class="btn" type="submit">Login</button>
    </form>
    <p><a href="register.php">Do not have an account? Register</a></p>
</main>
</body>
</html>
