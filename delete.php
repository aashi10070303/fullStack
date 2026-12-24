<?php
require 'auth_check.php';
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
        // Remove rows that have a foreign key to this course before deleting it.
        $dependencies = $pdo->prepare(
            'SELECT TABLE_NAME, COLUMN_NAME
             FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
             WHERE REFERENCED_TABLE_SCHEMA = DATABASE()
               AND REFERENCED_TABLE_NAME = :table_name
               AND REFERENCED_COLUMN_NAME = :column_name
               AND TABLE_NAME <> :excluded_table'
        );
        $dependencies->execute([
            'table_name' => 'Courses',
            'column_name' => 'CourseID',
            'excluded_table' => 'Courses',
        ]);

        $dependentKeys = [];
        foreach ($dependencies->fetchAll() as $dependency) {
            $key = $dependency['TABLE_NAME'] . "\0" . $dependency['COLUMN_NAME'];
            $dependentKeys[$key] = $dependency;
        }

        $pdo->beginTransaction();
        foreach ($dependentKeys as $dependency) {
            $table = '`' . str_replace('`', '``', $dependency['TABLE_NAME']) . '`';
            $column = '`' . str_replace('`', '``', $dependency['COLUMN_NAME']) . '`';
            $removeChildren = $pdo->prepare(
                "DELETE FROM $table WHERE $column = :course_id"
            );
            $removeChildren->execute(['course_id' => $id]);
        }

        $del = $pdo->prepare('DELETE FROM Courses WHERE CourseID = :id');
        $del->execute(['id' => $id]);
        $pdo->commit();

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
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log($e->getMessage());
        $error = 'This course and its linked resources or dates could not be deleted. Please try again.';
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

            <p>Deleting this course also deletes its linked resources and dates. Are you sure you want to delete
               <strong><?= htmlspecialchars($record['Title']) ?></strong>?</p>

            <form method="post">
                <button type="submit">Yes, delete</button>
                <a href="index.php">Cancel</a>
            </form>
        </section>

<?php require __DIR__ . '/footer.php'; ?>
