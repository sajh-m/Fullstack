<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';
require __DIR__ . '/blade.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: courses.php');
    exit;
}

$stmt = $pdo->prepare('SELECT course_id, title, thumbnail_file FROM courses WHERE course_id = :id');
$stmt->execute(['id' => $id]);
$course = $stmt->fetch();
if (!$course) {
    exit('Record not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM courses WHERE course_id = :id');
        $del->execute(['id' => $id]);

        if (!empty($course['thumbnail_file'])) {
            $path = __DIR__ . '/uploads/' . basename($course['thumbnail_file']);
            if (is_file($path)) {
                unlink($path);
            }
        }
        header('Location: courses.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This course could not be deleted. It may still be in use by videos or announcements.';
    }
}

echo $blade->run('delete', [
    'page' => 'courses',
    'course' => $course,
    'error' => $error,
]);
