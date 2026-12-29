<?php
require_once 'session_config.php';
require 'connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {

        $error = 'Please fill in all fields.';

    } else {

        $stmt = $pdo->prepare(
            'SELECT id FROM users WHERE username = ?'
        );

        $stmt->execute([$username]);

        if ($stmt->fetch()) {

            $error = 'That username is already taken.';

        } else {

            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                'INSERT INTO users (username, password) VALUES (?, ?)'
            );

            $stmt->execute([$username, $hash]);

            header('Location: login.php');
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
    <title>Register - StudyHub</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>StudyHub</h1>
    <p>Create a New Account</p>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="register.php">Register</a>
    <a href="login.php">Login</a>
</nav>

<main>
    <section>

        <h2>Register</h2>

        <?php if ($error): ?>
            <p><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post">

            <label>Username</label><br>
            <input type="text" name="username"
                   placeholder="Username">

            <br><br>

            <label>Password</label><br>
            <input type="password" name="password"
                   placeholder="Password">

            <br><br>

            <button type="submit">Register</button>

        </form>

        <p>Already have an account?
            <a href="login.php">Login</a>
        </p>

    </section>
</main>

<footer>
    <p>© 2026 StudyHub. All Rights Reserved.</p>
</footer>

</body>
</html>