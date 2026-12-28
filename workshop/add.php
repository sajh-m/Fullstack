<?php
require __DIR__ . '/auth_check.php'; 
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$errors = [];
$values = ['title' => '', 'description' => '', 'link' => '', 'length_weeks' => '', 'modules' => '', 'level_id' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$values, $errors] = validateCourse($pdo, $_POST);

    $maxSize = 2 * 1024 * 1024; 
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    $thumbnailFile = null;
    $uploadedPath  = null;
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
        $thumbnailFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $uploadedPath  = __DIR__ . '/uploads/' . $thumbnailFile;
        if (!move_uploaded_file($file['tmp_name'], $uploadedPath)) {
            $errors[] = 'The image could not be saved.';
            $thumbnailFile = null;
            $uploadedPath  = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO courses (title, description, image, alt_text, link, length_weeks, modules, level_id, thumbnail_file)
                 VALUES (:title, :description, :image, :alt, :link, :weeks, :modules, :level, :thumbnail)'
            );
            $stmt->execute([
                'title'       => $values['title'],
                'description' => $values['description'],
                'image'       => 'images/placeholder.svg',
                'alt'         => $values['title'],
                'link'        => $values['link'],
                'weeks'       => (int) $values['length_weeks'],
                'modules'     => (int) $values['modules'],
                'level'       => (int) $values['level_id'],
                'thumbnail'   => $thumbnailFile,      
            ]);
            $newId = (int) $pdo->lastInsertId();
            header('Location: courses.php?focus=' . $newId);  
            exit;
        } catch (PDOException $e) {
            if ($uploadedPath !== null && is_file($uploadedPath)) {
                unlink($uploadedPath);               
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$levels = getLevels($pdo);
$buttonText = 'Add course';
$page = 'add';
$pageTitle = 'Add course';
include __DIR__ . '/header.php';
?>

  <section class="page-banner">
    <h2>Add a course</h2>
    <p>Fill in the details below. Fields and the image are checked on the server before saving.</p>
  </section>

  <div class="page-layout form-page">
    <main>
      <section class="section">
        <?php include __DIR__ . '/course_form.php'; ?>
      </section>
    </main>
  </div>

<?php include __DIR__ . '/footer.php'; ?>
