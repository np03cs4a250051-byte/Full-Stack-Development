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
    'SELECT CourseID, CourseName, MainImage
     FROM Course WHERE CourseID = :id'
);

$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    exit('Record not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare(
            'DELETE FROM Course WHERE CourseID = :id'
        );

        $del->execute(['id' => $id]);

        if (!empty($record['MainImage'])) {
            $path = __DIR__ . '/uploads/' . basename($record['MainImage']);

            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());

        if ($e->getCode() === '23000') {
            $error = 'This course still has resources linked to it, so it cannot be deleted.';
        } else {
            $error = 'This record could not be deleted.';
        }
    }
}

$pageTitle = 'Delete Course';

require __DIR__ . '/header.php';
?>

<h1>Delete Course</h1>

<?php if ($error): ?>
    <p class="error"><?= e($error) ?></p>
<?php endif; ?>

<p>
    Are you sure you want to delete
    <strong><?= e($record['CourseName']) ?></strong>?
</p>

<form method="post">
    <button type="submit">Yes, delete</button>
    <a href="index.php">Cancel</a>
</form>

<?php require __DIR__ . '/footer.php'; ?>