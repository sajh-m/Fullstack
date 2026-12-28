<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$stmt = $pdo->prepare(
    'SELECT * FROM (
         SELECT c.course_id, c.title, c.image, c.alt_text, c.thumbnail_file, l.level_name
         FROM courses c
         INNER JOIN levels l ON c.level_id = l.level_id
         ORDER BY c.course_id DESC
         LIMIT 10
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
    LIMIT 10
) AS latest
ORDER BY video_id'
);
$stmt->execute();
$videos = $stmt->fetchAll();

$stmt = $pdo->prepare('SELECT title, message FROM announcements ORDER BY posted_on DESC');
$stmt->execute();
$announcements = $stmt->fetchAll();

$page = 'home';
$pageTitle = 'Home';
include __DIR__ . '/includes/header.php';
?>

  <section class="hero" id="home">
    <div class="hero-text">
      <h2>Learn <span class="hl">smarter</span>, not harder.</h2>
      <p>Courses, video lessons and study resources designed to help every student succeed. Pick a course and start today.</p>
      <a class="btn" href="courses.php">Browse Courses</a>
      <a class="btn btn-outline" href="videos.php">Watch &amp; Learn</a>
    </div>
    <figure class="hero-figure">
      <img src="images/hero.svg" alt="An open book illustration with the slogan learn, build, grow">
      <figcaption>Learning begins with curiosity: open a book, open your mind.</figcaption>
    </figure>
  </section>

  <div class="page-layout">
    <main>

      <section id="courses" class="section">
        <div class="section-head">
          <h2>Featured Courses</h2>
          <a class="btn btn-dark" href="courses.php">Courses &rarr;</a>
        </div>
        <p>Scroll or swipe sideways. Click a course to see everything about it.</p>

        <?php if (!$courses): ?>
          <p>No records found.</p>
        <?php endif; ?>

        <div class="slider-track" tabindex="0" aria-label="Course slider">
          <?php foreach ($courses as $course): ?>
            <a class="slide" href="courses.php?focus=<?= (int) $course['course_id'] ?>">
              <img src="<?= e(courseImage($course)) ?>" alt="<?= e($course['alt_text']) ?>">
              <div class="slide-body">
                <span class="tag"><?= e($course['level_name']) ?></span>
                <h3><?= e($course['title']) ?></h3>
                <span class="slide-cta">View course &rarr;</span>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="video-resources" class="section">
        <div class="section-head">
          <h2>Video Resources</h2>
          <a class="btn btn-dark" href="videos.php">Video Resources &rarr;</a>
        </div>
        <p>Scroll or swipe sideways. Click a video to watch it on YouTube.</p>

        <?php if (!$videos): ?>
          <p>No records found.</p>
        <?php endif; ?>

        <div class="slider-track" tabindex="0" aria-label="Video slider">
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

    <aside class="sidebar">
      <section class="widget">
        <h2>Announcements</h2>
        <?php if (!$announcements): ?>
          <p>No records found.</p>
        <?php endif; ?>
        <?php foreach ($announcements as $note): ?>
          <article>
            <h3><?= e($note['title']) ?></h3>
            <p><?= e($note['message']) ?></p>
          </article>
        <?php endforeach; ?>
      </section>

      <section class="widget">
        <h2>Quick Links</h2>
        <ul>
          <li><a href="https://developer.mozilla.org/" target="_blank" rel="noopener">MDN Web Docs</a></li>
          <li><a href="https://www.w3schools.com/" target="_blank" rel="noopener">W3Schools</a></li>
          <li><a href="https://validator.w3.org/" target="_blank" rel="noopener">HTML Validator</a></li>
        </ul>
      </section>
    </aside>
  </div>

  <!-- THANK YOU + ONGOING PROJECT (place just before the footer include) -->
  <section class="finale" id="thanks">
    <div class="finale-head">
      <h2>Thank you for visiting</h2>
      <p>We are glad you stopped by TechPool. Here is a short thank-you, and a look at what we are building next.</p>
    </div>

    <div class="finale-grid">
      <article class="finale-card">
        <h3>A thank-you from TechPool</h3>
        <figure>
          <video controls preload="metadata" poster="images/poster-thank-you-techpool.jpg" width="960" height="540">
            <source src="media/thank-you-techpool.mp4" type="video/mp4">
            Your browser does not support the video element.
          </video>
          <figcaption>A 10-second thank-you with a jingle. Keep learning, keep building.</figcaption>
        </figure>
      </article>

      <article class="finale-card">
        <span class="status">In progress</span>
        <h3>Ongoing project: TechPool AI Podcast</h3>
        <p>Short study-tip episodes for students. Episode 1 uses an AI-generated voice over original music, so it is copyright free.</p>
        <figure>
          <video controls preload="metadata" poster="images/poster-techpool-podcast.jpg" width="960" height="540">
            <source src="media/techpool-podcast.mp4" type="video/mp4">
            Your browser does not support the video element.
          </video>
          <figcaption>Episode 1: Three habits for learning web development (about 40 seconds).</figcaption>
        </figure>
        <p class="audio-label">Audio only version</p>
        <audio controls preload="metadata">
          <source src="media/techpool-podcast.mp3" type="audio/mpeg">
          Your browser does not support the audio element.
        </audio>
        <ul class="roadmap">
          <li>Episode 1: published</li>
          <li>Episode 2: script in progress</li>
          <li>Next: record with a real voice</li>
        </ul>
      </article>
    </div>
  </section>

<?php include __DIR__ . '/includes/footer.php'; ?>
