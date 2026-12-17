
<?php
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die("Invalid course ID.");
}

$stmt = $pdo->prepare("SELECT * FROM courses WHERE course_id = ?");
$stmt->execute([$id]);
$course = $stmt->fetch();

if (!$course) {
    die("Course not found.");
}

$levels = $pdo->query("SELECT * FROM course_levels ORDER BY level_id")->fetchAll();

$errors = [];
$courseName = $course['course_name'];
$description = $course['description'];
$duration = $course['duration_weeks'];
$levelId = $course['level_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $courseName = trim($_POST['course_name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $duration = trim($_POST['duration_weeks'] ?? '');
    $levelId = trim($_POST['level_id'] ?? '');

    if ($courseName === '' || strlen($courseName) > 255) {
        $errors[] = "Course name is required and must be under 255 characters.";
    }

    if ($description === '') {
        $errors[] = "Description is required.";
    }

    if (!ctype_digit($duration) || (int)$duration < 1) {
        $errors[] = "Duration must be a positive whole number.";
    }

    $levelStmt = $pdo->prepare("SELECT COUNT(*) FROM course_levels WHERE level_id = ?");
    $levelStmt->execute([$levelId]);

    if (!ctype_digit($levelId) || $levelStmt->fetchColumn() == 0) {
        $errors[] = "Please select a valid course level.";
    }

    $newImage = null;

    if (!$errors) {
        $newImage = uploadImage($_FILES['file'] ?? null, $errors);
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                "UPDATE courses
                 SET course_name = :name,
                     description = :description,
                     duration_weeks = :duration,
                     level_id = :level,
                     image = COALESCE(:image, image)
                 WHERE course_id = :id"
            );

            $stmt->execute([
                'name' => $courseName,
                'description' => $description,
                'duration' => (int)$duration,
                'level' => (int)$levelId,
                'image' => $newImage,
                'id' => $id
            ]);

            if ($newImage !== null) {
                deleteImage($course['image']);
            }

            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            deleteImage($newImage);
            $errors[] = "Could not update the course.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Course - StudyHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Edit Course</h1>

<?php foreach ($errors as $error): ?>
    <p style="color:red;"><?= escape($error) ?></p>
<?php endforeach; ?>

<?php if (!empty($course['image'])): ?>
    <p>Current image:</p>
    <img src="uploads/<?= escape($course['image']) ?>"
         alt="Current course image" width="180">
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
    <label>Course Name</label>
    <input type="text" name="course_name" maxlength="255"
           value="<?= escape($courseName) ?>" required>

    <label>Description</label>
    <textarea name="description" required><?= escape($description) ?></textarea>

    <label>Duration (weeks)</label>
    <input type="number" name="duration_weeks" min="1"
           value="<?= escape($duration) ?>" required>

    <label>Course Level</label>
    <select name="level_id" required>
        <?php foreach ($levels as $level): ?>
            <option value="<?= (int)$level['level_id'] ?>"
                <?= (string)$levelId === (string)$level['level_id'] ? 'selected' : '' ?>>
                <?= escape($level['level_name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Choose a new image (optional, JPG/PNG/WEBP, maximum 2 MB)</label>
    <input type="file" name="file" accept=".jpg,.jpeg,.png,.webp">

    <button type="submit">Update Course</button>
</form>

<p><a href="index.php">Back to Courses</a></p>

</body>
</html>
