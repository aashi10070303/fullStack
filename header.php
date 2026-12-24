<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'LearnHub') ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>📚 LearnHub</h1>
        <p>Your place for study materials and resources</p>
    </header>

    <nav>
        <a href="index.php#courses">Courses</a>
        <a href="index.php#beginner">Beginner</a>
        <a href="index.php#glance">At a glance</a>
        <a href="index.php#notes">Notes</a>
        <a href="index.php#practice">Practice</a>
        <a href="index.php#media">Video and Audio</a>
        <a href="add.php">Add Course</a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </nav>

    <main class="container">
