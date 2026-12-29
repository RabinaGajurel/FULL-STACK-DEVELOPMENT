<?php
require_once 'session_config.php';
require 'connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $stmt = $pdo->prepare(
        'SELECT * FROM users WHERE username = ?'
    );

    $stmt->execute([
        trim($_POST['username'] ?? '')
    ]);

    $user = $stmt->fetch();

    if ($user && password_verify(
        $_POST['password'] ?? '',
        $user['password']
    )) {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        header('Location: index.php');
        exit;
    }

    $error = 'Incorrect username or password.';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - StudyHub</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>StudyHub</h1>
    <p>Login to Your Account</p>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="register.php">Register</a>
    <a href="login.php">Login</a>
</nav>

<main>
    <section>

        <h2>Login</h2>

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

            <button type="submit">Login</button>

        </form>

        <p>Don't have an account?
            <a href="register.php">Register</a>
        </p>

    </section>
</main>

<footer>
    <p>© 2026 StudyHub. All Rights Reserved.</p>
</footer>

</body>
</html>