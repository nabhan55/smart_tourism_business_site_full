<?php
require_once __DIR__ . '/../lib/helpers.php';
require_once __DIR__ . '/../lib/auth.php';

$admin = admin_user();
if (!$admin) {
  header('Location: ' . url('login.php'));
  exit;
}

$nav = 'messages';
$title = 'Messages';

$pdo = db();

// Ensure table exists (if someone opens admin before sending message)
$pdo->exec("
  CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    phone VARCHAR(60) NULL,
    message TEXT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

// Delete action
if (isset($_GET['delete'])) {
  $id = (int)$_GET['delete'];
  $stmt = $pdo->prepare("DELETE FROM messages WHERE id=?");
  $stmt->execute([$id]);
  header('Location: ' . url('messages.php'));
  exit;
}

// Fetch messages
$rows = $pdo->query("SELECT * FROM messages ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= e($title) ?></title>

  <link rel="stylesheet" href="<?php echo e((defined('BASE_URL') && BASE_URL) ? rtrim(BASE_URL,'/').'/assets/css/style.css' : '../assets/css/style.css'); ?>" />

  <style>
    body.admin-body{
      background-image:
        url("../assets/img/admin-bg.webp"),
        linear-gradient(180deg, #070b14 0%, #0b1220 100%);
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      background-attachment: fixed;
      color:#eaf0ff !important;
    }
    body.admin-body .card{
      background: rgba(10,15,25,.78) !important;
      border:1px solid rgba(255,255,255,.15);
    }
    .admin-wrap{max-width:1100px;margin:0 auto;padding:18px;}
    .admin-nav{display:flex;gap:10px;flex-wrap:wrap;margin:10px 0 18px;}
    .admin-nav a{
      padding:8px 12px;border-radius:999px;
      background:rgba(255,255,255,.10);
      border:1px solid rgba(255,255,255,.15);
      color:#eaf0ff;font-weight:600;
    }
    .admin-nav a.active{
      background:linear-gradient(135deg,#6ee7ff,#a78bfa);
      color:#071022;font-weight:800;
    }
    .admin-top{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;}
    .admin-top .right{display:flex;gap:10px;align-items:center;flex-wrap:wrap;}
    table{width:100%;border-collapse:collapse;}
    th,td{padding:10px;border-bottom:1px solid rgba(255,255,255,.10);vertical-align:top;}
    th{color:#cfe6ff;text-align:left;}
    .btn-del{background:rgba(239,68,68,.18);border:1px solid rgba(239,68,68,.35);color:#ffd3d3;padding:6px 10px;border-radius:10px;}
    .muted{opacity:.85}
  </style>
</head>

<body class="admin-body">
  <div class="admin-wrap">
    <div class="admin-top">
      <div>
        <h2 style="margin:0">Admin Panel</h2>
        <p class="muted" style="margin:4px 0 0">Manage destinations, offers, hotels & bookings</p>
      </div>
      <div class="right">
        <a class="badge" href="<?= e(url('../index.php')) ?>">View Site</a>
        <span class="badge">Logged in: <?= e($admin['username']) ?></span>
        <a class="badge" href="<?= e(url('logout.php')) ?>">Logout</a>
      </div>
    </div>

    <nav class="admin-nav" aria-label="Admin navigation">
      <a href="<?= e(url('index.php')) ?>" class="<?= $nav==='dashboard'?'active':'' ?>">Dashboard</a>
      <a href="<?= e(url('spots.php')) ?>" class="<?= $nav==='spots'?'active':'' ?>">Destinations</a>
      <a href="<?= e(url('offers.php')) ?>" class="<?= $nav==='offers'?'active':'' ?>">Offers</a>
      <a href="<?= e(url('hotels.php')) ?>" class="<?= $nav==='hotels'?'active':'' ?>">Hotels</a>
      <a href="<?= e(url('bookings.php')) ?>" class="<?= $nav==='bookings'?'active':'' ?>">Bookings</a>
      <a href="<?= e(url('messages.php')) ?>" class="<?= $nav==='messages'?'active':'' ?>">Messages</a>
      <a href="<?= e(url('settings.php')) ?>" class="<?= $nav==='settings'?'active':'' ?>">Website Settings</a>
    </nav>

    <div class="card" style="padding:16px">
      <h3 style="margin:0 0 8px">Quick Messages</h3>
      <p class="muted" style="margin:0 0 14px">Contact page থেকে পাঠানো message এখানে দেখাবে।</p>

      <?php if (!$rows): ?>
        <p class="muted">No messages yet.</p>
      <?php else: ?>
        <table>
          <thead>
            <tr>
              <th style="width:60px">ID</th>
              <th style="width:160px">Name</th>
              <th style="width:140px">Phone</th>
              <th>Message</th>
              <th style="width:170px">Time</th>
              <th style="width:90px">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($rows as $r): ?>
              <tr>
                <td><?= (int)$r['id'] ?></td>
                <td><?= e($r['name']) ?></td>
                <td><?= e($r['phone'] ?? '') ?></td>
                <td><?= nl2br(e($r['message'])) ?></td>
                <td><?= e($r['created_at']) ?></td>
                <td>
                  <a class="btn-del" href="<?= e(url('messages.php?delete='.(int)$r['id'])) ?>"
                     onclick="return confirm('Delete this message?')">Delete</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>