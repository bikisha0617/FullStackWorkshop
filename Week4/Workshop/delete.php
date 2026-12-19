<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}
$stmt = $pdo->prepare(
    'SELECT CourseID, CourseName, ImagePath
     FROM Courses
     WHERE CourseID = :id'
);

$stmt->execute(['id' => $id]);
$course = $stmt->fetch();
if (!$course) {
    exit('Course not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $pdo->prepare(
            'DELETE FROM Courses WHERE CourseID = :id'
        );

        $stmt->execute(['id' => $id]);

        if (!empty($course['ImagePath']) && preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/', $course['ImagePath'])) {
            $path = __DIR__ . '/uploads/' . $course['ImagePath'];
            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This course could not be deleted.';
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="styles.css">
    <title>Delete Course</title>
</head>
<body>
    <header><h1>Study Companion</h1></header>
    <main>
        <section id="selectedCourses">
            <h2>Delete Course</h2>
            <?php if ($error !== ''): ?>
                <p style="color: red;"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>
            <p>Are you sure you want to delete <strong><?= htmlspecialchars($course['CourseName']) ?></strong>?</p>

            <form method="POST">
                <button type="submit">Yes, Delete Course</button>
                <a href="index.php">Cancel</a>
            </form>
        </section>
    </main>
</body>
</html>
