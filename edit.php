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
$stmt = $pdo->prepare(
    'SELECT CourseID, Title, Description, ImageAlt, ImageFile, LevelID, LengthWeeks
     FROM Courses WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$levels = $pdo->query('SELECT LevelID, LevelName FROM Levels ORDER BY LevelName')->fetchAll();

// Start the form with the current values
$errors      = [];
$title       = $record['Title'];
$description = $record['Description'];
$levelInput  = (string) $record['LevelID'];
$weeksInput  = (string) $record['LengthWeeks'];
$imageAlt    = $record['ImageAlt'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $levelInput  = trim($_POST['level_id'] ?? '');
    $weeksInput  = trim($_POST['weeks'] ?? '');
    $imageAlt    = trim($_POST['image_alt'] ?? '');

    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Title is required (maximum 100 characters).';
    }
    if ($description === '' || mb_strlen($description) > 255) {
        $errors[] = 'Description is required (maximum 255 characters).';
    }
    if ($imageAlt === '' || mb_strlen($imageAlt) > 150) {
        $errors[] = 'Image description is required (maximum 150 characters).';
    }

    $weeks = filter_var($weeksInput, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 52]]);
    if ($weeks === false) {
        $errors[] = 'Length must be a whole number from 1 to 52.';
    }

    $levelId = filter_var($levelInput, FILTER_VALIDATE_INT);
    if ($levelId === false) {
        $errors[] = 'Please choose a level.';
    } else {
        $check = $pdo->prepare('SELECT COUNT(*) FROM Levels WHERE LevelID = :id');
        $check->execute(['id' => $levelId]);
        if ((int) $check->fetchColumn() === 0) {
            $errors[] = 'That level does not exist.';
        }
    }

    // Secure image upload
    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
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

    // Save to the database
    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE Courses
                 SET Title = :title,
                     Description = :description,
                     ImageAlt = :alt,
                     LevelID = :level,
                     LengthWeeks = :weeks,
                     ImageFile = COALESCE(:image, ImageFile)
                 WHERE CourseID = :id'
            );
            $stmt->execute([
                'title'       => $title,
                'description' => $description,
                'alt'         => $imageAlt,
                'level'       => $levelId,
                'weeks'       => $weeks,
                'image'       => $imageFile,  // NULL keeps the current image
                'id'          => $id,
            ]);

            // Remove the old image file after the new one is saved
            if ($imageFile !== null && !empty($record['ImageFile'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($record['ImageFile']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$pageTitle  = 'Edit Course';
$buttonText = 'Save changes';
require __DIR__ . '/header.php';
?>

        <section>
            <h2>Edit Course</h2>
            <?php require __DIR__ . '/form.php'; ?>
        </section>

<?php require __DIR__ . '/footer.php'; ?>
