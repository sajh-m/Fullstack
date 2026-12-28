<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$perPage = 6;  

if (isset($_GET['focus']) && !isset($_GET['page'])) {
    $focusId = filter_var($_GET['focus'], FILTER_VALIDATE_INT);
    if ($focusId !== false && $focusId > 0) {
        $stmt = $pdo->prepare('SELECT course_id FROM courses WHERE course_id = :id');
        $stmt->execute(['id' => $focusId]);
        if ($stmt->fetch()) {
            $stmt = $pdo->prepare('SELECT COUNT(*) FROM courses WHERE course_id <= :id');
            $stmt->execute(['id' => $focusId]);
            $position = (int) $stmt->fetchColumn();
            $focusPage = max(1, (int) ceil($position / $perPage));
            header('Location: courses.php?page=' . $focusPage . '#course-' . $focusId);
            exit;
        }
    }
}

// Which levels exist (only levels that have courses)
$levelNames = $pdo->query(
    'SELECT DISTINCT l.level_name
     FROM levels l INNER JOIN courses c ON c.level_id = l.level_id
     ORDER BY l.level_id'
)->fetchAll(PDO::FETCH_COLUMN);

// Search + filter + page come from the URL; they are applied in SQL, not in PHP
$search = trim($_GET['q'] ?? '');
$level  = $_GET['level'] ?? '';
if (!in_array($level, $levelNames, true)) {
    $level = '';
}
$pageNumber = max(1, (int) ($_GET['page'] ?? 1));

$where  = [];
$params = [];
if ($level !== '') {
    $where[] = 'l.level_name = :level';
    $params['level'] = $level;
}
if ($search !== '') {
    $like = '%' . addcslashes($search, '%_\\') . '%';
    $where[] = '(c.title LIKE :q1 OR c.description LIKE :q2)';
    $params['q1'] = $like;
    $params['q2'] = $like;
}
// $where holds only fixed SQL text; every user value is bound below.
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql  = ' FROM courses c INNER JOIN levels l ON c.level_id = l.level_id';

// Count with the SAME FROM, JOIN and WHERE.
$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages   = max(1, (int) ceil($totalRecords / $perPage));

// Fix an out-of-range page before working out the offset.
$pageNumber = min($pageNumber, $totalPages);
$offset = ($pageNumber - 1) * $perPage;

$sql = 'SELECT c.course_id, c.title, c.description, c.image, c.alt_text, c.link,
               c.length_weeks, c.modules, c.thumbnail_file, l.level_name'
     . $fromSql . $whereSql
     . ' ORDER BY c.course_id'
     . ' LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$courses = $stmt->fetchAll();

// Total study time of ALL matching courses (not only this page)
$sum = $pdo->prepare('SELECT COALESCE(SUM(c.length_weeks), 0)' . $fromSql . $whereSql);
$sum->execute($params);
$matchingWeeks = (int) $sum->fetchColumn();
$allWeeks      = (int) $pdo->query('SELECT COALESCE(SUM(length_weeks), 0) FROM courses')->fetchColumn();
$totalCourses  = (int) $pdo->query('SELECT COUNT(*) FROM courses')->fetchColumn();

// Page links keep the search and filter values
function pageUrl($n, $search, $level) {
    $linkParams = ['page' => $n];
    if ($search !== '') $linkParams['q'] = $search;
    if ($level !== '')  $linkParams['level'] = $level;
    return 'courses.php?' . http_build_query($linkParams);
}

$page = 'courses';
$pageTitle = 'Courses';
include __DIR__ . '/includes/header.php';
?>

  <section class="page-banner">
    <h2>All Courses</h2>
    <p>Browse every course. Search by name or filter by level.</p>
  </section>

  <div class="page-layout">
    <main>
      <section class="section">

        <form class="filter" method="get" action="courses.php">
          <label for="q">Search</label>
          <input type="search" id="q" name="q" value="<?= e($search) ?>" placeholder="e.g. CSS">

          <label for="level">Level</label>
          <select name="level" id="level">
            <option value="">All levels</option>
            <?php foreach ($levelNames as $name): ?>
              <option value="<?= e($name) ?>"<?= $level === $name ? ' selected' : '' ?>><?= e($name) ?></option>
            <?php endforeach; ?>
          </select>

          <button class="btn btn-dark" type="submit">Search</button>
          <?php if ($search !== '' || $level !== ''): ?>
            <a href="courses.php">Reset</a>
          <?php endif; ?>
          <span class="filter-count">Showing <?= count($courses) ?> of <?= $totalRecords ?> courses</span>
        </form>

        <?php if (!$courses): ?>
          <p class="empty">No records found.</p>
        <?php endif; ?>

        <div class="course-list">
          <?php foreach ($courses as $course): ?>
            <article class="course-card" id="course-<?= (int) $course['course_id'] ?>">
              <img src="<?= e(courseImage($course)) ?>" alt="<?= e($course['alt_text']) ?>">
              <div class="course-info">
                <span class="tag"><?= e($course['level_name']) ?></span>
                <h3><?= e($course['title']) ?></h3>
                <p class="course-desc"><?= e($course['description']) ?></p>
                <p class="course-meta"><?= e(formatDuration($course['length_weeks'])) ?> &middot; <?= (int) $course['modules'] ?> modules</p>
                <a class="btn btn-dark" href="<?= e($course['link']) ?>" target="_blank" rel="noopener">Start learning &rarr;</a>
                <div class="card-actions">
                  <a href="edit.php?id=<?= (int) $course['course_id'] ?>">Edit</a>
                  <a class="danger" href="delete.php?id=<?= (int) $course['course_id'] ?>">Delete</a>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>

        <?php if ($totalPages > 1): ?>
          <nav class="pagination" aria-label="Course pages">
            <?php if ($pageNumber > 1): ?>
              <a href="<?= e(pageUrl($pageNumber - 1, $search, $level)) ?>" rel="prev">&lsaquo; Prev</a>
            <?php endif; ?>
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
              <?php if ($i === $pageNumber): ?>
                <span class="current" aria-current="page"><?= $i ?></span>
              <?php else: ?>
                <a href="<?= e(pageUrl($i, $search, $level)) ?>"><?= $i ?></a>
              <?php endif; ?>
            <?php endfor; ?>
            <?php if ($pageNumber < $totalPages): ?>
              <a href="<?= e(pageUrl($pageNumber + 1, $search, $level)) ?>" rel="next">Next &rsaquo;</a>
            <?php endif; ?>
            <span class="page-info">Page <?= $pageNumber ?> of <?= $totalPages ?></span>
          </nav>
        <?php endif; ?>

      </section>
    </main>

    <aside class="sidebar">
      <section class="widget">
        <h2>Time to complete</h2>
        <?php if (!$courses): ?>
          <p>No records found.</p>
        <?php else: ?>
          <ul class="time-list">
            <?php foreach ($courses as $course): ?>
              <li>
                <a href="#course-<?= (int) $course['course_id'] ?>"><?= e($course['title']) ?></a>
                <span><?= e(formatDuration($course['length_weeks'])) ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
          <p class="total">Total: <?= e(formatDuration($matchingWeeks)) ?></p>
          <?php if ($totalPages > 1): ?>
            <p class="note">The total covers all <?= $totalRecords ?> matching courses, not only this page.</p>
          <?php endif; ?>
          <?php if ($totalRecords !== $totalCourses): ?>
            <p class="note">All courses together: <?= e(formatDuration($allWeeks)) ?>.</p>
          <?php endif; ?>
        <?php endif; ?>
      </section>
    </aside>
  </div>

<?php include __DIR__ . '/includes/footer.php'; ?>
