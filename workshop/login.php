<?php
require 'session_config.php';
require 'connect.php';
require 'functions.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');

    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];

        header('Location: index.php');
        exit;
    }
    $error = 'Incorrect username or password.';
}

$page = 'login';
$pageTitle = 'Login';
include __DIR__ . '/header.php';
?>

  <section class="page-banner">
    <h2>Login</h2>
    <p>Log in to add, edit and delete courses.</p>
  </section>

  <div class="page-layout auth-page">
    <main>
      <section class="section">

        <?php if (isset($_GET['registered'])): ?>
          <p class="notice ok" role="status">Account created. You can log in now.</p>
        <?php endif; ?>

        <?php if ($error): ?>
          <p class="error" role="alert"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form class="crud-form" method="post">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" placeholder="Username" autocomplete="username" value="<?= htmlspecialchars($username) ?>">

          <label for="password">Password</label>
          <input type="password" id="password" name="password" placeholder="Password" autocomplete="current-password">

          <div class="form-actions">
            <button class="btn btn-dark" type="submit">Login</button>
          </div>
        </form>

        <p class="auth-switch">No account yet? <a href="register.php">Register</a></p>

      </section>
    </main>
  </div>

<?php include __DIR__ . '/footer.php'; ?>
