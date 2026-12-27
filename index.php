
<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';

// Get all courses from the database
$stmt = $pdo->prepare(
    'SELECT CourseID, CourseName, CourseDescription
     FROM Course
     ORDER BY CourseID DESC'
);

$stmt->execute();
$courses = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learn with Fun</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>Learn with Fun</h1>
        <p>Your platform for learning new skills</p>

        <nav>
            <a href="index.php">Home</a>
            <a href="register.php">Register</a>
            <a href="login.php">Login</a>

            <?php if (isset($_SESSION['user_id'])): ?>
                <span>
                    Welcome, <?= htmlspecialchars($_SESSION['username']) ?>
                </span>
                <a href="logout.php">Logout</a>
            <?php endif; ?>
        </nav>
    </header>

    <main>

        <section id="featured">

            <h2>Available Courses</h2>

            <div class="cards">

                <?php if (empty($courses)): ?>

                    <p>No courses found.</p>

                <?php else: ?>

                    <?php foreach ($courses as $course): ?>

                        <article class="card">

                            <h3>
                                <?= htmlspecialchars($course['CourseName']) ?>
                            </h3>

                            <p>
                                <?= htmlspecialchars(
                                    $course['CourseDescription'] ?? ''
                                ) ?>
                            </p>

                        </article>

                    <?php endforeach; ?>

                <?php endif; ?>

            </div>

        </section>

    </main>

    <footer>
        <p>&copy; 2026 Learn with Fun. All rights reserved.</p>
    </footer>

</body>
</html>
