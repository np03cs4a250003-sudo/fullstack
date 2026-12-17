
<?php

function formatDuration($weeks) {
    return $weeks == 1 ? "1 week" : $weeks . " weeks";
}

function getCoursesByLevel($courses, $level) {
    $result = [];

    foreach ($courses as $course) {
        if ($course['level_name'] === $level) {
            $result[] = $course;
        }
    }

    return $result;
}

function getCourseSummaries($courses) {
    $result = [];

    foreach ($courses as $course) {
        $result[] = $course['course_name'] . " (" .
                    formatDuration($course['duration_weeks']) . ")";
    }

    return $result;
}

function getTotalWeeks($courses) {
    $total = 0;

    foreach ($courses as $course) {
        $total += (int)$course['duration_weeks'];
    }

    return $total;
}

function uploadImage($file, &$errors) {
    if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = "Image upload failed.";
        return false;
    }

    if ($file['size'] > 2 * 1024 * 1024) {
        $errors[] = "Image must be 2 MB or smaller.";
        return false;
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    if (!isset($allowedTypes[$mime])) {
        $errors[] = "Only JPG, PNG and WEBP images are allowed.";
        return false;
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mime];
    $uploadDirectory = __DIR__ . '/uploads/';

    if (!is_dir($uploadDirectory)) {
        mkdir($uploadDirectory, 0755, true);
    }

    if (!move_uploaded_file($file['tmp_name'], $uploadDirectory . $filename)) {
        $errors[] = "Could not save the uploaded image.";
        return false;
    }

    return $filename;
}

function deleteImage($filename) {
    if (!$filename) {
        return;
    }

    $path = __DIR__ . '/uploads/' . basename($filename);

    if (is_file($path)) {
        unlink($path);
    }
}

function escape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
