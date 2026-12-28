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
        <li><a href="index.php" @if ($page === 'home') aria-current="page" @endif>Home</a></li>
        <li><a href="courses.php" @if ($page === 'courses') aria-current="page" @endif>Courses</a></li>
        <li><a href="videos.php" @if ($page === 'videos') aria-current="page" @endif>Video Resources</a></li>
        <li><a href="#contact">Contact</a></li>
        @if ($loggedIn)
          <li class="nav-add"><a href="add.php" @if ($page === 'add') aria-current="page" @endif>+ Add course</a></li>
          <li class="nav-auth"><a href="logout.php">Logout ({{ $username }})</a></li>
        @else
          <li class="nav-auth"><a href="login.php" @if ($page === 'login') aria-current="page" @endif>Login</a></li>
          <li class="nav-add"><a href="register.php" @if ($page === 'register') aria-current="page" @endif>Register</a></li>
        @endif
      </ul>
    </nav>
  </header>
