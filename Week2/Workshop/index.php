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
				<li><a href="">Enrolled Courses</a></li>
				<li><a href="">Browse Courses</a></li>
				<li><a href="">Bookmarks</a></li>
				<li><a href="">Calender</a></li>
				<li><a href="#resources">Resources</a></li>
			</ul>
		</nav>
	</header>

	<main>
		<?php
		require_once 'functions.php';

		$courses = [
			[
		    "title" => "Introductory Programming And Problem Solving",
		    "description" => "Introductory Programming And Problem Solving introduces the fundamentals of programming and problem-solving, covering basic programming concepts, control structures, loops, functions, and arrays. Develops logical thinking and computational skills to design algorithms and create effective solutions to real-world problems.",
		    "level" => "Level 4",
		    "length" => "12 weeks",
		   "image" => "assets/ipps.jpg",
		    "alt" => "IPPS Picture",
		    "figcap" => "Fig.1: Introductory Programming And Problem Solving"
		    ],
		    [
		    "title" => "Fundamentals of Computing",
		    "description" => "Fundamentals of Computing introduces the fundamental concepts of computing, covering computer hardware, software, operating systems, data representation, computer networks, and information systems. Develops an understanding of how computers work, process information, and support various applications in everyday life and modern technology.",
		    "level" => "Level 4",
		    "length" => "12 weeks",
		    "image" => "assets/foc.jpg",
		    "alt" => "FOC Picture",
		    "figcap" => "Fig.2: Fundamentals of Computing"
		    ],
		    [
		    "title" => "Internet Software Architecture",
		    "description" => "Internet Software Architecture explores the principles and technologies behind internet-based software systems, covering web architecture, client-server models, HTTP protocols, web services, APIs, and application integration. Develops an understanding of how scalable, secure, and efficient web applications are designed, structured, and deployed.",
		    "level" => "Level 4",
		    "length" => "12 weeks",
		    "image" => "assets/isa.jpg",
		    "alt" => "ISA Picture",
		    "figcap" => "Fig.3: Internet Software Architecture"
		    ],


		    [
		    "title" => "Concepts and Technologies of AI",
		    "description" => "Concepts and Technologies of AI introduces the fundamentals of Artificial Intelligence, covering machine learning, deep learning, natural language processing, robotics, and expert systems. Explores real-world applications, benefits, limitations, and ethical considerations of AI in everyday life and industries.",
		    "level" => "Level 5",
		    "length" => "12 weeks",
		   "image" => "assets/ai.jpg",
		    "alt" => "AI Picture",
		    "figcap" => "Fig.4: Concepts and Technologies of AI"
		    ],
		    [
		    "title" => "Object-Oriented Design and Programming",
		    "description" => "Object-Oriented Design and Programming covers object-oriented programming principles, including classes, objects, inheritance, polymorphism, encapsulation, and abstraction. Develops problem-solving and programming skills to create modular, reusable, maintainable, and efficient software applications.",
		    "level" => "Level 5",
		    "length" => "12 weeks",
		    "image" => "assets/oodp.jpg",
		    "alt" => "OODP Picture",
		    "figcap" => "Fig.5: Object-Oriented Design and Programming"
		    ],
		    [
		    "title" => "Full Stack Development",
		    "description" => "Full Stack Development covers front-end and back-end web development, including UI design, client-side programming, server-side development, database management, API integration, and deployment. Develops practical skills to build responsive, dynamic, and fully functional web applications.",
		    "level" => "Level 5",
		    "length" => "12 weeks",
		    "image" => "assets/fullstack.jpg",
		    "alt" => "Full Stack Picture",
		    "figcap" => "Fig.6: Full Stack Development"
		    ]
		  ];


		$resources = [
		    [
		        "course" => "Introductory Programming And Problem Solving",
		        "title" => "Python Programming Basics",
		        "type" => "Website",
		        "url" => "https://www.w3schools.com/python/",
		        "description" => "Learn basic Python programming concepts."
		    ],
		    [
		        "course" => "Introductory Programming And Problem Solving",
		        "title" => "Python Tutorial",
		        "type" => "Documentation",
		        "url" => "https://docs.python.org/3/tutorial/",
		        "description" => "Learn Python programming through the official tutorial."
		    ],
		    [
		        "course" => "Internet Software Architecture",
		        "title" => "HTML and CSS Tutorial",
		        "type" => "Website",
		        "url" => "https://www.w3schools.com/",
		        "description" => "Learn the basics of web development."
		    ],
		    [
		        "course" => "Internet Software Architecture",
		        "title" => "JavaScript Guide",
		        "type" => "Documentation",
		        "url" => "https://developer.mozilla.org/en-US/docs/Web/JavaScript/Guide",
		        "description" => "Learn JavaScript programming concepts."
		    ],
		    [
		        "course" => "Concepts and Technologies of AI",
		        "title" => "Introduction to Artificial Intelligence",
		        "type" => "Website",
		        "url" => "https://www.ibm.com/think/topics/artificial-intelligence",
		        "description" => "Understand artificial intelligence and its applications."
		    ],
		    [
		        "course" => "Concepts and Technologies of AI",
		        "title" => "Machine Learning Basics",
		        "type" => "Website",
		        "url" => "https://www.ibm.com/think/topics/machine-learning",
		        "description" => "Learn the fundamentals of machine learning."
		    ],
		    [
		        "course" => "Object-Oriented Design and Programming",
		        "title" => "Java Programming Tutorial",
		        "type" => "Website",
		        "url" => "https://docs.oracle.com/javase/tutorial/",
		        "description" => "Learn object-oriented programming using Java."
		    ],
		    [
		        "course" => "Object-Oriented Design and Programming",
		        "title" => "Java Classes and Objects",
		        "type" => "Documentation",
		        "url" => "https://docs.oracle.com/javase/tutorial/java/javaOO/",
		        "description" => "Understand classes, objects and object-oriented concepts."
		    ],
		    [
		        "course" => "Full Stack Development",
		        "title" => "Full Stack Development Guide",
		        "type" => "Website",
		        "url" => "https://developer.mozilla.org/en-US/docs/Learn_web_development",
		        "description" => "Learn front-end and back-end web development."
		    ],
		    [
		        "course" => "Full Stack Development",
		        "title" => "SQL Tutorial",
		        "type" => "Website",
		        "url" => "https://www.w3schools.com/sql/",
		        "description" => "Learn database management and SQL queries."
		    ]
		];
		$Level4Courses = getCoursesByLevel($courses,"Level 4");
		$Level5Courses = getCoursesByLevel($courses,"Level 5");

		$courseSummaries = getCourseSummaries($Level5Courses);

		$totalWeeks = getTotalWeeks($courses);
		$totalWeeks = getTotalWeeks($Level5Courses);
		?>

		<div class="pageLayout">
			<div class="courseContent">
				<section class="courseSection">
					<h2>Level 4 Courses</h2>
					<div class="courseGrid">
						<?php foreach ($Level4Courses as $course): ?>
						  <article class="course">
						    <h3><?= $course["title"] ?></h3>
						    <p><?= $course["description"] ?></p>
						    <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
						    <figcaption><?=$course["figcap"]?></figcaption>
						  </article>
						<?php endforeach; ?>
					</div>
				</section>


				<section class="courseSection">
					<h2>Level 5 Courses</h2>
					<div class="courseGrid">
						<?php foreach ($Level5Courses as $course): ?>
						  <article class="course">
						    <h3><?= $course["title"] ?></h3>
						    <p><?= $course["description"] ?></p>
						    <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
						    <figcaption><?=$course["figcap"]?></figcaption>
						  </article>
						<?php endforeach; ?>
					</div>
				</section>
			</div>

			<aside id="courseSummary">
				<h2>Course Summary</h2>
				<ul>
				    <?php foreach ($courseSummaries as $summary): ?>
				        <li><?= $summary ?></li>
				    <?php endforeach; ?>
				</ul>

				<p>Total study time: <?= formatDuration($totalWeeks) ?></p>
			</aside>
		</div>

		<section id="selectedCourses">
			<h2>Selected Courses</h2>
			<?php foreach ($Level5Courses as $course): ?>
				<article class="selectedCourse">
					<h3><?= $course["title"] ?></h3>
					<p><?= $course["description"] ?></p>
					<p><strong>Duration:</strong> <?= $course["length"] ?></p>
				</article>
			<?php endforeach; ?>
		</section>

		<section id="resources">
			<h2>Learning Resources</h2>
			<div class="resourceGrid">
				<?php foreach ($resources as $resource): ?>
					<article class="resource">
						<h3><?= $resource["title"] ?></h3>
						<p> <strong>Course: </strong><?= $resource["course"] ?></p>
						<p> <strong>Type: </strong><?= $resource["type"] ?></p>
						<p><?= $resource["description"] ?></p>
						<a href="<?= $resource["url"] ?>" target="_blank">View Resource</a>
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