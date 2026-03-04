<?php
require_once __DIR__ . '/../../lib/helpers.php';
require_once __DIR__ . '/../../lib/auth.php';
$admin = admin_user();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= e($title ?? 'Admin') ?></title>

  <!-- Main CSS (admin folder থেকে public assets path) -->
  <link rel="stylesheet" href="<?php echo e((defined('BASE_URL') && BASE_URL) ? rtrim(BASE_URL,'/').'/assets/css/style.css' : '../assets/css/style.css'); ?>" />

  <style>
    /* ===== Admin Background Image (WEBP) =====
       admin/partials/header.php থেকে image path:
       admin/partials -> ../../assets/img/admin-bg.webp
    */
    body.admin-body{
      background-image:
        linear-gradient(rgba(7,11,20,.75), rgba(7,11,20,.85)),
        url("../../assets/img/admin-bg.webp");
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      background-attachment: fixed;

      color:#eaf0ff !important;
      opacity:1 !important;
      filter:none !important;
    }

    body.admin-body *{ opacity:1 !important; }

    /* Cards darker for readability */
    body.admin-body .card,
    body.admin-body table,
    body.admin-body .table-wrap{
      background: rgba(10,15,25,.80) !important;
      border:1px solid rgba(255,255,255,.15) !important;
      backdrop-filter: blur(10px);
    }

    body.admin-body .muted{
      color: rgba(234,240,255,.80) !important;
    }

    .admin-wrap{max-width:1100px;margin:0 auto;padding:18px;}
    .admin-nav{display:flex;gap:10px;flex-wrap:wrap;margin:10px 0 18px;}

    .admin-nav a{
      padding:8px 12px;
      border-radius:999px;
      background:rgba(255,255,255,.10);
      border:1px solid rgba(255,255,255,.15);
      color:#eaf0ff;
      font-weight:600;
      text-decoration:none;
    }

    .admin-nav a.active{
      background:linear-gradient(135deg,#6ee7ff,#a78bfa);
      color:#071022;
      font-weight:800;
    }

    .admin-top{
      display:flex;
      justify-content:space-between;
      align-items:center;
      gap:12px;
      flex-wrap:wrap;
    }

    .admin-top .right{
      display:flex;
      gap:10px;
      align-items:center;
      flex-wrap:wrap;
    }

    input[type="file"]{max-width:100%;}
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

        <?php if ($admin): ?>
          <span class="badge">Logged in: <?= e($admin['username']) ?></span>
          <a class="badge" href="<?= e(url('logout.php')) ?>">Logout</a>
        <?php endif; ?>
      </div>
    </div>

    <?php if ($admin): ?>
      <nav class="admin-nav" aria-label="Admin navigation">
        <a href="<?= e(url('index.php')) ?>" class="<?= ($nav ?? '')==='dashboard'?'active':'' ?>">Dashboard</a>
        <a href="<?= e(url('spots.php')) ?>" class="<?= ($nav ?? '')==='spots'?'active':'' ?>">Destinations</a>
        <a href="<?= e(url('offers.php')) ?>" class="<?= ($nav ?? '')==='offers'?'active':'' ?>">Offers</a>
        <a href="<?= e(url('hotels.php')) ?>" class="<?= ($nav ?? '')==='hotels'?'active':'' ?>">Hotels</a>
        <a href="<?= e(url('bookings.php')) ?>" class="<?= ($nav ?? '')==='bookings'?'active':'' ?>">Bookings</a>

        <!-- ✅ Messages tab removed -->

        <a href="<?= e(url('settings.php')) ?>" class="<?= ($nav ?? '')==='settings'?'active':'' ?>">Website Settings</a>
      </nav>
    <?php endif; ?>