<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

// Filter options (only courses/channels that have videos)
$stmt = $pdo->prepare(
    'SELECT DISTINCT c.course_id, c.title
     FROM courses c INNER JOIN videos v ON v.course_id = c.course_id
     ORDER BY c.title'
);
$stmt->execute();
$videoCourses = $stmt->fetchAll();

$stmt = $pdo->prepare(
    'SELECT DISTINCT ch.channel_id, ch.channel_name
     FROM channels ch INNER JOIN videos v ON v.channel_id = ch.channel_id
     ORDER BY ch.channel_name'
);
$stmt->execute();
$videoChannels = $stmt->fetchAll();

// Filters come from the URL (?q=...&course=...&channel=...) and are applied in SQL
$search  = trim($_GET['q'] ?? '');
$course  = (int) filter_var($_GET['course'] ?? '', FILTER_VALIDATE_INT);
$channel = (int) filter_var($_GET['channel'] ?? '', FILTER_VALIDATE_INT);
if (!in_array($course, array_map('intval', array_column($videoCourses, 'course_id')), true)) {
    $course = 0;      // ignore anything that is not a real course
}
if (!in_array($channel, array_map('intval', array_column($videoChannels, 'channel_id')), true)) {
    $channel = 0;
}

$sql = 'SELECT v.video_id, v.title, v.youtube_id, v.length_minutes,
               c.title AS course_title, ch.channel_name
        FROM videos v
        INNER JOIN courses c   ON v.course_id  = c.course_id
        INNER JOIN channels ch ON v.channel_id = ch.channel_id';
$where  = [];
$params = [];
if ($course > 0) {
    $where[] = 'v.course_id = :course';
    $params['course'] = $course;
}
if ($channel > 0) {
    $where[] = 'v.channel_id = :channel';
    $params['channel'] = $channel;
}
if ($search !== '') {
    $where[] = 'v.title LIKE :q';
    $params['q'] = '%' . addcslashes($search, '%_\\') . '%';
}
if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY c.course_id, v.video_id';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$videos = $stmt->fetchAll();

$totalVideos = (int) $pdo->query('SELECT COUNT(*) FROM videos')->fetchColumn();
$filtered = ($search !== '' || $course > 0 || $channel > 0);

$page = 'videos';
$pageTitle = 'Video Resources';
include __DIR__ . '/includes/header.php';
?>

  <section class="page-banner">
    <h2>Video Resources</h2>
    <p>Every video linked to our courses. Search, or filter by course and channel. Videos open on YouTube.</p>
  </section>

  <div class="page-layout full">
    <main>
      <section class="section">

        <form class="filter" method="get" action="videos.php">
          <label for="q">Search</label>
          <input type="search" id="q" name="q" value="<?= e($search) ?>" placeholder="e.g. flexbox">

          <label for="course">Course</label>
          <select id="course" name="course">
            <option value="">All courses</option>
            <?php foreach ($videoCourses as $c): ?>
              <option value="<?= (int) $c['course_id'] ?>"<?= $course === (int) $c['course_id'] ? ' selected' : '' ?>><?= e($c['title']) ?></option>
            <?php endforeach; ?>
          </select>

          <label for="channel">Channel</label>
          <select id="channel" name="channel">
            <option value="">All channels</option>
            <?php foreach ($videoChannels as $ch): ?>
              <option value="<?= (int) $ch['channel_id'] ?>"<?= $channel === (int) $ch['channel_id'] ? ' selected' : '' ?>><?= e($ch['channel_name']) ?></option>
            <?php endforeach; ?>
          </select>

          <button class="btn btn-dark" type="submit">Apply</button>
          <?php if ($filtered): ?>
            <a href="videos.php">Clear</a>
          <?php endif; ?>
          <span class="filter-count">Showing <?= count($videos) ?> of <?= $totalVideos ?> videos</span>
        </form>

        <?php if (!$videos): ?>
          <p class="empty">No records found.</p>
        <?php endif; ?>

        <div class="video-list">
          <?php foreach ($videos as $video): ?>
            <a class="video-card" href="https://www.youtube.com/watch?v=<?= e($video['youtube_id']) ?>" target="_blank" rel="noopener">
              <span class="thumb">
                <img src="https://img.youtube.com/vi/<?= e($video['youtube_id']) ?>/hqdefault.jpg" alt="" loading="lazy">
                <span class="play" aria-hidden="true"></span>
                <span class="duration"><?= e(formatMinutes($video['length_minutes'])) ?></span>
              </span>
              <span class="video-body">
                <span class="tag"><?= e($video['course_title']) ?></span>
                <h3><?= e($video['title']) ?></h3>
                <span class="video-meta"><?= e($video['channel_name']) ?> &middot; <strong>Watch on YouTube &nearr;</strong></span>
              </span>
            </a>
          <?php endforeach; ?>
        </div>

      </section>
    </main>
  </div>

<?php include __DIR__ . '/includes/footer.php'; ?>
