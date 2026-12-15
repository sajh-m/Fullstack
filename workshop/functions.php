<?php

function e($text) {
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

function formatDuration($weeks) {
    $weeks = (int) $weeks;
    return $weeks === 1 ? '1 week' : $weeks . ' weeks';
}

function formatMinutes($minutes) {
    $minutes = (int) $minutes;
    if ($minutes < 60) return $minutes . ' min';
    return intdiv($minutes, 60) . 'h ' . str_pad((string) ($minutes % 60), 2, '0', STR_PAD_LEFT) . 'm';
}

function courseImage($row) {
    if (!empty($row['thumbnail_file'])) return 'uploads/' . rawurlencode($row['thumbnail_file']);
    if (!empty($row['image']))          return $row['image'];
    return 'images/placeholder.svg';
}

function getLevels($pdo) {
    return $pdo->query('SELECT level_id, level_name FROM levels ORDER BY level_id')->fetchAll();
}

function validateCourse($pdo, $input) {
    $errors = [];
    $values = [
        'title'        => trim($input['title'] ?? ''),
        'description'  => trim($input['description'] ?? ''),
        'link'         => trim($input['link'] ?? ''),
        'length_weeks' => trim($input['length_weeks'] ?? ''),
        'modules'      => trim($input['modules'] ?? ''),
        'level_id'     => trim($input['level_id'] ?? ''),
    ];

    if ($values['title'] === '' || mb_strlen($values['title']) > 100) {
        $errors[] = 'Title is required and must be 100 characters or fewer.';
    }
    if ($values['description'] === '' || mb_strlen($values['description']) > 255) {
        $errors[] = 'Description is required and must be 255 characters or fewer.';
    }
    if ($values['link'] === '' || mb_strlen($values['link']) > 255
        || !filter_var($values['link'], FILTER_VALIDATE_URL)
        || !preg_match('#^https?://#i', $values['link'])) {
        $errors[] = 'Link must be a full web address starting with http:// or https:// (255 characters or fewer).';
    }

    $weeks = filter_var($values['length_weeks'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 52]]);
    if ($weeks === false) $errors[] = 'Length must be a whole number of weeks from 1 to 52.';

    $modules = filter_var($values['modules'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 100]]);
    if ($modules === false) $errors[] = 'Modules must be a whole number from 1 to 100.';

    $levelId = filter_var($values['level_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($levelId === false) {
        $errors[] = 'Please choose a valid level.';
    } else {
        $check = $pdo->prepare('SELECT COUNT(*) FROM levels WHERE level_id = :id');
        $check->execute(['id' => $levelId]);
        if (!$check->fetchColumn()) $errors[] = 'Please choose an existing level.';
    }

    return [$values, $errors];
}
