<?php
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

if (!in_array($filter, ['', 'Level 4', 'Level 5'], true)) {
    $filter = '';
}

$where = [];
$params = [];

if ($search !== '') {
    $where[] = '(c.CourseName LIKE :searchName OR c.Description LIKE :searchDescription)';
    $params['searchName'] = '%' . $search . '%';
    $params['searchDescription'] = '%' . $search . '%';
}

if ($filter !== '') {
    $where[] = 'c.Level = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM Courses c';

$count = $pdo->prepare(
    'SELECT COUNT(*)' . $fromSql . $whereSql
);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();

$totalPages = max(
    1,
    (int) ceil($totalRecords / $perPage)
);
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT
            c.CourseID,
            c.CourseName,
            c.Description,
            c.Level,
            c.DurationWeeks,
            c.ImagePath'
        . $fromSql
        . $whereSql
        . ' ORDER BY c.CourseID DESC
            LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(
        ':' . $key,
        $value,
        PDO::PARAM_STR
    );
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$courses = $stmt->fetchAll();

$Level4Courses = getCoursesByLevel($courses, "Level 4");
$Level5Courses = getCoursesByLevel($courses, "Level 5");
$courseSummaries = getCourseSummaries($Level5Courses);
$totalWeeks = getTotalWeeks($Level5Courses);

$stmt = $pdo->prepare(
    'SELECT Resources.ResourceID,
            Resources.CourseID,
            Resources.ResourceTitle,
            Resources.ResourceType,
            Resources.ResourceURL,
            Resources.Description,
            Courses.CourseName
     FROM Resources
     INNER JOIN Courses
     ON Resources.CourseID = Courses.CourseID
     ORDER BY Resources.ResourceID ASC'
);
$stmt->execute();
$resources = $stmt->fetchAll();
?>


<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="styles.css">
	<title>Study Companion</title>
</head>
<body>
	<header>
		<nav id="mainNav">
			<h1>Study Companion</h1>
			<ul id="navLinks">
				<li><a href="#selectedCourses">Enrolled Courses</a></li>
				<li><a href="#browseCourses">Browse Courses</a></li>
				<li><a href="#resources">Resources</a></li>
				<li><a href="#courseSummary">Course Summary</a></li>
				<li><a href="add.php">Add Course</a></li>
			</ul>
		</nav>
	</header>

	<main>
		
		<div class="pageLayout">
			<div class="courseContent">
				<section class="courseSection" id="browseCourses">
					<h2>Browse Courses</h2>
					<form method="get" action="index.php" class="searchForm">
					    <input type="search" name="q" placeholder="Search courses" value="<?= htmlspecialchars($search) ?>">
					    <select name="filter">
					        <option value="">All Levels</option>
					        <option value="Level 4" <?= $filter === 'Level 4' ? 'selected' : '' ?>>Level 4</option>
					        <option value="Level 5" <?= $filter === 'Level 5' ? 'selected' : '' ?>>Level 5</option>
					    </select>
					    <button type="submit">Search</button>
					    <a href="index.php">Reset</a>
					</form>
					<p>
					    Showing <?= count($courses) ?>
					    of <?= $totalRecords ?> courses.
					</p>
					<h2>Level 4 Courses</h2>
					<div class="courseGrid">
						<?php foreach ($Level4Courses as $course): ?>
						  <article class="course">
						    <h3><?= htmlspecialchars($course["CourseName"]) ?></h3>
						    <p><?= htmlspecialchars($course["Description"]) ?></p>
						    <img src="<?= htmlspecialchars(getCourseImageUrl($course['ImagePath'])) ?>" alt="<?= htmlspecialchars($course['CourseName']) ?>">
						    <figcaption><?= htmlspecialchars($course["CourseName"]) ?></figcaption>
						    <p><strong>Duration: </strong><?= formatDuration((int)$course['DurationWeeks']) ?></p>
                            <a href="edit.php?id=<?= (int)$course['CourseID'] ?>">Edit</a>
                            <a href="delete.php?id=<?= (int)$course['CourseID'] ?>">Delete</a>
						  </article>
						<?php endforeach; ?>
					</div>
				</section>


				<section class="courseSection">
					<h2>Level 5 Courses</h2>
					<div class="courseGrid">
						<?php foreach ($Level5Courses as $course): ?>
						  <article class="course">
						    <h3><?= htmlspecialchars($course["CourseName"]) ?></h3>
						    <p><?= htmlspecialchars($course["Description"]) ?></p>
						    <img src="<?= htmlspecialchars(getCourseImageUrl($course['ImagePath'])) ?>" alt="<?= htmlspecialchars($course['CourseName']) ?>">
						    <figcaption><?= htmlspecialchars($course["CourseName"]) ?></figcaption>
						    <p><strong>Duration: </strong><?= formatDuration((int)$course['DurationWeeks']) ?></p>
                            <a href="edit.php?id=<?= (int)$course['CourseID'] ?>">Edit</a>
                            <a href="delete.php?id=<?= (int)$course['CourseID'] ?>">Delete</a>
						  </article>
						<?php endforeach; ?>
					</div>
				</section>
				<div class="pagination">
				    <?php
				    for ($i = 1; $i <= $totalPages; $i++) {
				        $linkParams = [
				            'page' => $i
				        ];
				        if ($search !== '') {
				            $linkParams['q'] = $search;
				        }
				        if ($filter !== '') {
				            $linkParams['filter'] = $filter;
				        }
				        $url = 'index.php?' . http_build_query($linkParams);
				        echo '<a href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '"';
				        if ($i === $page) {
				            echo ' class="currentPage" aria-current="page"';
				        }
				        echo '>' . $i . '</a> ';
				    }
				    ?>
				</div>
			</div>

			<aside id="courseSummary">
				<h2>Course Summary</h2>
				<ul>
				    <?php foreach ($courseSummaries as $summary): ?>
				        <li><?= htmlspecialchars($summary) ?></li>
				    <?php endforeach; ?>
				</ul>

				<p>Total study time: <?= formatDuration($totalWeeks) ?></p>
			</aside>
		</div>

		<section id="selectedCourses">
			<h2>Selected Courses</h2>
			<?php foreach ($Level5Courses as $course): ?>
				<article class="selectedCourse">
					<h3><?= htmlspecialchars($course["CourseName"]) ?></h3>
					<p><?= htmlspecialchars($course["Description"]) ?></p>
					<p><strong>Duration: </strong><?= formatDuration((int)$course['DurationWeeks']) ?></p>
				</article>
			<?php endforeach; ?>
		</section>

		<section id="resources">
			<h2>Learning Resources</h2>
			<div class="resourceGrid">
				<?php foreach ($resources as $resource): ?>
					<article class="resource">
						<h3><?= htmlspecialchars($resource["ResourceTitle"]) ?></h3>
						<p> <strong>Course: </strong><?= htmlspecialchars($resource["CourseName"]) ?></p>
						<p> <strong>Type: </strong><?= htmlspecialchars($resource["ResourceType"]) ?></p>
						<p><?= htmlspecialchars($resource["Description"]) ?></p>
						<a href="<?= htmlspecialchars($resource["ResourceURL"]) ?>" target="_blank">View Resource</a>
					</article>
				<?php endforeach; ?>
			</div>
		</section>

		<section id="mediaSection">
			<h2> Set the mood! </h2>
			<div class="mediaContainer">
				<figure>
					<video controls>
						<source src="assets/study.mp4" type="video/mp4">
						<source src="assets/study.ogg" type="video/ogg">
						Video Not Supported.
					</video>
				</figure>
				<figure>
					<audio controls>
						<source src="assets/studyAudio.mp3" type="audio/mpeg">
						<source src="assets/studyAudio.ogg" type="audio/ogg">
						Audio Not Supported.
					</audio>
				</figure>
			</div>
		</section>
	</main>

	<footer>
		<p>&copy; 2026 Study Companion. All Rights Reserved.</p>
		<p>Have fun learning!</p>
	</footer>
</body>
</html>