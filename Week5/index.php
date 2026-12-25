<?php
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$search = trim($_GET['q'] ?? '');
$filterRaw = trim($_GET['filter'] ?? '');
$filter = ctype_digit($filterRaw) ? $filterRaw : '';
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 3;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'c.CourseName LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($filter !== '') {
    $where[] = 'c.LevelID = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM Course c INNER JOIN Level l ON c.LevelID = l.LevelID';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);

$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT c.CourseID, c.CourseName, c.Description, c.DurationWeeks,
               c.MainImage, l.LevelName'
     . $fromSql . $whereSql
     . ' ORDER BY c.CourseID DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();

$rows = $stmt->fetchAll();

$levels = $pdo->query(
    'SELECT LevelID, LevelName FROM Level ORDER BY LevelID'
)->fetchAll();

$subjects = $pdo->query(
    'SELECT CourseName FROM Course ORDER BY CourseID'
)->fetchAll(PDO::FETCH_COLUMN);

$totalWeeks = (int) $pdo->query(
    'SELECT COALESCE(SUM(DurationWeeks), 0) FROM Course'
)->fetchColumn();

$pageTitle = 'My Study Page';

require __DIR__ . '/header.php';
?>

<h1>Welcome to My Study Website</h1>

<img src="style.jpeg"
     alt="Student studying with headphones, a book and ideas"
     class="img">

<h2 id="about">About</h2>

<p>
    This is my website about learning and studying.
    I made it to share what I learn every day.
</p>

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
    <?php if (!$subjects): ?>
        <li>No subjects found.</li>
    <?php endif; ?>

    <?php foreach ($subjects as $subject): ?>
        <li><?= e($subject) ?></li>
    <?php endforeach; ?>
</ul>

<h2 id="courses">Popular Courses</h2>

<form method="get" action="index.php#courses" class="search-form">

    <input
        type="search"
        name="q"
        placeholder="Search courses"
        value="<?= e($search) ?>"
    >

    <select name="filter">
        <option value="">All levels</option>

        <?php foreach ($levels as $level): ?>
            <option
                value="<?= (int) $level['LevelID'] ?>"
                <?= $filter === (string) $level['LevelID'] ? 'selected' : '' ?>
            >
                <?= e($level['LevelName']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Search</button>

    <a href="index.php#courses">Reset</a>

</form>

<p class="total">
    Showing <?= count($rows) ?> of <?= $totalRecords ?> courses
</p>

<section class="course-grid">

    <?php if (!$rows): ?>
        <p>No records found.</p>
    <?php endif; ?>

    <?php foreach ($rows as $row): ?>

        <article class="course">

            <?php if (!empty($row['MainImage'])): ?>

                <img
                    src="uploads/<?= rawurlencode(basename($row['MainImage'])) ?>"
                    alt="<?= e($row['CourseName']) ?>"
                    class="course-image"
                >

            <?php endif; ?>

            <p class="level">
                <?= e($row['LevelName']) ?>
                &middot;
                <?= e(formatDuration($row['DurationWeeks'])) ?>
            </p>

            <h3><?= e($row['CourseName']) ?></h3>

            <p>
                <?= e($row['Description'] ?? '') ?>
            </p>

            <p class="actions">

                <a href="edit.php?id=<?= (int) $row['CourseID'] ?>">
                    Edit
                </a>

                <a href="delete.php?id=<?= (int) $row['CourseID'] ?>">
                    Delete
                </a>

            </p>

        </article>

    <?php endforeach; ?>

</section>

<div class="pagination">

    <?php
    for ($i = 1; $i <= $totalPages; $i++) {

        $linkParams = ['page' => $i];

        if ($search !== '') {
            $linkParams['q'] = $search;
        }

        if ($filter !== '') {
            $linkParams['filter'] = $filter;
        }

        $url = 'index.php?' . http_build_query($linkParams) . '#courses';

        $class = $i === $page ? ' class="current"' : '';

        echo '<a href="' . htmlspecialchars($url) . '"' . $class . '>' . $i . '</a> ';
    }
    ?>

</div>

<p class="total">
    Total study time (all courses):
    <?= e(formatDuration($totalWeeks)) ?>
</p>

<h2 id="tips">Study Tips</h2>

<ol>
    <li>Study a little every day</li>
    <li>Take short breaks</li>
    <li>Write notes by hand</li>
    <li>Sleep well before exams</li>
</ol>

<h2 id="contact">Contact</h2>

<p>Herald College Kathmandu</p>

<?php require __DIR__ . '/footer.php'; ?>