<?php
// The form used by add.php and edit.php.
// Variables needed: $errors, $title, $description, $levelInput, $weeksInput,
// $imageAlt, $levels, $buttonText. (edit.php also has $record.)
?>
<?php if ($errors): ?>
    <ul class="errors">
        <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
    <label for="title">Title</label>
    <input type="text" id="title" name="title"
           value="<?= htmlspecialchars($title) ?>">

    <label for="description">Description</label>
    <textarea id="description" name="description" rows="3"><?= htmlspecialchars($description) ?></textarea>

    <label for="level_id">Level</label>
    <select id="level_id" name="level_id">
        <option value="">Choose a level</option>
        <?php foreach ($levels as $level): ?>
            <option value="<?= (int) $level['LevelID'] ?>"
                <?= (string) $levelInput === (string) $level['LevelID'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($level['LevelName']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="weeks">Length (weeks, 1 to 52)</label>
    <input type="number" id="weeks" name="weeks"
           value="<?= htmlspecialchars($weeksInput) ?>">

    <label for="image_alt">Image description (alt text)</label>
    <input type="text" id="image_alt" name="image_alt"
           value="<?= htmlspecialchars($imageAlt) ?>">

    <?php if (isset($record) && !empty($record['ImageFile'])): ?>
        <p>Current image:</p>
        <img class="preview" src="uploads/<?= rawurlencode($record['ImageFile']) ?>"
             alt="<?= htmlspecialchars($record['ImageAlt']) ?>">
    <?php endif; ?>

    <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
    <input type="file" id="file" name="file"
           accept="image/jpeg,image/png,image/webp">

    <button type="submit"><?= htmlspecialchars($buttonText) ?></button>
    <a href="index.php">Cancel</a>
</form>
