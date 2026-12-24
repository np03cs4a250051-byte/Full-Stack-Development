<?php
// Shared form for add.php and edit.php.
// Needs: $values, $errors, $levels, $buttonText. Optional: $currentImage.
?>
<?php if ($errors): ?>
  <ul class="errors">
    <?php foreach ($errors as $error): ?>
      <li><?= e($error) ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="course-form">

  <label for="name">Course name</label>
  <input type="text" id="name" name="name" maxlength="100"
         value="<?= e($values['name']) ?>">

  <label for="description">Description</label>
  <textarea id="description" name="description" rows="3"
            maxlength="255"><?= e($values['description']) ?></textarea>

  <label for="weeks">Duration (weeks)</label>
  <input type="number" id="weeks" name="weeks" min="1" max="52"
         value="<?= e($values['weeks']) ?>">

  <label for="level">Level</label>
  <select id="level" name="level">
    <option value="">-- Choose a level --</option>
    <?php foreach ($levels as $level): ?>
      <option value="<?= (int) $level['LevelID'] ?>"
        <?= (string) $values['level'] === (string) $level['LevelID'] ? 'selected' : '' ?>>
        <?= e($level['LevelName']) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <?php if (!empty($currentImage)): ?>
    <p>Current image:</p>
    <img src="uploads/<?= rawurlencode($currentImage) ?>" alt="" class="current-image">
  <?php endif; ?>

  <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
  <input type="file" id="file" name="file"
         accept="image/jpeg,image/png,image/webp">

  <button type="submit"><?= e($buttonText) ?></button>
  <a href="index.php">Cancel</a>
</form>
