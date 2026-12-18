<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}
$stmt = $pdo->prepare(
    'SELECT * FROM Courses WHERE CourseID = :id'
);

$stmt->execute(['id' => $id]);

$course = $stmt->fetch();
if (!$course) {
    exit('Course not found.');
}

$name = $course['CourseName'];
$description = $course['Description'];
$level = $course['Level'];
$duration = $course['DurationWeeks'];
$image = $course['ImagePath'] ?? '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $level = $_POST['level'] ?? '';
    $duration = trim($_POST['duration'] ?? '');
    $image = trim($_POST['image'] ?? '');

    if ($name === '' || mb_strlen($name) > 150) {
        $errors[] = 'Course name is required and must not exceed 150 characters.';
    }
    if (!in_array($level, ['Level 4', 'Level 5'], true)) {
        $errors[] = 'Please select a valid level.';
    }

    $validDuration = filter_var($duration, FILTER_VALIDATE_INT);
    if ($validDuration === false || $validDuration < 1) {
        $errors[] = 'Enter a valid duration.';
    }
    if (mb_strlen($image) > 255) {
        $errors[] = 'Image path is too long.';
    }
    if (!$errors) {
        $stmt = $pdo->prepare(
            'UPDATE Courses
            SET CourseName = :name,
                Description = :description,
                Level = :level,
                DurationWeeks = :duration,
                ImagePath = :image
            WHERE CourseID = :id'
        );

        $stmt->execute([
            'name' => $name,
            'description' => $description,
            'level' => $level,
            'duration' => $validDuration,
            'image' => $image,
            'id' => $id
        ]);

        header('Location: index.php');
        exit;
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="styles.css">
    <title>Edit Course</title>
</head>
<body>
    <header><h1>Study Companion</h1></header>
    <main>
        <section id="selectedCourses">
            <h2>Edit Course</h2>
            <?php foreach ($errors as $error): ?>
                <p style="color: red;"><?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>

            <form method="POST">
                <label>Course Name:</label>
                <input type="text" name="name" value="<?= htmlspecialchars($name) ?>" required>

                <label>Description:</label>
                <textarea name="description"><?= htmlspecialchars($description) ?></textarea>

                <label>Level:</label>
                <select name="level" required>
                    <option value="Level 4" <?= $level === 'Level 4' ? 'selected' : '' ?>>Level 4</option>
                    <option value="Level 5" <?= $level === 'Level 5' ? 'selected' : '' ?>>Level 5</option>
                </select>

                <label>Duration (Weeks):</label>
                <input type="number" name="duration" value="<?= htmlspecialchars($duration) ?>" min="1" required>

                <label>Image Path:</label>
                <input type="text" name="image" value="<?= htmlspecialchars($image) ?>">

                <button type="submit">Update Course</button>
            </form>
            <p><a href="index.php">Back to Home</a></p>
        </section>
    </main>
</body>
</html>
