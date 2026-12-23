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

    if ($username === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } elseif (mb_strlen($username) > 50) {
        $error = 'Username must be 50 characters or fewer.';
    } elseif (strlen($password) > 72 || strpos($password, "\0") !== false) {
        $error = 'Password is too long or contains an invalid character.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $error = 'That username is already taken.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            try {
                $stmt = $pdo->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
                $stmt->execute([$username, $hash]);
                header('Location: login.php');
                exit;
            } catch (PDOException $e) {
                if ($e->getCode() === '23000') {
                    $error = 'That username is already taken.';
                } else {
                    error_log($e->getMessage());
                    $error = 'Registration failed. Please try again.';
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Learnora</title>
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
    <h1>Register</h1>
    <?php if ($error): ?>
        <p class="errors"><?= escape($error) ?></p>
    <?php endif; ?>
    <form method="post">
        <input type="hidden" name="token" value="<?= escape($_SESSION['token']) ?>">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" maxlength="50" value="<?= escape($username) ?>" autocomplete="username">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" autocomplete="new-password">
        <button class="btn" type="submit">Register</button>
    </form>
    <p><a href="login.php">Already have an account? Login</a></p>
</main>
</body>
</html>
