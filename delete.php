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

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare(
            'DELETE FROM Courses WHERE CourseID = :id'
        );

        $del->execute(['id' => $id]);

        // Delete the associated image
        if ($del->rowCount() > 0 && !empty($course['CourseImage'])) {

            $path = __DIR__ . '/uploads/'
                  . basename($course['CourseImage']);

            if (is_file($path)) {
                if (!unlink($path)) {
                    error_log('Course image could not be deleted.');
                }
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
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Course - StudyHub</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>StudyHub</h1>
    <p>Delete Course</p>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="add.php">Add Course</a>
</nav>

<main>
    <section>
        <h2>Delete Course</h2>

        <?php if ($error): ?>
            <p><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <p>Are you sure you want to delete
            <strong>
                <?= htmlspecialchars($course['CourseName']) ?>
            </strong>?
        </p>

        <form method="post">
            <button type="submit">Yes, delete</button>
            <a href="index.php">Cancel</a>
        </form>

    </section>
</main>

<footer>
    <p>© 2026 StudyHub. All Rights Reserved.</p>
</footer>

</body>
</html>