<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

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

        // The record is gone: remove its uploaded image too.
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

$page = 'courses';
$pageTitle = 'Delete course';
include __DIR__ . '/includes/header.php';
?>

  <section class="page-banner">
    <h2>Delete course</h2>
    <p>This cannot be undone.</p>
  </section>

  <div class="page-layout form-page">
    <main>
      <section class="section">
        <?php if ($error): ?>
          <p class="error" role="alert"><?= e($error) ?></p>
        <?php endif; ?>

        <p>Are you sure you want to delete <strong><?= e($course['title']) ?></strong>?</p>

        <form class="crud-form" method="post">
          <div class="form-actions">
            <button class="btn btn-danger" type="submit">Yes, delete</button>
            <a href="courses.php">Cancel</a>
          </div>
        </form>
      </section>
    </main>
  </div>

<?php include __DIR__ . '/includes/footer.php'; ?>
