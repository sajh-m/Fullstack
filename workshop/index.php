<?php
  require_once 'functions.php';

  // Each course is its own array; "category" holds Level, Length and Modules
  $featuredCourses = [
    [
      "title" => "HTML Fundamentals",
      "description" => "Learn the structure of the web: elements, attributes, semantic tags and forms.",
      "image" => "images/html.svg",
      "alt" => "Orange illustration of HTML code brackets",
      "link" => "https://developer.mozilla.org/en-US/docs/Learn/HTML",
      "category" => ["Level" => "Beginner", "Length" => "4 weeks", "Modules" => 8]
    ],
    [
      "title" => "CSS Layouts",
      "description" => "Style pages with Flexbox, Grid, responsive design and media queries.",
      "image" => "images/css.svg",
      "alt" => "Blue and purple illustration of a page layout made of boxes",
      "link" => "https://developer.mozilla.org/en-US/docs/Learn/CSS",
      "category" => ["Level" => "Intermediate", "Length" => "5 weeks", "Modules" => 10]
    ],
    [
      "title" => "Web Foundations",
      "description" => "Understand how the internet, browsers, servers and HTTP work together.",
      "image" => "images/js.svg",
      "alt" => "Green and yellow illustration of a globe representing the web",
      "link" => "https://developer.mozilla.org/en-US/docs/Learn/Getting_started_with_the_web",
      "category" => ["Level" => "Beginner", "Length" => "3 weeks", "Modules" => 6]
    ],
    [
      "title" => "PHP Basics",
      "description" => "Write your first server-side code with variables, arrays, loops and functions.",
      "image" => "images/php.svg",
      "alt" => "Purple and pink illustration with the letters PHP",
      "link" => "https://www.php.net/manual/en/getting-started.php",
      "category" => ["Level" => "Intermediate", "Length" => "6 weeks", "Modules" => 12]
    ]
  ];

  // Function calls (functions live in functions.php)
  $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
  $courseSummaries = getCourseSummaries($featuredCourses);
  $totalWeeks      = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="LearnHub - a student learning resource platform with courses, study materials, tutorials and announcements.">
  <title>LearnHub | Student Learning Resource Platform</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- HEADER / BRANDING -->
  <header class="site-header">
    <div class="brand">
      <span class="logo" aria-hidden="true">LH</span>
      <div>
        <h1>LearnHub</h1>
        <p class="tagline">Your one-stop student learning resource platform</p>
      </div>
    </div>

    <!-- NAVIGATION (Flexbox) -->
    <nav class="main-nav" aria-label="Main navigation">
      <ul>
        <li><a href="#home">Home</a></li>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#beginner">Beginner</a></li>
        <li><a href="#materials">Study Materials</a></li>
        <li><a href="#media">Multimedia</a></li>
        <li><a href="#announcements">Announcements</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <!-- HERO -->
  <section class="hero" id="home">
    <div class="hero-text">
      <h2>Learn smarter, not harder.</h2>
      <p>Access courses, tutorials, study guides and multimedia lessons designed to help every student succeed. Start exploring today.</p>
      <a class="btn" href="#courses">Browse Courses</a>
      <a class="btn btn-outline" href="#media">Watch &amp; Listen</a>
    </div>
    <figure class="hero-figure">
      <img src="images/hero.svg" alt="An open book illustration with the slogan Learn, Build, Grow">
      <figcaption>Learning begins with curiosity &ndash; open a book, open your mind.</figcaption>
    </figure>
  </section>

  <!-- MAIN LAYOUT (Grid: content + sidebar) -->
  <div class="page-layout">

    <main>

      <!-- COURSES -->
      <section id="courses" class="section">
        <h2>Featured Courses</h2>
        <p>Pick a course below and begin your learning journey. All courses are free for enrolled students.</p>

        <div class="card-grid">
        <?php foreach ($featuredCourses as $course): ?>
          <article class="card">
            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
            <div class="card-body">
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <ul>
                <li>Level: <?= $course["category"]["Level"] ?></li>
                <li>Duration: <?= $course["category"]["Length"] ?></li>
                <li>Modules: <?= $course["category"]["Modules"] ?></li>
              </ul>
              <a href="<?= $course["link"] ?>" target="_blank" rel="noopener">Start learning &rarr;</a>
            </div>
          </article>
        <?php endforeach; ?>
        </div>
      </section>

      <!-- BEGINNER COURSES (array_filter via getCoursesByLevel) -->
      <section id="beginner" class="section">
        <h2>Beginner Courses</h2>
        <p>New to web development? Start with these beginner-friendly courses.</p>

        <div class="card-grid">
        <?php foreach ($beginnerCourses as $course): ?>
          <article class="card">
            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
            <div class="card-body">
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <ul>
                <li>Level: <?= $course["category"]["Level"] ?></li>
                <li>Duration: <?= $course["category"]["Length"] ?></li>
                <li>Modules: <?= $course["category"]["Modules"] ?></li>
              </ul>
              <a href="<?= $course["link"] ?>" target="_blank" rel="noopener">Start learning &rarr;</a>
            </div>
          </article>
        <?php endforeach; ?>
        </div>
      </section>

      <!-- COURSE AT A GLANCE (array_map via getCourseSummaries) + TOTAL (array_reduce) -->
      <section id="glance" class="section">
        <h2>Course at a Glance</h2>
        <ul class="glance-list">
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?= $summary ?></li>
          <?php endforeach; ?>
        </ul>
        <p class="total">Total study time: <?= formatDuration($totalWeeks) ?></p>
      </section>

      <!-- STUDY MATERIALS -->
      <section id="materials" class="section">
        <h2>Study Materials</h2>
        <p>Organised resources to help you revise and practise.</p>

        <div class="materials-grid">
          <article class="material wide">
            <figure>
              <img src="images/library.svg" alt="Illustration of colourful books standing on a shelf">
              <figcaption>Figure 1: The LearnHub digital library holds notes, e-books and past papers.</figcaption>
            </figure>
            <div>
              <h3>Digital Library</h3>
              <p>Browse our growing collection of lecture notes, e-books and past exam papers. Use the checklist below to plan your revision.</p>
              <ol>
                <li>Download the weekly lecture notes</li>
                <li>Complete the practice exercises</li>
                <li>Attempt a past paper under timed conditions</li>
                <li>Review feedback and revise weak topics</li>
              </ol>
            </div>
          </article>

          <article class="material">
            <h3>Lecture Notes</h3>
            <ul>
              <li><a href="#materials">Week 1 &ndash; Introduction to HTML</a></li>
              <li><a href="#materials">Week 2 &ndash; Styling with CSS</a></li>
              <li><a href="#materials">Week 3 &ndash; Flexbox &amp; Grid</a></li>
            </ul>
          </article>

          <article class="material">
            <h3>Tutorials</h3>
            <ul>
              <li><a href="https://developer.mozilla.org/en-US/docs/Web/HTML/Element" target="_blank" rel="noopener">HTML element reference</a></li>
              <li><a href="https://css-tricks.com/snippets/css/a-guide-to-flexbox/" target="_blank" rel="noopener">A guide to Flexbox</a></li>
              <li><a href="https://css-tricks.com/snippets/css/complete-guide-grid/" target="_blank" rel="noopener">A guide to CSS Grid</a></li>
            </ul>
          </article>

          <article class="material">
            <h3>Quick Reference</h3>
            <dl>
              <dt>Semantic HTML</dt>
              <dd>Tags that describe their meaning, like <code>nav</code> and <code>main</code>.</dd>
              <dt>Flexbox</dt>
              <dd>One-dimensional layout for rows or columns.</dd>
              <dt>Grid</dt>
              <dd>Two-dimensional layout for rows and columns.</dd>
            </dl>
          </article>
        </div>
      </section>

      <!-- MULTIMEDIA -->
      <section id="media" class="section">
        <h2>Multimedia Lessons</h2>
        <p>Prefer to watch or listen? Try our video and audio resources.</p>

        <div class="media-flex">
          <article class="media-item">
            <h3>Video: Welcome to LearnHub</h3>
            <video controls preload="metadata" poster="images/video-poster.jpg" width="640" height="360">
              <source src="media/intro-video.mp4" type="video/mp4">
              Your browser does not support the video element.
            </video>
            <p class="caption">A short introduction to the platform and how to get started.</p>
          </article>

          <article class="media-item">
            <h3>Audio: Study Tips Podcast</h3>
            <img class="audio-img" src="images/campus.svg" alt="Illustration of two students representing the student community">
            <audio controls preload="metadata">
              <source src="media/study-podcast-intro.mp3" type="audio/mpeg">
              Your browser does not support the audio element.
            </audio>
            <p class="caption">Listen to our podcast intro for weekly study tips from fellow students.</p>
          </article>
        </div>
      </section>

    </main>

    <!-- SIDEBAR -->
    <aside class="sidebar" id="announcements">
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
          <p>Submit your Week 1 workshop before Friday.</p>
        </article>
      </section>

      <section class="widget">
        <h2>Quick Links</h2>
        <ul>
          <li><a href="https://developer.mozilla.org/" target="_blank" rel="noopener">MDN Web Docs</a></li>
          <li><a href="https://www.w3schools.com/" target="_blank" rel="noopener">W3Schools</a></li>
          <li><a href="https://validator.w3.org/" target="_blank" rel="noopener">HTML Validator</a></li>
          <li><a href="https://github.com/" target="_blank" rel="noopener">GitHub</a></li>
        </ul>
      </section>

      <section class="widget">
        <h2>Study Tip</h2>
        <p>Study in short, focused sessions of 25 minutes with 5-minute breaks. Consistency beats cramming!</p>
      </section>
    </aside>

  </div>

  <!-- FOOTER (Grid) -->
  <footer class="site-footer" id="contact">
    <section>
      <h2>LearnHub</h2>
      <p>Helping students learn, build and grow since 2026.</p>
    </section>
    <section>
      <h2>Explore</h2>
      <ul>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#materials">Study Materials</a></li>
        <li><a href="#media">Multimedia</a></li>
      </ul>
    </section>
    <section>
      <h2>Contact</h2>
      <p>Email: <a href="mailto:support@learnhub.example">support@learnhub.example</a></p>
      <p>Kathmandu, Nepal</p>
    </section>
    <p class="copyright">&copy; 2026 LearnHub. Built for 5CS045 Full Stack Web Development &ndash; Week 2 Workshop.</p>
  </footer>

</body>
</html>
