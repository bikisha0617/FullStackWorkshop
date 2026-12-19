<?php
require __DIR__ . '/connect.php';

$errors = [];
$name = '';
$description = '';
$level = '';
$duration = '';
$image = '';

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

    $maxSize = 2 * 1024 * 1024;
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
                'INSERT INTO Courses
                (CourseName, Description, Level, DurationWeeks, ImagePath)
                VALUES
                (:name, :description, :level, :duration, :image)'
            );

            $stmt->execute([
                'name' => $name,
                'description' => $description,
                'level' => $level,
                'duration' => $validDuration,
                'image' => $imageFile, // NULL when no file was chosen
            ]);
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
    <title>Add Course</title>
</head>
<body>
    <header><h1>Study Companion</h1></header>
    <main>
        <section id="selectedCourses">
            <h2>Add New Course</h2>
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
                    <option value="">Select Level</option>
                    <option value="Level 4" <?= $level === 'Level 4' ? 'selected' : '' ?>>Level 4</option>
                    <option value="Level 5" <?= $level === 'Level 5' ? 'selected' : '' ?>>Level 5</option>
                </select>

                <label>Duration (Weeks):</label>
                <input type="number" name="duration" value="<?= htmlspecialchars($duration) ?>" min="1" required>

                <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
                <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

                <button type="submit">Add Course</button>
            </form>
            <p><a href="index.php">Back to Home</a></p>
        </section>
    </main>
</body>
</html>