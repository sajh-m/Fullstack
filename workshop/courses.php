<?php
require_once 'includes/functions.php';
require_once 'includes/data.php';

$levels   = getLevels($courses);
$selected = $_GET["level"] ?? "All";
if (!in_array($selected, $levels, true)) {
  $selected = "All";                    
}
$shown = ($selected === "All") ? $courses : getCoursesByLevel($courses, $selected);

$shownWeeks = getTotalWeeks($shown);
$allWeeks   = getTotalWeeks($courses);

$page = "courses";
$pageTitle = "Courses";
include 'includes/header.php';
?>

  <section class="page-banner">
    <h2>All Courses</h2>
    <p>Everything you need to know about each course, with a direct link to start learning.</p>
  </section>

  <div class="page-layout">
    <main>
      <section class="section">

        <form class="filter" method="get" action="courses.php">
          <label for="level">Filter by level</label>
          <select name="level" id="level">
            <option value="All"<?= $selected === "All" ? " selected" : "" ?>>All levels</option>
            <?php foreach ($levels as $level): ?>
              <option value="<?= e($level) ?>"<?= $selected === $level ? " selected" : "" ?>><?= e($level) ?></option>
            <?php endforeach; ?>
          </select>
          <button class="btn btn-dark" type="submit">Apply</button>
          <span class="filter-count">Showing <?= count($shown) ?> of <?= count($courses) ?> courses</span>
        </form>

        <div class="course-list">
          <?php foreach ($shown as $course): ?>
            <article class="course-card" id="course-<?= e($course["id"]) ?>">
              <img src="<?= e($course["image"]) ?>" alt="<?= e($course["alt"]) ?>">
              <div class="course-info">
                <span class="tag"><?= e($course["category"]["Level"]) ?></span>
                <h3><?= e($course["title"]) ?></h3>
                <p><?= e($course["description"]) ?></p>
                <dl class="facts">
                  <div><dt>Level</dt><dd><?= e($course["category"]["Level"]) ?></dd></div>
                  <div><dt>Duration</dt><dd><?= e($course["category"]["Length"]) ?></dd></div>
                  <div><dt>Modules</dt><dd><?= e($course["category"]["Modules"]) ?></dd></div>
                </dl>
                <a class="btn btn-dark" href="<?= e($course["link"]) ?>" target="_blank" rel="noopener">Start learning &rarr;</a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>

      </section>
    </main>

    <aside class="sidebar">
      <section class="widget">
        <h2>Time to complete</h2>
        <ul class="time-list">
          <?php foreach ($shown as $course): ?>
            <li>
              <a href="#course-<?= e($course["id"]) ?>"><?= e($course["title"]) ?></a>
              <span><?= e(formatDuration((int) $course["category"]["Length"])) ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
        <p class="total">Total: <?= e(formatDuration($shownWeeks)) ?></p>
        <?php if ($selected !== "All"): ?>
          <p class="note"><?= e($selected) ?> courses only. All courses together: <?= e(formatDuration($allWeeks)) ?>.</p>
        <?php endif; ?>
      </section>
    </aside>
  </div>

<?php include 'includes/footer.php'; ?>
</body>
</html>
