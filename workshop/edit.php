<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: courses.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT course_id, title, description, image, link, length_weeks, modules, level_id, thumbnail_file
     FROM courses WHERE course_id = :id'
);
$stmt->execute(['id' => $id]);
$course = $stmt->fetch();
if (!$course) {
    exit('Record not found.');
}

$errors = [];
$values = [
    'title'        => $course['title'],
    'description'  => $course['description'],
    'link'         => $course['link'],
    'length_weeks' => (string) $course['length_weeks'],
    'modules'      => (string) $course['modules'],
    'level_id'     => (string) $course['level_id'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$values, $errors] = validateCourse($pdo, $_POST);

    // ----- Secure image upload (validate first, move only when everything passed) -----
    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    $thumbnailFile = null;
    $uploadedPath  = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    // 1. Validate only. Nothing is saved yet.
    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);      // the real type, not the file name
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    // 2. Move the file only when every check has passed.
    if (!$errors && $mime !== null) {
        $thumbnailFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $uploadedPath  = __DIR__ . '/uploads/' . $thumbnailFile;
        if (!move_uploaded_file($file['tmp_name'], $uploadedPath)) {
            $errors[] = 'The image could not be saved.';
            $thumbnailFile = null;
            $uploadedPath  = null;
        }
    }

    // 3. Save to the database.
    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE courses
                 SET title = :title, description = :description, link = :link,
                     length_weeks = :weeks, modules = :modules, level_id = :level,
                     thumbnail_file = COALESCE(:thumbnail, thumbnail_file)
                 WHERE course_id = :id'
            );
            $stmt->execute([
                'title'       => $values['title'],
                'description' => $values['description'],
                'link'        => $values['link'],
                'weeks'       => (int) $values['length_weeks'],
                'modules'     => (int) $values['modules'],
                'level'       => (int) $values['level_id'],
                'thumbnail'   => $thumbnailFile,       // NULL = keep the current image
                'id'          => $id,
            ]);

            // The update worked: now remove the old image, if a new one was saved.
            if ($thumbnailFile !== null && !empty($course['thumbnail_file'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($course['thumbnail_file']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }
            header('Location: courses.php?focus=' . $id);
            exit;
        } catch (PDOException $e) {
            if ($uploadedPath !== null && is_file($uploadedPath)) {
                unlink($uploadedPath);                 // remove the unused new upload
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$levels = getLevels($pdo);
$currentImage = courseImage($course);
$buttonText = 'Save changes';
$page = 'courses';
$pageTitle = 'Edit course';
include __DIR__ . '/includes/header.php';
?>

  <section class="page-banner">
    <h2>Edit course</h2>
    <p>Change the details and save. Leave the image empty to keep the current one.</p>
  </section>

  <div class="page-layout form-page">
    <main>
      <section class="section">
        <?php include __DIR__ . '/includes/course_form.php'; ?>
      </section>
    </main>
  </div>

<?php include __DIR__ . '/includes/footer.php'; ?>
