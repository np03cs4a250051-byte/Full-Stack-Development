<?php $pageTitle = $pageTitle ?? 'My Study Page'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <div class="menu">
    <a href="index.php#about">About</a>
    <a href="index.php#subjects">Subjects</a>
    <a href="index.php#courses">Courses</a>
    <a href="index.php#tips">Study Tips</a>
    <a href="index.php#contact">Contact</a>
    <a href="add.php">Add Course</a>
  </div>
