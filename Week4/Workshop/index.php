<?php
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$stmt = $pdo->prepare(
    'SELECT CourseID, CourseName, Description, Level, DurationWeeks, ImagePath
     FROM Courses
     ORDER BY CourseID DESC'
);
$stmt->execute();
$courses = $stmt->fetchAll();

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

$Level4Courses = getCoursesByLevel($courses,"Level 4");
$Level5Courses = getCoursesByLevel($courses,"Level 5");

$courseSummaries = getCourseSummaries($Level5Courses);

$totalWeeks = getTotalWeeks($Level5Courses);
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
					<h2>Level 4 Courses</h2>
					<div class="courseGrid">
						<?php foreach ($Level4Courses as $course): ?>
						  <article class="course">
						    <h3><?= htmlspecialchars($course["CourseName"]) ?></h3>
						    <p><?= htmlspecialchars($course["Description"]) ?></p>
						    <img src="<?= htmlspecialchars($course["ImagePath"]) ?>" alt="<?= htmlspecialchars($course["CourseName"]) ?>">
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
						    <img src="<?= htmlspecialchars($course["ImagePath"]) ?>" alt="<?= htmlspecialchars($course["CourseName"]) ?>">
						    <figcaption><?= htmlspecialchars($course["CourseName"]) ?></figcaption>
						    <p><strong>Duration: </strong><?= formatDuration((int)$course['DurationWeeks']) ?></p>
                            <a href="edit.php?id=<?= (int)$course['CourseID'] ?>">Edit</a>
                            <a href="delete.php?id=<?= (int)$course['CourseID'] ?>">Delete</a>
						  </article>
						<?php endforeach; ?>
					</div>
				</section>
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