
<?php
require_once 'functions.php';
require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "HTML & CSS",
        "description" => "Learn how to create beautiful websites.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3",
        "alt" => "Programming workspace",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "Python Programming",
        "description" => "Understand programming with Python.",
        "image" => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4",
        "alt" => "Python programming code",
        "category" => [
            "Level" => "Beginner",
            "Length" => "8 weeks"
        ]
    ],
    [
        "title" => "Database Management",
        "description" => "Learn about databases and SQL.",
        "image" => "https://images.unsplash.com/photo-1544383835-bda2bc66a55d",
        "alt" => "Database management",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "5 weeks"
        ]
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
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

        <section class="hero" id="home">
            <div>
                <h2>Learn Something New Every Day</h2>
                <p>Explore learning materials, useful resources and courses to improve your knowledge.</p>
                <a href="#resources" class="btn">Explore Resources</a>
            </div>

            <figure>
                <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f" alt="Books in a library">
                <figcaption>Your journey towards knowledge starts here.</figcaption>
            </figure>
        </section>

        <section id="resources">
            <h2>Learning Resources</h2>
            <p class="subtitle">Explore different study materials.</p>

            <div class="resource-container">

                <article class="card">
                    <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3" alt="Programming workspace">
                    <h3>Programming</h3>
                    <p>Learn HTML, CSS, Python and other programming languages.</p>
                    <a href="https://www.w3schools.com/">Learn More</a>
                </article>

                <article class="card">
                    <img src="https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8" alt="Student studying books">
                    <h3>Study Materials</h3>
                    <p>Find useful notes, books and study materials.</p>
                    <a href="https://www.khanacademy.org/">Learn More</a>
                </article>

                <article class="card">
                    <img src="https://images.unsplash.com/photo-1516321497487-e288fb19713f" alt="Online learning">
                    <h3>Online Learning</h3>
                    <p>Improve your skills with online courses and tutorials.</p>
                    <a href="https://www.coursera.org/">Learn More</a>
                </article>

            </div>
        </section>

        <section class="courses" id="courses">
            <h2>Popular Courses</h2>

            <div class="course-container">

                <?php foreach ($featuredCourses as $course): ?>

                    <article class="course">
                        <h3><?= $course["title"] ?></h3>
                        <p><?= $course["description"] ?></p>
                        <p class="level"><?= $course["category"]["Level"] ?> Level</p>
                        <p><?= formatDuration((int)$course["category"]["Length"]) ?></p>
                    </article>

                <?php endforeach; ?>

            </div>
        </section>

        <section>
            <h2>Beginner Courses</h2>

            <div class="course-container">

                <?php foreach ($beginnerCourses as $course): ?>

                    <article class="course">
                        <h3><?= $course["title"] ?></h3>
                        <p><?= $course["description"] ?></p>
                        <p class="level">Beginner Level</p>
                    </article>

                <?php endforeach; ?>

            </div>
        </section>

        <section>
            <h2>Course at a Glance</h2>

            <ul>
                <?php foreach ($courseSummaries as $summary): ?>
                    <li><?= $summary ?></li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section>
            <h2>Total Study Time</h2>
            <p>Total study time: <?= $totalWeeks ?> weeks</p>
        </section>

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
