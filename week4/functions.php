<?php

function formatDuration($weeks) {
  return (int) $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// Short helper to escape every printed value
function e($text) {
  return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

// Validate the course form (used by add.php and edit.php).
// Returns [values, errors]. $levels is the list of Level rows from the database.
function validateCourse(array $input, array $levels): array {
  $errors = [];

  $values = [
    'name'        => trim($input['name'] ?? ''),
    'description' => trim($input['description'] ?? ''),
    'weeks'       => trim($input['weeks'] ?? ''),
    'level'       => trim($input['level'] ?? ''),
  ];

  // CourseName is VARCHAR(100)
  if ($values['name'] === '' || mb_strlen($values['name']) > 100) {
    $errors[] = 'Course name is required and must be 100 characters or fewer.';
  }

  // Description is VARCHAR(255)
  if ($values['description'] === '' || mb_strlen($values['description']) > 255) {
    $errors[] = 'Description is required and must be 255 characters or fewer.';
  }

  // DurationWeeks is a whole number
  $weeks = filter_var($values['weeks'], FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => 52],
  ]);
  if ($weeks === false) {
    $errors[] = 'Duration must be a whole number of weeks between 1 and 52.';
  }

  // LevelID must be an existing record in the Level table
  $levelId  = filter_var($values['level'], FILTER_VALIDATE_INT);
  $validIds = array_map('intval', array_column($levels, 'LevelID'));
  if ($levelId === false || !in_array($levelId, $validIds, true)) {
    $errors[] = 'Please choose a valid level.';
  }

  return [$values, $errors];
}
