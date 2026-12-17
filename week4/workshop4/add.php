
<?php
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$errors = [];
$courseName = '';
$description = '';
$duration = '';
$levelId = '';

$levels = $pdo->query("SELECT * FROM course_levels ORDER BY level_id")->fetchAll();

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

    $image = null;

    if (!$errors) {
        $image = uploadImage($_FILES['file'] ?? null, $errors);
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO courses
                (course_name, description, duration_weeks, level_id, image)
                VALUES (:name, :description, :duration, :level, :image)"
            );

            $stmt->execute([
                'name' => $courseName,
                'description' => $description,
                'duration' => (int)$duration,
                'level' => (int)$levelId,
                'image' => $image
            ]);

            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            deleteImage($image);
            $errors[] = "Could not add the course.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Course - StudyHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Add Course</h1>

<?php foreach ($errors as $error): ?>
    <p style="color:red;"><?= escape($error) ?></p>
<?php endforeach; ?>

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
        <option value="">Select Level</option>
        <?php foreach ($levels as $level): ?>
            <option value="<?= (int)$level['level_id'] ?>"
                <?= (string)$levelId === (string)$level['level_id'] ? 'selected' : '' ?>>
                <?= escape($level['level_name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Course Image (JPG, PNG or WEBP, maximum 2 MB)</label>
    <input type="file" name="file" accept=".jpg,.jpeg,.png,.webp">

    <button type="submit">Add Course</button>
</form>

<p><a href="index.php">Back to Courses</a></p>

</body>
</html>
