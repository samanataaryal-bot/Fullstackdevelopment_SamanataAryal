<?php
require_once "functions.php";

$courses = [
    [
        "title" => "Computational Mathematics",
        "description" => "Learn the maths behind computing, from matrices to numerical methods.",
        "image" => "https://images.unsplash.com/photo-1635070041078-e363dbe005cb?auto=format&fit=crop&w=800&q=80",
        "alt" => "Mathematics on a board",
        "category" => [
            "Level" => "Advanced",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "Server Management",
        "description" => "Learn to set up, secure and maintain servers.",
        "image" => "https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=800&q=80",
        "alt" => "Server room",
        "category" => [
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ]
    ],
    [
        "title" => "Virtualization",
        "description" => "Discover virtual machines, hypervisors and cloud basics.",
        "image" => "https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=800&q=80",
        "alt" => "Network visualisation",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ]
    ]
];

$beginnerCourses = getCoursesByLevel($courses, "Beginner");
$courseSummaries = getCourseSummaries($courses);
$totalWeeks = getTotalWeeks($courses);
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
            <a href="#media">Media</a>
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
            <h2>03</h2>
            <p>Learning Topics</p>
        </div>

        <div class="stat">
            <h2><?= count($courses) ?></h2>
            <p>Available Courses</p>
        </div>
    </section>

    <section class="section" id="courses">
        <div class="section-heading">
            <span class="tag">EXPLORE AND GROW</span>
            <h2>Discover Our Courses</h2>
            <p>Choose a subject and take the next step in your learning journey.</p>
        </div>

        <h3 class="subheading">Beginner Courses</h3>

        <div class="cards">
            <?php foreach ($beginnerCourses as $course): ?>
                <article class="course-card">
                    <img
                        src="<?= htmlspecialchars($course["image"]) ?>"
                        alt="<?= htmlspecialchars($course["alt"]) ?>"
                    >

                    <div class="card-content">
                        <span class="level">
                            <?= htmlspecialchars($course["category"]["Level"]) ?>
                        </span>

                        <h3><?= htmlspecialchars($course["title"]) ?></h3>

                        <p><?= htmlspecialchars($course["description"]) ?></p>

                        <div class="course-info">
                            <span>
                                <?= htmlspecialchars($course["category"]["Length"]) ?>
                            </span>

                            <a href="#resources">Explore Topic →</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="overview">
        <div class="overview-intro">
            <span class="tag">YOUR LEARNING PLAN</span>
            <h2>Course at a Glance</h2>
            <p>Get a quick look at the courses available on Learnora.</p>
        </div>

        <div class="overview-content">
            <ul>
                <?php foreach ($courseSummaries as $summary): ?>
                    <li><?= htmlspecialchars($summary) ?></li>
                <?php endforeach; ?>
            </ul>

            <div class="total-time">
                <span>Total Study Time</span>
                <strong><?= htmlspecialchars(formatDuration($totalWeeks)) ?></strong>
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
            <article class="resource-card">
                <h3>Maths for Computing</h3>
                <p>Learn the maths used in computing.</p>
                <a href="https://www.khanacademy.org/math"
                   target="_blank" rel="noopener">Open Resource →</a>
            </article>

            <article class="resource-card">
                <h3>Linux Server Guide</h3>
                <p>Discover how to run and manage Linux servers.</p>
                <a href="https://linuxjourney.com/"
                   target="_blank" rel="noopener">Open Resource →</a>
            </article>

            <article class="resource-card">
                <h3>Virtualization Manual</h3>
                <p>Explore how virtual machines work.</p>
                <a href="https://www.virtualbox.org/manual/"
                   target="_blank" rel="noopener">Open Resource →</a>
            </article>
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
