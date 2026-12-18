<?php
  require_once 'functions.php';

  $courses = [
    ["title" => "Math", "description" => "Numbers, fractions, algebra and everyday problem solving.", "category" => ["Level" => "Intermediate", "Length" => "8 weeks"]],
    ["title" => "Science", "description" => "Explore the basics of physics, chemistry and biology.", "category" => ["Level" => "Intermediate", "Length" => "6 weeks"]],
    ["title" => "English", "description" => "Build strong sentences with correct grammar and vocabulary.", "category" => ["Level" => "Beginner", "Length" => "5 weeks"]],
    ["title" => "Computer Basics", "description" => "Learn how computers work, files, the internet and safe use.", "category" => ["Level" => "Beginner", "Length" => "4 weeks"]]
  ];

  $subjects = ["Math", "Science", "English", "Computer Basics"];
  $tips = ["Study a little every day", "Take short breaks", "Write notes by hand", "Sleep well before exams"];

  $beginnerCourses = getCoursesByLevel($courses, "Beginner");
  $courseSummaries = getCourseSummaries($courses);
  $totalWeeks = getTotalWeeks($courses);

  function e($text) { return htmlspecialchars($text, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Study Page</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <h1>Welcome to My Study Website</h1>
  <img src="style.jpeg" alt="Student studying with headphones, a book and ideas" class="img">

  <div class="menu">
    <a href="#about">About</a>
    <a href="#subjects">Subjects</a>
    <a href="#courses">Courses</a>
    <a href="#tips">Study Tips</a>
    <a href="#contact">Contact</a>
  </div>

  <h2 id="about">About</h2>
  <p>This is my website about learning and studying. I made it to share what I learn every day.</p>

  <h3>Lesson video</h3>
  <video width="600" controls preload="metadata">
    <source src="video.mp4" type="video/mp4">
    Your browser does not support the video element.
  </video>

  <h3>Focus music</h3>
  <audio controls preload="none">
    <source src="Audio.mp3" type="audio/mpeg">
    Your browser does not support the audio element.
  </audio>

  <h2 id="subjects">Subjects I Study</h2>
  <ul>
    <?php foreach ($subjects as $subject): ?>
      <li><?= e($subject) ?></li>
    <?php endforeach; ?>
  </ul>

  <h2 id="courses">Popular Courses</h2>
  <div class="course-grid">
    <?php foreach ($courses as $course): ?>
      <article class="course">
        <p class="level"><?= e($course["category"]["Level"]) ?> &middot; <?= e($course["category"]["Length"]) ?></p>
        <h3><?= e($course["title"]) ?></h3>
        <p><?= e($course["description"]) ?></p>
      </article>
    <?php endforeach; ?>
  </div>

  <h3>Beginner Courses</h3>
  <div class="course-grid">
    <?php foreach ($beginnerCourses as $course): ?>
      <article class="course">
        <p class="level"><?= e($course["category"]["Level"]) ?> &middot; <?= e($course["category"]["Length"]) ?></p>
        <h3><?= e($course["title"]) ?></h3>
        <p><?= e($course["description"]) ?></p>
      </article>
    <?php endforeach; ?>
  </div>

  <h3>Course at a Glance</h3>
  <ul>
    <?php foreach ($courseSummaries as $summary): ?>
      <li><?= e($summary) ?></li>
    <?php endforeach; ?>
  </ul>
  <p class="total">Total study time: <?= e(formatDuration($totalWeeks)) ?></p>

  <h2 id="tips">Study Tips</h2>
  <ol>
    <?php foreach ($tips as $tip): ?>
      <li><?= e($tip) ?></li>
    <?php endforeach; ?>
  </ol>

  <h2 id="contact">Contact</h2>
  <p>Herald College Kathmandu</p>

</body>
</html>
