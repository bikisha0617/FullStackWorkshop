<?php
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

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
    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];
    $imageFile = null;
    $imagePath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;
    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE Courses
                 SET CourseName = :name,
                     Description = :description,
                     Level = :level,
                     DurationWeeks = :duration,
                     ImagePath = COALESCE(:image, ImagePath)
                 WHERE CourseID = :id'
            );
            $stmt->execute([
                'name' => $name,
                'description' => $description,
                'level' => $level,
                'duration' => $validDuration,
                'image' => $imageFile,
                'id' => $id,
            ]);
            if ($imageFile !== null && !empty($course['ImagePath']) && preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/', $course['ImagePath'])) {
                $oldPath = __DIR__ . '/uploads/' . $course['ImagePath'];
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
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

            <form method="POST" enctype="multipart/form-data">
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

                <?php if (!empty($course['ImagePath'])): ?>
                    <p>Current image:</p>
                    <img src="<?= htmlspecialchars(getCourseImageUrl($course['ImagePath'])) ?>"
                        alt="Current course image" class="currentCourseImage">
                <?php endif; ?>
                <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
                <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

                <button type="submit">Update Course</button>
            </form>
            <p><a href="index.php">Back to Home</a></p>
        </section>
    </main>
</body>
</html>
