<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM LearnoraCourse WHERE CourseID = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    http_response_code(404);
    exit('Record not found.');
}
$heading = 'Delete Course';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyToken();
    try {
        $stmt = $pdo->prepare('DELETE FROM LearnoraCourse WHERE CourseID = :id');
        $stmt->execute(['id' => $id]);
        removeImage($record['ImageFile']);
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $errors[] = 'This course could not be deleted. It may have related resources.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= escape($heading) ?> | Learnora</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
    <div class="header-inner">
        <a href="index.php" class="logo">Learn<span>ora.</span></a>
        <nav class="main-nav"><a href="index.php">Home</a><a href="add.php">Add Course</a><a href="logout.php">Logout</a></nav>
    </div>
</header>
<main class="page workshop-form">
    <h1><?= escape($heading) ?></h1>
    <?php if ($errors): ?>
        <ul class="errors">
            <?php foreach ($errors as $error): ?>
                <li><?= escape($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
    <p>Are you sure you want to delete <strong><?= escape($record['CourseName']) ?></strong>?</p>
    <form method="post">
        <input type="hidden" name="token" value="<?= escape($_SESSION['token']) ?>">
        <button class="btn" type="submit">Yes, delete</button>
        <a href="index.php">Cancel</a>
    </form>
</main>
</body>
</html>
