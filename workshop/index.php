<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';
require __DIR__ . '/blade.php';

$stmt = $pdo->prepare(
    'SELECT * FROM (
         SELECT c.course_id, c.title, c.image, c.alt_text, c.thumbnail_file, l.level_name
         FROM courses c
         INNER JOIN levels l ON c.level_id = l.level_id
         ORDER BY c.course_id DESC
         LIMIT 5
     ) AS latest
     ORDER BY course_id'
);
$stmt->execute();
$courses = $stmt->fetchAll();

$stmt = $pdo->prepare(
    'SELECT * FROM (
         SELECT v.video_id, v.title, v.youtube_id, v.length_minutes,
                c.title AS course_title, ch.channel_name
         FROM videos v
          INNER JOIN video_course vc ON v.video_id = vc.video_id
          INNER JOIN courses c ON vc.course_id = c.course_id
          INNER JOIN channels ch ON v.channel_id = ch.channel_id
         ORDER BY v.video_id DESC
         LIMIT 5
     ) AS latest
     ORDER BY video_id'
);
$stmt->execute();
$videos = $stmt->fetchAll();

$stmt = $pdo->prepare('SELECT title, message FROM announcements ORDER BY posted_on DESC');
$stmt->execute();
$announcements = $stmt->fetchAll();

echo $blade->run('home', [
    'page' => 'home',
    'courses' => $courses,
    'videos' => $videos,
    'announcements' => $announcements,
]);
