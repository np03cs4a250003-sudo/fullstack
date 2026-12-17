
<?php
require_once 'connect.php';
require_once 'functions.php';

// Get search and filter values
$search = trim($_GET['q'] ?? '');
$levelFilter = filter_input(INPUT_GET, 'level', FILTER_VALIDATE_INT);
$page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);

if (!$levelFilter || $levelFilter < 1) {
    $levelFilter = null;
}

if (!$page || $page < 1) {
    $page = 1;
}

// Pagination settings
$limit = 10;
$offset = ($page - 1) * $limit;

// Get all course levels for the filter dropdown
$levelStmt = $pdo->query(
    "SELECT level_id, level_name FROM course_levels ORDER BY level_id"
);
$levels = $levelStmt->fetchAll();

// Build search and filter conditions
$where = [];
$params = [];

if ($search !== '') {
    $where[] = "(c.course_name LIKE :search OR c.description LIKE :search)";
    $params['search'] = "%$search%";
}

if ($levelFilter !== null) {
    $where[] = "c.level_id = :level";
    $params['level'] = $levelFilter;
}

$whereSQL = '';

if (!empty($where)) {
    $whereSQL = " WHERE " . implode(" AND ", $where);
}

// Count matching courses for pagination
$countStmt = $pdo->prepare(
    "SELECT COUNT(*) FROM courses c" . $whereSQL
);
$countStmt->execute($params);

$totalCourses = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($totalCourses / $limit));

if ($page > $totalPages) {
    $page = $totalPages;
    $offset = ($page - 1) * $limit;
}

// Get matching courses for the current page
$sql = "
    SELECT c.*, cl.level_name
    FROM courses c
    JOIN course_levels cl ON c.level_id = cl.level_id
    $whereSQL
    ORDER BY c.course_id ASC
    LIMIT :limit OFFSET :offset
";

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();
$displayCourses = $stmt->fetchAll();

