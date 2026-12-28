<?php
require 'session_config.php';
require 'connect.php';
require 'functions.php';

// Already logged in? No need to see this page.
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } else {
        // username already taken?
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $error = 'That username is already taken.';
        } else {
            // store only the hash, never the plain password
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
            $stmt->execute([$username, $hash]);

            header('Location: login.php?registered=1');
            exit;
        }
    }
}

$page = 'register';
$pageTitle = 'Register';
include __DIR__ . '/header.php';
?>

  <section class="page-banner">
    <h2>Register</h2>
    <p>Create an account to add and manage courses.</p>
  </section>

  <div class="page-layout auth-page">
    <main>
      <section class="section">

        <?php if ($error): ?>
          <p class="error" role="alert"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form class="crud-form" method="post">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" placeholder="Username" autocomplete="username" value="<?= htmlspecialchars($username) ?>">

          <label for="password">Password</label>
          <input type="password" id="password" name="password" placeholder="Password" autocomplete="new-password">

          <div class="form-actions">
            <button class="btn btn-dark" type="submit">Register</button>
          </div>
        </form>

        <p class="auth-switch">Already have an account? <a href="login.php">Login</a></p>

      </section>
    </main>
  </div>

<?php include __DIR__ . '/footer.php'; ?>
