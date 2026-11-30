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
		$courses = [
		    [
		    "title" => "Concepts and Technologies of AI",
		    "description" => "Concepts and Technologies of AI introduces the fundamental principles, concepts, and technologies behind Artificial Intelligence. It explores how AI systems work, including machine learning, deep learning, natural language processing, robotics, and expert systems. The course also examines real-world applications of AI, its benefits, limitations, and ethical considerations, providing students with an understanding of how AI is transforming various industries and everyday life.",
		   "image" => "assets/ai.jpg",
		    "alt" => "AI Picture",
		    "figcap" => "Fig.1: Concepts and Technologies of AI"
		    ],
		    [
		    "title" => "Object-Oriented Design and Programming",
		    "description" => "Object-Oriented Design and Programming focuses on the principles and techniques of designing and developing software using the object-oriented programming paradigm. It covers key concepts such as classes, objects, inheritance, polymorphism, encapsulation, and abstraction. The course helps students develop problem-solving and programming skills while learning to create modular, reusable, maintainable, and efficient software applications.",
		    "image" => "assets/oodp.jpg",
		    "alt" => "OODP Picture",
		    "figcap" => "Fig.2: Object-Oriented Design and Programming"
		    ],
		    [
		    "title" => "Full Stack Development",
		    "description" => "Full Stack Development focuses on designing, developing, and maintaining complete web applications by covering both front-end and back-end technologies. It introduces essential concepts such as user interface design, client-side programming, server-side development, database management, API integration, and web application deployment. The course equips students with practical skills to build responsive, dynamic, and fully functional web applications.",
		    "image" => "assets/fullstack.jpg",
		    "alt" => "Full Stack Picture",
		    "figcap" => "Fig.3: Full Stack Development"
		    ]
		  ];
		?>
		<?php foreach ($courses as $course): ?>
		  <article class="course">
		    <h3><?= $course["title"] ?></h3>
		    <p><?= $course["description"] ?></p>
		    <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
		    <figcaption><?=$course["figcap"]?></figcaption>
		  </article>
		<?php endforeach; ?>
		<!-- <section id="SectionAI">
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
		</section> -->
	</main>

	<aside>
		<!-- <figure>
			<video width="800" controls>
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
		</figure> -->
	</aside>

	<footer>
		<p>&copy; 2026 Study Companion. All Rights Reserved.</p>
		<p>Have fun learning!</p>
	</footer>
</body>
</html>