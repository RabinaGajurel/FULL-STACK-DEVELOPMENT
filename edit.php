<?php
require __DIR__ . '/connect.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    exit('Invalid course ID.');
}

$stmt = $pdo->prepare(
    'SELECT * FROM Courses WHERE CourseID = :id'
);

$stmt->execute(['id' => $id]);
$course = $stmt->fetch();

if (!$course) {
    exit('Course not found.');
}

$title = $course['CourseName'];
$level = $course['Level'];
$duration = $course['Duration'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $level = $_POST['level'] ?? '';
    $duration = $_POST['duration'] ?? '';

    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Please enter a valid course name.';
    }

    if (!in_array($level, ['Beginner', 'Intermediate', 'Advanced'], true)) {
        $errors[] = 'Please select a valid level.';
    }

    if (filter_var($duration, FILTER_VALIDATE_INT) === false
        || (int)$duration < 1) {
        $errors[] = 'Enter a valid duration.';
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

    // Update course details and image
    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE Courses
                 SET CourseName = :title,
                     Level = :level,
                     Duration = :duration,
                     CourseImage = COALESCE(:image, CourseImage)
                 WHERE CourseID = :id'
            );

            $stmt->execute([
                'title' => $title,
                'level' => $level,
                'duration' => (int)$duration,
                'image' => $imageFile,
                'id' => $id
            ]);

        } catch (PDOException $e) {

            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }

            error_log($e->getMessage());
            $errors[] = 'Course could not be updated.';
        }

        if (!$errors) {

            // Remove old image after successful update
            if ($imageFile !== null && !empty($course['CourseImage'])) {

                $oldPath = __DIR__ . '/uploads/'
                         . basename($course['CourseImage']);

                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course - StudyHub</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>StudyHub</h1>
    <p>Edit Course Details</p>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="add.php">Add Course</a>
</nav>

<main>
    <section>
        <h2>Edit Course</h2>

        <?php foreach ($errors as $error): ?>
            <p><?= htmlspecialchars($error) ?></p>
        <?php endforeach; ?>

        <form method="post" enctype="multipart/form-data">

            <label>Course Name</label><br>

            <input type="text" name="title"
                   maxlength="100"
                   value="<?= htmlspecialchars($title) ?>">

            <br><br>

            <label>Level</label><br>

            <select name="level">

                <?php foreach (['Beginner', 'Intermediate', 'Advanced'] as $option): ?>

                    <option value="<?= $option ?>"
                        <?= $level === $option ? 'selected' : '' ?>>
                        <?= $option ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <br><br>

            <label>Duration (weeks)</label><br>

            <input type="number" name="duration" min="1"
                   value="<?= htmlspecialchars((string)$duration) ?>">

            <br><br>

            <?php if (!empty($course['CourseImage'])): ?>

                <p>Current Image:</p>

                <img src="uploads/<?= rawurlencode($course['CourseImage']) ?>"
                     alt="Current course image"
                     width="200">

                <br><br>

            <?php endif; ?>

            <label for="file">
                New Image (JPG, PNG or WEBP, maximum 2 MB)
            </label>

            <br>

            <input type="file" id="file" name="file"
                   accept="image/jpeg,image/png,image/webp">

            <p>Leave empty to keep the current image.</p>

            <br>

            <button type="submit">Update Course</button>

            <a href="index.php">Cancel</a>

        </form>
    </section>
</main>

<footer>
    <p>© 2026 StudyHub. All Rights Reserved.</p>
</footer>

</body>
</html>