<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';

$error = '';
$username = '';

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
                'INSERT INTO users (username, password)
                 VALUES (?, ?)'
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
    <title>Register - Learn with Fun</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f4f8;
            margin: 0;
        }

        header {
            background-color: #34495e;
            color: white;
            text-align: center;
            padding: 20px;
        }

        nav a {
            color: white;
            margin: 10px;
        }

        main {
            background-color: white;
            width: 350px;
            margin: 50px auto;
            padding: 25px;
            border-radius: 8px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #34495e;
            color: white;
            border: none;
            cursor: pointer;
        }

        .error {
            color: red;
        }
    </style>
</head>

<body>

<header>
    <h1>Learn with Fun</h1>

    <nav>
        <a href="index.php">Home</a>
        <a href="register.php">Register</a>
        <a href="login.php">Login</a>
    </nav>
</header>

<main>
    <h2>Create Account</h2>

    <?php if ($error !== ''): ?>
        <p class="error">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="register.php">

        <label>Username:</label>
        <input type="text" name="username"
               value="<?= htmlspecialchars($username) ?>"
               placeholder="Enter username" required>

        <label>Password:</label>
        <input type="password" name="password"
               placeholder="Enter password" required>

        <button type="submit">Register</button>

    </form>

    <p>Already have an account?
        <a href="login.php">Login</a>
    </p>
</main>

</body>
</html>