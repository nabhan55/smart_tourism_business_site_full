<?php
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/helpers.php';

if (admin_user()) { header('Location: ' . url('index.php')); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');
  $password = (string)($_POST['password'] ?? '');
  if (admin_login($username, $password)) {
    header('Location: ' . url('index.php'));
    exit;
  }
  $error = 'Wrong username or password.';
}

$title = 'Admin Login';
include __DIR__ . '/partials/admin_header.php';
?>

<div class="card pad" style="max-width:520px;margin:18px auto;">
  <h3>Login</h3>
  <p class="muted">Use your admin username & password.</p>

  <?php if ($error): ?>
    <div class="card pad" style="border:1px solid rgba(220,0,0,.3)"><?= e($error) ?></div>
  <?php endif; ?>

  <form method="post" class="form" style="display:grid;gap:12px;margin-top:12px;">
    <label>
      <div class="muted">Username</div>
      <input class="input" name="username" required />
    </label>
    <label>
      <div class="muted">Password</div>
      <input class="input" type="password" name="password" required />
    </label>
    <button class="btn" type="submit">Login</button>
    <p class="muted" style="font-size:12px;">Default: admin / admin123 (after installing DB)</p>
  </form>
</div>

<?php include __DIR__ . '/partials/admin_footer.php'; ?>
