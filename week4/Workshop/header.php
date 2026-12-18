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
        <a href="add.php">Add Course</a>
    </nav>

    <main class="container">
