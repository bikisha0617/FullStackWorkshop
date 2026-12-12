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
				<li><a href="">Resources</a></li>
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

		$Level4Courses = getCoursesByLevel($courses,"Level 4");
		$Level5Courses = getCoursesByLevel($courses,"Level 5");

		$courseSummaries = getCourseSummaries($Level5Courses);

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
	        <h2>Selected Course</h2>
            <?php foreach ($Level5Courses as $course): ?>
                <article class="selectedCourse">
                    <h3><?= $course["title"] ?></h3>
                    <p><?= $course["description"] ?></p>
                    <p><strong>Duration:</strong> <?= $course["length"] ?></p>
                </article>
            <?php endforeach; ?>
	    </section>
		


<!-- 		<section id="SectionAI">
			<article>
				<h3>Concepts and Technologies of AI</h3>
				<p>
					Concepts and Technologies of AI introduces the fundamental principles, concepts, and technologies behind Artificial Intelligence. It explores how AI systems work, including machine learning, deep learning, natural language processing, robotics, and expert systems. The course also examines real-world applications of AI, its benefits, limitations, and ethical considerations, providing students with an understanding of how AI is transforming various industries and everyday life.
				</p>
			</article>
			<figure>
				<img src="assets/ai.jpg" alt="AI Picture">
				<figcaption> Fig.1: Concepts and Technologies of AI </figcaption>
			</figure>
		</section>

		<section id="SectionOODP">
			<article>
				<h3>Object-Oriented Design and Programming</h3>
				<p>
					Object-Oriented Design and Programming focuses on the principles and techniques of designing and developing software using the object-oriented programming paradigm. It covers key concepts such as classes, objects, inheritance, polymorphism, encapsulation, and abstraction. The course helps students develop problem-solving and programming skills while learning to create modular, reusable, maintainable, and efficient software applications.
				</p>
			</article>
			<figure>
				<img src="assets/oodp.jpg" alt="OODP Picture">
				<figcaption> Fig.2: Object-Oriented Design and Programming </figcaption>
			</figure>
		</section>

		<section id="SectionFSD">
			<article>
				<h3>Full Stack Development</h3>
				<p>
					Full Stack Development focuses on designing, developing, and maintaining complete web applications by covering both front-end and back-end technologies. It introduces essential concepts such as user interface design, client-side programming, server-side development, database management, API integration, and web application deployment. The course equips students with practical skills to build responsive, dynamic, and fully functional web applications.
				</p>
			</article>
			<figure>
				<img src="assets/fullstack.jpg" alt="Full Stack Picture">
				<figcaption> Fig.3: Full Stack Development </figcaption>
			</figure>
		</section>
	</main> -->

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