<?php
require_once __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;
$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'CourseName LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if (in_array($filter, ['Beginner', 'Intermediate', 'Advanced'], true)) {
    $where[] = 'Level = :filter';
    $params['filter'] = $filter;
} else {
    $filter = '';
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$count = $pdo->prepare('SELECT COUNT(*) FROM LearnoraCourse' . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT CourseID, CourseName, Description, Level, LengthWeeks, ImageURL, ImageAlt, ImageFile FROM LearnoraCourse'
     . $whereSql . ' ORDER BY CourseID DESC LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$courses = $stmt->fetchAll();
$stmt = $pdo->prepare('SELECT COUNT(*) AS TotalCourses, COALESCE(SUM(LengthWeeks), 0) AS TotalWeeks FROM LearnoraCourse');
$stmt->execute();
$stats = $stmt->fetch();

$stmt = $pdo->prepare('SELECT CourseName, LengthWeeks FROM LearnoraCourse ORDER BY CourseID DESC');
$stmt->execute();
$summaries = $stmt->fetchAll();

$stmt = $pdo->prepare('SELECT Title, Description, ResourceURL FROM LearnoraResource ORDER BY ResourceID');
$stmt->execute();
$resources = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Samanata Aryal">
    <title>Learnora | Learn Something New</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header">
    <div class="header-inner">
        <a href="#home" class="logo">Learn<span>ora.</span></a>

        <nav class="main-nav">
            <a href="#home">Home</a>
            <a href="#courses">Courses</a>
            <a href="#resources">Resources</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="add.php">Add Course</a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
            <a href="#about">About</a>
        </nav>

        <a href="#courses" class="header-btn">Start Learning</a>
    </div>
</header>

<main class="page">

    <section class="hero" id="home">
        <div class="hero-content">
            <span class="tag">YOUR JOURNEY STARTS HERE</span>

            <h1>Learn Today.<br><span>Lead Tomorrow.</span></h1>

            <p>
                Explore exciting courses, discover helpful resources
                and build skills that prepare you for the future.
            </p>

            <a href="#courses" class="btn">Explore Courses →</a>
        </div>

        <figure class="hero-image">
            <img
                src="https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&fit=crop&w=1000&q=80"
                alt="Books in a library"
            >
        </figure>
    </section>

    <section class="stats">
        <div class="stat">
            <h2>24/7</h2>
            <p>Learn Anytime</p>
        </div>

        <div class="stat">
            <h2><?= count($resources) ?></h2>
            <p>Learning Topics</p>
        </div>

        <div class="stat">
            <h2><?= (int) $stats['TotalCourses'] ?></h2>
            <p>Available Courses</p>
        </div>
    </section>

    <section class="section" id="courses">
        <div class="section-heading">
            <span class="tag">EXPLORE AND GROW</span>
            <h2>Discover Our Courses</h2>
            <p>Choose a subject and take the next step in your learning journey.</p>
        </div>

        <h3 class="subheading">All Courses</h3>
        <form class="search-form" method="get" action="index.php">
            <input type="search" name="q" placeholder="Search courses" value="<?= escape($search) ?>">
            <select name="filter" aria-label="Filter by level">
                <option value="">All levels</option>
                <?php foreach (['Beginner', 'Intermediate', 'Advanced'] as $level): ?>
                    <option value="<?= escape($level) ?>" <?= $filter === $level ? 'selected' : '' ?>><?= escape($level) ?></option>
                <?php endforeach; ?>
            </select>
            <button class="btn" type="submit">Search</button>
            <a href="index.php">Reset</a>
        </form>
        <div class="cards">
            <?php if (!$courses): ?>
                <p>No records found.</p>
            <?php endif; ?>
            <?php foreach ($courses as $course): ?>
                <article class="course-card">
                    <?php $image = safeUrl($course['ImageURL']); ?>
                    <?php if (!empty($course['ImageFile'])) {
                        $image = 'uploads/' . rawurlencode($course['ImageFile']);
                    } ?>
                    <?php if ($image): ?>
                        <img src="<?= escape($image) ?>" alt="<?= escape($course['ImageAlt']) ?>">
                    <?php else: ?>
                        <div class="image-placeholder">No image</div>
                    <?php endif; ?>
                    <div class="card-content">
                        <span class="level"><?= escape($course['Level']) ?></span>
                        <h3><?= escape($course['CourseName']) ?></h3>
                        <p><?= escape($course['Description']) ?></p>
                        <div class="course-info">
                            <span><?= escape(formatDuration($course['LengthWeeks'])) ?></span>
                            <a href="#resources">Explore Topic →</a>
                        </div>
                        <?php if (isset($_SESSION['user_id'])): ?>
                        <div class="card-actions">
                            <a href="edit.php?id=<?= (int) $course['CourseID'] ?>">Edit</a>
                            <a href="delete.php?id=<?= (int) $course['CourseID'] ?>">Delete</a>
                        </div>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <nav class="pagination" aria-label="Course pages">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <?php $url = 'index.php?' . http_build_query(['page' => $i, 'q' => $search, 'filter' => $filter]); ?>
                <a href="<?= escape($url) ?>" <?= $i === $page ? 'aria-current="page"' : '' ?>><?= $i ?></a>
            <?php endfor; ?>
        </nav>
    </section>

    <section class="overview">
        <div class="overview-intro">
            <span class="tag">YOUR LEARNING PLAN</span>
            <h2>Course at a Glance</h2>
            <p>Get a quick look at the courses available on Learnora.</p>
        </div>

        <div class="overview-content">
            <ul>
                <?php foreach ($summaries as $summary): ?>
                    <li><?= escape($summary['CourseName'] . ' (' . formatDuration($summary['LengthWeeks']) . ')') ?></li>
                <?php endforeach; ?>
            </ul>

            <div class="total-time">
                <span>Total Study Time</span>
                <strong><?= escape(formatDuration($stats['TotalWeeks'])) ?></strong>
            </div>
        </div>
    </section>

    <section class="section" id="resources">
        <div class="section-heading">
            <span class="tag">KEEP EXPLORING</span>
            <h2>Learning Resources</h2>
            <p>Useful websites to help you learn beyond the classroom.</p>
        </div>

        <div class="resources">
            <?php if (!$resources): ?>
                <p>No resources found.</p>
            <?php endif; ?>
            <?php foreach ($resources as $resource): ?>
                <article class="resource-card">
                    <h3><?= escape($resource['Title']) ?></h3>
                    <p><?= escape($resource['Description']) ?></p>
                    <?php if (safeUrl($resource['ResourceURL'])): ?>
                        <a href="<?= escape(safeUrl($resource['ResourceURL'])) ?>" target="_blank" rel="noopener">Open Resource →</a>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="about" id="about">
        <span class="tag">ABOUT LEARNORA</span>
        <h2>A Better Way to Learn</h2>

        <p>
            Learnora is a student learning platform designed to bring
            courses, study materials and educational resources together
            in one place.
        </p>

        <p>Stay curious. Keep learning. Keep growing.</p>

        <a href="#courses" class="btn">Start Exploring →</a>
    </section>

    <aside class="useful-links">
        <h3>Useful Websites</h3>

        <a href="https://www.khanacademy.org/" target="_blank" rel="noopener">
            Khan Academy
        </a>

        <a href="https://www.w3schools.com/" target="_blank" rel="noopener">
            W3Schools
        </a>

        <a href="https://www.coursera.org/" target="_blank" rel="noopener">
            Coursera
        </a>
    </aside>

</main>

<footer class="site-footer">
    <a href="#home" class="logo">Learn<span>ora.</span></a>
    <p>© 2026 Learnora. Keep learning and growing.</p>
    <p>Designed & Developed by Samanata Aryal</p>
</footer>

</body>
</html>
