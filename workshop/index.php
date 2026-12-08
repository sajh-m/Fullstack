<?php
require_once 'includes/functions.php';
require_once 'includes/data.php';

$page = "home";
$pageTitle = "Home";
include 'includes/header.php';
?>

  <section class="hero" id="home">
    <div class="hero-text">
      <h2>Learn <span class="hl">smarter</span>, not harder.</h2>
      <p>Courses, video lessons and study resources designed to help every student succeed. Pick a course and start today.</p>
      <a class="btn" href="courses.php">Browse Courses</a>
      <a class="btn btn-outline" href="#multimedia">Watch &amp; Learn</a>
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
        </div>
        <p>Scroll or swipe sideways. Click a course to see everything about it.</p>

        <div class="slider-track" tabindex="0" aria-label="Course slider">
          <?php foreach ($courses as $course): ?>
            <a class="slide" href="courses.php#course-<?= e($course["id"]) ?>">
              <img src="<?= e($course["image"]) ?>" alt="<?= e($course["alt"]) ?>">
              <div class="slide-body">
                <span class="tag"><?= e($course["category"]["Level"]) ?></span>
                <h3><?= e($course["title"]) ?></h3>
                <span class="slide-cta">View course &rarr;</span>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="multimedia" class="section">
        <h2>Multimedia</h2>
        <p>Free video resources for the courses we offer. Each video is hosted on YouTube.</p>

        <div class="video-grid">
          <?php foreach ($videos as $video): ?>
            <?php $course = findCourse($courses, $video["course_id"]); ?>
            <article class="media-item">
              <span class="tag"><?= e($course["title"]) ?></span>
              <h3><?= e($video["title"]) ?></h3>
              <div class="yt">
                <iframe src="https://www.youtube-nocookie.com/embed/<?= e($video["youtube_id"]) ?>"
                        title="<?= e($video["title"]) ?>" loading="lazy"
                        allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
              </div>
              <p class="caption"><?= e($video["channel"]) ?> &middot; <?= e($video["length"]) ?> &middot;
                <a href="https://www.youtube.com/watch?v=<?= e($video["youtube_id"]) ?>" target="_blank" rel="noopener">Watch on YouTube</a></p>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

    </main>

    <aside class="sidebar">
      <section class="widget">
        <h2>Announcements</h2>
        <article>
          <h3>Mid-term Revision Week</h3>
          <p>Extra help sessions run next week in the library.</p>
        </article>
        <article>
          <h3>New Course Added</h3>
          <p>CSS Layouts is now open for enrolment.</p>
        </article>
        <article>
          <h3>Workshop Deadline</h3>
          <p>Submit your workshop before Friday.</p>
        </article>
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
        <p>Short study-tip episodes for students. Episode 1 uses an AI-generated voice.</p>
         <p class="audio-label">Audio only version</p>
        <audio controls preload="metadata">
          <source src="media/techpool-podcast.mp3" type="audio/mpeg">
          Your browser does not support the audio element.
        </audio>
        <figure>
          <figcaption>Episode 1: Three habits for learning web development (about 40 seconds).</figcaption>
        </figure>
       
        <ul class="roadmap">
          <li>Completely AI</li>
          <li>No Human</li>
          <li>Full episode to be made</li>
        </ul>
      </article>
    </div>
  </section>


<?php include 'includes/footer.php'; ?>
</body>
</html>
