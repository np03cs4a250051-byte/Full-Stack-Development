<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, CourseName, Description, DurationWeeks, LevelID, MainImage
     FROM Course WHERE CourseID = :id'
);

$stmt->execute(['id' => $id]);
$record = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$record) {
    exit('Record not found.');
}

$levels = $pdo->query(
    'SELECT LevelID, LevelName FROM Level ORDER BY LevelID'
)->fetchAll();

$errors = [];

$values = [
    'name' => $record['CourseName'],
    'description' => $record['Description'],
    'weeks' => (string) $record['DurationWeeks'],
    'level' => (string) $record['LevelID'],
];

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
                'UPDATE Course
                 SET CourseName = :name,
                     Description = :description,
                     DurationWeeks = :weeks,
                     LevelID = :level,
                     MainImage = COALESCE(:image, MainImage)
                 WHERE CourseID = :id'
            );

            $stmt->execute([
                'name' => $values['name'],
                'description' => $values['description'],
                'weeks' => (int) $values['weeks'],
                'level' => (int) $values['level'],
                'image' => $imageFile,
                'id' => $id,
            ]);

            if ($imageFile !== null && !empty($record['MainImage'])) {

                $oldPath = __DIR__ . '/uploads/' . basename($record['MainImage']);

                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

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

$pageTitle = 'Edit Course';
$buttonText = 'Save changes';
$currentImage = $record['MainImage'];

require __DIR__ . '/header.php';
?>

<h1>Edit Course</h1>

<?php require __DIR__ . '/course-form.php'; ?>

<?php require __DIR__ . '/footer.php'; ?>