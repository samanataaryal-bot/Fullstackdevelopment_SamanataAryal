<?php

function escape($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function formatDuration($weeks) {
    return $weeks == 1 ? '1 week' : $weeks . ' weeks';
}

function verifyToken() {
    if (!hash_equals($_SESSION['token'], $_POST['token'] ?? '')) {
        http_response_code(403);
        exit('Invalid request. Please go back and try again.');
    }
}

function validateCourse($title, $description, $level, $weeks, $imageAlt) {
    $errors = [];
    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Course name is required (maximum 150 characters).';
    }
    if (mb_strlen($description) > 255) {
        $errors[] = 'Description must be 255 characters or fewer.';
    }
    if (!in_array($level, ['Beginner', 'Intermediate', 'Advanced'], true)) {
        $errors[] = 'Choose a valid level.';
    }
    if (filter_var($weeks, FILTER_VALIDATE_INT) === false || (int) $weeks < 1 || (int) $weeks > 520) {
        $errors[] = 'Duration must be a whole number from 1 to 520 weeks.';
    }
    if (mb_strlen($imageAlt) > 150) {
        $errors[] = 'Image description must be 150 characters or fewer.';
    }
    return $errors;
}

function safeUrl($url) {
    return preg_match('~^https?://~i', $url ?? '') ? $url : '';
}

function uploadImage(&$errors) {
    $file = $_FILES['file'] ?? null;

    if ($file === null || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'The upload failed. Please try again.';
        return null;
    }

    if ($file['size'] > 2 * 1024 * 1024) {
        $errors[] = 'File is too large (maximum 2 MB).';
        return null;
    }

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    if (!isset($allowed[$mime]) || @getimagesize($file['tmp_name']) === false) {
        $errors[] = 'Only valid JPG, PNG or WEBP images are allowed.';
        return null;
    }

    $name = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];

    if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/uploads/' . $name)) {
        $errors[] = 'The image could not be saved.';
        return null;
    }

    return $name;
}

function removeImage($name) {
    if ($name && preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/D', $name)) {
        $path = __DIR__ . '/uploads/' . $name;
        if (is_file($path) && !@unlink($path)) {
            error_log('Could not remove uploaded image.');
        }
    }
}
