<?php
require __DIR__ . '/connect.php';

// Get the id from the URL
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

// Load the record
$stmt = $pdo->prepare('SELECT CourseID, Title, ImageFile FROM Courses WHERE CourseID = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$error = '';

// Delete only when the form is sent with POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM Courses WHERE CourseID = :id');
        $del->execute(['id' => $id]);

        // Remove the image file after the DELETE
        if (!empty($record['ImageFile'])) {
            $path = __DIR__ . '/uploads/' . basename($record['ImageFile']);
            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        // A course that still has resources or dates cannot be deleted (foreign key)
        $error = 'This record could not be deleted. Delete its resources and dates first.';
    }
}

$pageTitle = 'Delete Course';
require __DIR__ . '/header.php';
?>

        <section>
            <h2>Delete Course</h2>

            <?php if ($error): ?>
                <p class="error"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <p>Are you sure you want to delete
               <strong><?= htmlspecialchars($record['Title']) ?></strong>?</p>

            <form method="post">
                <button type="submit">Yes, delete</button>
                <a href="index.php">Cancel</a>
            </form>
        </section>

<?php require __DIR__ . '/footer.php'; ?>
