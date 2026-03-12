<?php

declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';

if (isLoggedIn()) {
    header('Location: /');
    exit;
}

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (login($_POST['email'] ?? '', $_POST['password'] ?? '')) {
        header('Location: /');
        exit;
    }
    $error = 'Invalid login credentials.';
}

renderHeader('Login');
?>
<section class="card narrow">
  <h2>Portal Login</h2>
  <p>Welcome to <?= htmlspecialchars(APP_NAME) ?>.</p>
  <?php flash($error, 'error'); ?>
  <form method="post" class="stack">
    <label>Email
      <input type="email" name="email" required>
    </label>
    <label>Password
      <input type="password" name="password" required>
    </label>
    <button class="btn" type="submit">Sign in</button>
  </form>
</section>
<?php renderFooter(); ?>
