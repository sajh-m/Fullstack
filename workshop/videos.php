<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';
require __DIR__ . '/blade.php';

$stmt = $pdo->prepare(
    'SELECT DISTINCT c.course_id, c.title
     FROM courses c INNER JOIN video_course vc ON vc.course_id = c.course_id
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

$search  = trim($_GET['q'] ?? '');
$course  = (int) filter_var($_GET['course'] ?? '', FILTER_VALIDATE_INT);
$channel = (int) filter_var($_GET['channel'] ?? '', FILTER_VALIDATE_INT);
if (!in_array($course, array_map('intval', array_column($videoCourses, 'course_id')), true)) {
    $course = 0;
}
if (!in_array($channel, array_map('intval', array_column($videoChannels, 'channel_id')), true)) {
    $channel = 0;
}

$sql = 'SELECT v.video_id, v.title, v.youtube_id, v.length_minutes,
               c.title AS course_title, ch.channel_name
        FROM videos v
        INNER JOIN video_course vc ON v.video_id = vc.video_id
        INNER JOIN courses c ON vc.course_id = c.course_id
        INNER JOIN channels ch ON v.channel_id = ch.channel_id';
$where  = [];
$params = [];
if ($course > 0) {
    $where[] = 'vc.course_id = :course';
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

echo $blade->run('videos', [
    'page' => 'videos',
    'search' => $search,
    'course' => $course,
    'videoCourses' => $videoCourses,
    'videos' => $videos,
    'totalVideos' => $totalVideos,
    'filtered' => $filtered,
]);