// Get all courses for summaries and beginner courses
$allStmt = $pdo->query("
    SELECT c.*, cl.level_name
    FROM courses c
    JOIN course_levels cl ON c.level_id = cl.level_id
    ORDER BY c.course_id ASC
");

$allCourses = $allStmt->fetchAll();

$beginnerCourses = getCoursesByLevel($allCourses, "Beginner");
$courseSummaries = getCourseSummaries($allCourses);
$totalWeeks = getTotalWeeks($allCourses);

// Original course images used when a course has no uploaded image
$defaultImages = [
    1 => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3",
    2 => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4",
    3 => "https://images.unsplash.com/photo-1544383835-bda2bc66a55d"
];

function getCourseImage($course, $defaultImages) {
    if (!empty($course['image'])) {
        return 'uploads/' . rawurlencode($course['image']);
    }

    return $defaultImages[$course['course_id']]
        ?? "https://images.unsplash.com/photo-1516321318423-f06f85e504b3";
}

// Keep search and filter values in pagination links
function pageUrl($page, $search, $levelFilter) {
    $params = ['page' => $page];

    if ($search !== '') {
        $params['q'] = $search;
    }

    if ($levelFilter !== null) {
        $params['level'] = $levelFilter;
    }

    return '?' . http_build_query($params) . '#courses';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyHub - Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1 class="logo">Study<span>Hub</span></h1>

    <nav>
        <a href="#home">Home</a>
        <a href="#resources">Resources</a>
        <a href="#courses">Courses</a>
        <a href="#media">Media</a>
    </nav>
</header>

<main>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div>
            <h2>Learn Something New Every Day</h2>
            <p>Explore learning materials, useful resources and courses to improve your knowledge.</p>
            <a href="#resources" class="btn">Explore Resources</a>
        </div>

        <figure>
            <img
                src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f"
                alt="Books in a library"
            >
            <figcaption>Your journey towards knowledge starts here.</figcaption>
        </figure>
    </section>

    <!-- Learning Resources -->
    <section id="resources">
        <h2>Learning Resources</h2>
        <p class="subtitle">Explore different study materials.</p>

        <div class="resource-container">

            <article class="card">
                <img
                    src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3"
                    alt="Programming workspace"
                >
                <h3>Programming</h3>
                <p>Learn HTML, CSS, Python and other programming languages.</p>
                <a href="https://www.w3schools.com/">Learn More</a>
            </article>

            <article class="card">
                <img
                    src="https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8"
                    alt="Student studying books"
                >
                <h3>Study Materials</h3>
                <p>Find useful notes, books and study materials.</p>
                <a href="https://www.khanacademy.org/">Learn More</a>
            </article>

            <article class="card">
                <img
                    src="https://images.unsplash.com/photo-1516321497487-e288fb19713f"
                    alt="Online learning"
                >
                <h3>Online Learning</h3>
                <p>Improve your skills with online courses and tutorials.</p>
                <a href="https://www.coursera.org/">Learn More</a>
            </article>

        </div>
    </section>

    <!-- Popular Courses -->
    <section class="courses" id="courses">
        <h2>Popular Courses</h2>

        <!-- Search and Filter -->
        <form method="GET" action="index.php" class="filter-form">

            <input
                type="text"
                name="q"
                placeholder="Search courses..."
                value="<?= escape($search) ?>"
            >

            <select name="level">
                <option value="">All Levels</option>

                <?php foreach ($levels as $level): ?>
                    <option
                        value="<?= escape($level['level_id']) ?>"
                        <?= $levelFilter == $level['level_id'] ? 'selected' : '' ?>
                    >
                        <?= escape($level['level_name']) ?>
                    </option>
                <?php endforeach; ?>

            </select>

            <button type="submit">Search</button>
            <a href="index.php">Clear</a>

        </form>

        <p class="subtitle">
            Showing <?= count($displayCourses) ?> of <?= $totalCourses ?> matching courses.
        </p>

        <div class="course-container">

            <?php if (empty($displayCourses)): ?>

                <p class="empty-message">No courses found.</p>

            <?php else: ?>

                <?php foreach ($displayCourses as $course): ?>

                    <article class="course">

                        <img
                            class="course-image"
                            src="<?= escape(getCourseImage($course, $defaultImages)) ?>"
                            alt="<?= escape($course['course_name']) ?>"
                        >

                        <h3><?= escape($course['course_name']) ?></h3>

                        <p><?= escape($course['description']) ?></p>

                        <p class="level">
                            <?= escape($course['level_name']) ?> Level
                        </p>

                        <p>
                            <?= escape(formatDuration((int)$course['duration_weeks'])) ?>
                        </p>

                        <div class="course-actions">

                            <a href="edit.php?id=<?= (int)$course['course_id'] ?>">
                                Edit
                            </a>

                            <form
                                method="POST"
                                action="delete.php"
                                onsubmit="return confirm('Are you sure you want to delete this course?');"
                            >
                                <input
                                    type="hidden"
                                    name="course_id"
                                    value="<?= (int)$course['course_id'] ?>"
                                >

                                <button type="submit">Delete</button>
                            </form>

                        </div>

                    </article>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

        <p>
            <a href="add.php" class="btn">Add New Course</a>
        </p>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>

            <div class="pagination">

                <?php if ($page > 1): ?>
                    <a href="<?= escape(pageUrl($page - 1, $search, $levelFilter)) ?>">
                        Previous
                    </a>
                <?php endif; ?>

                <span>
                    Page <?= $page ?> of <?= $totalPages ?>
                </span>

                <?php if ($page < $totalPages): ?>
                    <a href="<?= escape(pageUrl($page + 1, $search, $levelFilter)) ?>">
                        Next
                    </a>
                <?php endif; ?>

            </div>

        <?php endif; ?>

    </section>

    <!-- Beginner Courses -->
    <section>
        <h2>Beginner Courses</h2>

        <div class="course-container">

            <?php if (empty($beginnerCourses)): ?>

                <p>No beginner courses available.</p>

            <?php else: ?>

                <?php foreach ($beginnerCourses as $course): ?>

                    <article class="course">

                        <h3><?= escape($course['course_name']) ?></h3>

                        <p><?= escape($course['description']) ?></p>

                        <p class="level">Beginner Level</p>

                    </article>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>
    </section>

    <!-- Course Summaries -->
    <section>
        <h2>Course at a Glance</h2>

        <ul>
            <?php foreach ($courseSummaries as $summary): ?>
                <li><?= escape($summary) ?></li>
            <?php endforeach; ?>
        </ul>
    </section>

    <!-- Total Study Time -->
    <section>
        <h2>Total Study Time</h2>
        <p>Total study time: <?= $totalWeeks ?> weeks</p>
    </section>

    <!-- Video, Audio and Announcements -->
    <div class="content-layout">

        <div class="main-content">

            <section id="media">
                <h2>Video Learning</h2>
                <p>Watch educational videos to improve your knowledge.</p>

                <video controls width="100%">
                    <source src="study-tips-video.mp4" type="video/mp4">
                    Your browser does not support video.
                </video>
            </section>

            <section class="audio-section">
                <h2>Audio Learning</h2>
                <p>Listen to educational audio while studying.</p>

                <audio controls>
                    <source src="study-tips-audio.mp3" type="audio/mpeg">
                    Your browser does not support audio.
                </audio>
            </section>

        </div>

        <aside>
            <h2>Announcements</h2>

            <article class="announcement">
                <h3>New Courses</h3>
                <p>New programming courses are now available.</p>
            </article>

            <article class="announcement">
                <h3>Study Reminder</h3>
                <p>Remember to revise your lessons regularly.</p>
            </article>

            <article class="announcement">
                <h3>Upcoming Events</h3>
                <p>Check out upcoming educational workshops.</p>
            </article>

            <h2>Study Tips</h2>

            <ul>
                <li>Make a daily study schedule.</li>
                <li>Take regular breaks.</li>
                <li>Practice what you learn.</li>
                <li>Stay consistent.</li>
            </ul>
        </aside>

    </div>

</main>

<footer>
    <h2>StudyHub.</h2>
    <p>Your learning journey starts here.</p>
    <p>© 2026 StudyHub. All Rights Reserved.</p>
</footer>

</body>
</html>
