<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$levels = $pdo->query('SELECT LevelID, LevelName FROM Level ORDER BY LevelID')->fetchAll();
$errors = [];
$values = ['name' => '', 'description' => '', 'weeks' => '', 'level' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$values, $errors] = validateCourse($_POST, $levels);

    $maxSize = 2 * 1024 * 1024;
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;

        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO Course (CourseName, Description, DurationWeeks, LevelID, MainImage)
                 VALUES (:name, :description, :weeks, :level, :image)'
            );

            $stmt->execute([
                'name' => $values['name'],
                'description' => $values['description'],
                'weeks' => (int) $values['weeks'],
                'level' => (int) $values['level'],
                'image' => $imageFile,
            ]);

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }

            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$pageTitle = 'Add Course';
$buttonText = 'Add';
$currentImage = null;

require __DIR__ . '/header.php';
?>

<h1>Add Course</h1>
<a href="logout.php">Logout</a>

<?php require __DIR__ . '/course-form.php'; ?>

<?php require __DIR__ . '/footer.php'; ?>