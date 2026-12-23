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
$title = $record['CourseName'];
$description = $record['Description'];
$level = $record['Level'];
$weeks = $record['LengthWeeks'];
$imageAlt = $record['ImageAlt'];
$heading = 'Edit Course';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyToken();
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $level = trim($_POST['level'] ?? '');
    $weeks = trim($_POST['weeks'] ?? '');
    $imageAlt = trim($_POST['imageAlt'] ?? '');
    $errors = validateCourse($title, $description, $level, $weeks, $imageAlt);
    $imageFile = null;
    if (!$errors) {
        $imageFile = uploadImage($errors);
    }
    if (!$errors) {
        try {
            $stmt = $pdo->prepare('UPDATE LearnoraCourse SET CourseName = :title, Description = :description, Level = :level, LengthWeeks = :weeks, ImageAlt = :alt, ImageFile = COALESCE(:image, ImageFile) WHERE CourseID = :id');
            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'level' => $level,
                'weeks' => $weeks,
                'alt' => $imageAlt,
                'image' => $imageFile,
                'id' => $id
            ]);
            if ($imageFile !== null) {
                removeImage($record['ImageFile']);
            }
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            removeImage($imageFile);
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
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
    <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="token" value="<?= escape($_SESSION['token']) ?>">
        <label for="title">Course name</label>
        <input id="title" name="title" maxlength="150" value="<?= escape($title) ?>" required>
        <label for="description">Description</label>
        <textarea id="description" name="description" maxlength="255"><?= escape($description) ?></textarea>
        <label for="level">Level</label>
        <select id="level" name="level" required>
            <?php foreach (['Beginner', 'Intermediate', 'Advanced'] as $option): ?>
                <option value="<?= escape($option) ?>" <?= $level === $option ? 'selected' : '' ?>><?= escape($option) ?></option>
            <?php endforeach; ?>
        </select>
        <label for="weeks">Duration (weeks)</label>
        <input type="number" id="weeks" name="weeks" min="1" max="520" value="<?= escape($weeks) ?>" required>
        <label for="imageAlt">Image description</label>
        <input id="imageAlt" name="imageAlt" maxlength="150" value="<?= escape($imageAlt) ?>">
        <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
        <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">
        <p>Leave blank to keep the current image.</p>
        <button class="btn" type="submit">Save changes</button>
        <a href="index.php">Cancel</a>
    </form>
</main>
</body>
</html>
