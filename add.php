<?php
require __DIR__ . '/connect.php';

$errors = [];
$title = '';
$level = '';
$duration = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $level = $_POST['level'] ?? '';
    $duration = trim($_POST['duration'] ?? '');

    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Please enter a valid course name.';
    }

    if (!in_array($level, ['Beginner', 'Intermediate', 'Advanced'], true)) {
        $errors[] = 'Please select a valid level.';
    }

    if (filter_var($duration, FILTER_VALIDATE_INT) === false
        || (int)$duration < 1) {
        $errors[] = 'Duration must be a positive whole number.';
    }

    // Secure image upload
    $maxSize = 2 * 1024 * 1024;

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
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

    // Save course and image filename
    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO Courses
                (CourseName, Level, Duration, CourseImage)
                VALUES (:title, :level, :duration, :image)'
            );

            $stmt->execute([
                'title' => $title,
                'level' => $level,
                'duration' => (int)$duration,
                'image' => $imageFile
            ]);

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }

            error_log($e->getMessage());
            $errors[] = 'Course could not be saved.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Course - StudyHub</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>StudyHub</h1>
    <p>Add a New Course</p>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="add.php">Add Course</a>
</nav>

<main>
    <section>
        <h2>Add Course</h2>

        <?php if ($errors): ?>
            <ul class="errors">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">

            <label for="title">Course Name</label><br>

            <input type="text" id="title" name="title"
                   maxlength="100"
                   value="<?= htmlspecialchars($title) ?>">

            <br><br>

            <label for="level">Level</label><br>

            <select id="level" name="level">
                <option value="">Select Level</option>

                <option value="Beginner"
                    <?= $level === 'Beginner' ? 'selected' : '' ?>>
                    Beginner
                </option>

                <option value="Intermediate"
                    <?= $level === 'Intermediate' ? 'selected' : '' ?>>
                    Intermediate
                </option>

                <option value="Advanced"
                    <?= $level === 'Advanced' ? 'selected' : '' ?>>
                    Advanced
                </option>
            </select>

            <br><br>

            <label for="duration">Duration (weeks)</label><br>

            <input type="number" id="duration"
                   name="duration" min="1"
                   value="<?= htmlspecialchars($duration) ?>">

            <br><br>

            <label for="file">
                Image (JPG, PNG or WEBP, maximum 2 MB)
            </label><br>

            <input type="file" id="file" name="file"
                   accept="image/jpeg,image/png,image/webp">

            <br><br>

            <button type="submit">Add Course</button>

            <a href="index.php">Cancel</a>

        </form>
    </section>
</main>

<footer>
    <p>© 2026 StudyHub. All Rights Reserved.</p>
</footer>

</body>
</html>