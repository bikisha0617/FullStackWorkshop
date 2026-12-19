<?php
	function formatDuration($weeks) {
		return $weeks == 1 ? "1 week" : $weeks . " weeks";
	}

	function getCoursesByLevel($courses,$level) {
	    return array_filter(
	        $courses,
	        fn($course) => $course["Level"] === $level
	    );
	}

	function getCourseSummaries($courses) {
	    return array_map(
	        fn($course) => $course["CourseName"] . " (" . formatDuration((int) $course["DurationWeeks"]) . ")",
	        $courses
	    );
	}

	function getTotalWeeks($courses) {
	    return array_reduce(
	        $courses,
	        fn($total, $course) => $total + (int) $course["DurationWeeks"],
	        0
	    );
	}

	function getCourseImageUrl($imagePath) {
	    if (empty($imagePath)) {
	        return 'assets/course-placeholder.svg';
	    }
	    if (preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/', $imagePath)) {
	        return 'uploads/' . $imagePath;
	    }
	    if (preg_match('#^assets/[a-zA-Z0-9_./-]+\.(jpg|jpeg|png|webp|gif)$#', $imagePath)) {
	        return $imagePath;
	    }
	    return 'assets/course-placeholder.svg';
	}
?>