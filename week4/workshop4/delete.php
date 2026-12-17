
<?php
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$id = filter_input(INPUT_POST, 'course_id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die("Invalid course ID.");
}

try {
    // Get the course image
    $stmt = $pdo->prepare("SELECT image FROM courses WHERE course_id = ?");
    $stmt->execute([$id]);
    $course = $stmt->fetch();

    if (!$course) {
        die("Course not found.");
    }

    // Start transaction
    $pdo->beginTransaction();

    // Delete resources connected to this course
    $stmt = $pdo->prepare("DELETE FROM resources WHERE course_id = ?");
    $stmt->execute([$id]);

    // Delete the course
    $stmt = $pdo->prepare("DELETE FROM courses WHERE course_id = ?");
    $stmt->execute([$id]);

    // Commit changes
    $pdo->commit();

    // Delete uploaded image
    deleteImage($course['image']);

} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    die("Could not delete course: " . escape($e->getMessage()));
}

header("Location: index.php");
exit;
