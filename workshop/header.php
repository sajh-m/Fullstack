<?php
if (session_status() === PHP_SESSION_NONE) {
    require __DIR__ . '/session_config.php';
}
$loggedIn = isset($_SESSION['user_id']);

$page = $page ?? 'home';
$pageTitle = $pageTitle ?? 'TechPool';
function navCurrent($name, $page) { return $name === $page ? ' aria-current="page"' : ''; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="TechPool - a student learning resource platform with courses and video resources.">
  <link rel="icon" type="image/svg+xml" href="images/favicon.svg">
  <title><?= e($pageTitle) ?> | TechPool</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <header class="site-header">
    <a class="brand" href="index.php">
      <img class="logo" src="images/logo.svg" alt="TechPool logo">
      <span>
        <span class="brand-name">TechPool</span>
        <span class="tagline">// student learning resource platform</span>
      </span>
    </a>

    <nav class="main-nav" aria-label="Main navigation">
      <ul>
        <li><a href="index.php"<?= navCurrent('home', $page) ?>>Home</a></li>
        <li><a href="courses.php"<?= navCurrent('courses', $page) ?>>Courses</a></li>
        <li><a href="videos.php"<?= navCurrent('videos', $page) ?>>Video Resources</a></li>
        <li><a href="#contact">Contact</a></li>
<?php if ($loggedIn): ?>
        <li class="nav-add"><a href="add.php"<?= navCurrent('add', $page) ?>>+ Add course</a></li>
        <li class="nav-auth"><a href="logout.php">Logout (<?= e($_SESSION['username'] ?? '') ?>)</a></li>
<?php else: ?>
        <li class="nav-auth"><a href="login.php"<?= navCurrent('login', $page) ?>>Login</a></li>
        <li class="nav-add"><a href="register.php"<?= navCurrent('register', $page) ?>>Register</a></li>
<?php endif; ?>
      </ul>
    </nav>
  </header>
