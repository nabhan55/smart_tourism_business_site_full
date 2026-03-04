<?php
require_once __DIR__ . '/../lib/helpers.php';
require_once __DIR__ . '/../lib/settings.php';

$page = $page ?? '';
$title = $title ?? setting('site_title', 'Smart Tourism Destination');

$siteTitle = setting('site_title', 'Smart Tourism Destination');
$logoPath  = setting('logo_path', '');
$primary   = setting('primary_color', '#6ee7ff');
$secondary = setting('secondary_color', '#a78bfa');

$bg = page_bg($page ?: 'global', '');

/* ===== CUSTOM PAGE BACKGROUNDS ===== */
$homeBg   = 'assets/img/home-bg.avif';
$destBg   = 'assets/img/destinations-bg.avif';
$offerBg  = 'assets/img/offers-bg.webp';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title><?= e($title) ?></title>

<link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>" />

<style>
:root{
  --brand: <?= e($primary) ?>;
  --brand2: <?= e($secondary) ?>;
  --bgimg: <?= $bg ? "url('" . e(url($bg)) . "')" : "none" ?>;
}

/* ================= HOME ================= */
body[data-page="home"]{
  background:
    linear-gradient(rgba(0,0,0,0.72), rgba(0,0,0,0.88)),
    url('<?= e(url($homeBg)) ?>');
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  background-attachment: fixed;
}

/* ================= DESTINATIONS ================= */
body[data-page="destinations"]{
  background:
    linear-gradient(rgba(7,11,20,0.65), rgba(7,11,20,0.85)),
    url('<?= e(url($destBg)) ?>');
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  background-attachment: fixed;
}

/* ================= OFFERS ================= */
body[data-page="offers"]{
  background:
    linear-gradient(rgba(0,0,0,0.82), rgba(0,0,0,0.93)),
    url('<?= e(url($offerBg)) ?>');
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  background-attachment: fixed;
}

/* ================= SERVICES (NEW FIX) ================= */
body[data-page="services"]{
  background:
    linear-gradient(rgba(0,0,0,0.80), rgba(0,0,0,0.92)),
    var(--bgimg),
    linear-gradient(180deg, #070b14 0%, #0b1220 100%);
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  background-attachment: fixed;
}

/* ================= OTHER PAGES ================= */
body:not([data-page="home"])
:not([data-page="destinations"])
:not([data-page="offers"])
:not([data-page="services"]){
  background:
    var(--bgimg),
    linear-gradient(180deg, #070b14 0%, #0b1220 100%);
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  background-attachment: fixed;
}

/* ===== HOME + OFFERS + SERVICES readability ===== */
body[data-page="home"] .card,
body[data-page="offers"] .card,
body[data-page="services"] .card,
body[data-page="services"] .feature,
body[data-page="home"] .notice,
body[data-page="offers"] .notice{
  background: rgba(8,12,20,0.88) !important;
  border: 1px solid rgba(255,255,255,0.15) !important;
  backdrop-filter: blur(14px);
}

body[data-page="home"] .muted,
body[data-page="offers"] .muted,
body[data-page="services"] .muted{
  color: rgba(234,240,255,0.90) !important;
}
</style>
</head>

<body data-page="<?= e($page) ?>">
  <header class="nav">
    <div class="container nav-inner">
      <a class="brand" href="<?= e(url('index.php')) ?>">
        <?php if ($logoPath): ?>
          <img src="<?= e(url($logoPath)) ?>" alt="<?= e($siteTitle) ?>" class="brand-logo" />
        <?php else: ?>
          <span class="logo"></span>
        <?php endif; ?>
        <span><?= e($siteTitle) ?></span>
      </a>

      <nav class="menu">
        <a class="<?= $page==='home'?'active':'' ?>" href="<?= e(url('index.php')) ?>">Home</a>
        <a class="<?= $page==='destinations'?'active':'' ?>" href="<?= e(url('destinations.php')) ?>">Destinations</a>
        <a class="<?= $page==='offers'?'active':'' ?>" href="<?= e(url('offers.php')) ?>">Offers</a>
        <a class="<?= $page==='services'?'active':'' ?>" href="<?= e(url('services.php')) ?>">Smart Services</a>
        <a class="<?= $page==='about'?'active':'' ?>" href="<?= e(url('about.php')) ?>">About</a>
        <a class="<?= $page==='contact'?'active':'' ?>" href="<?= e(url('contact.php')) ?>">Contact</a>
        <a class="btn btn-ghost" href="<?= e(url('booking.php')) ?>" style="padding:8px 12px;">Book Now</a>
        <a class="btn btn-ghost" href="<?= e(url('admin/login.php')) ?>" style="padding:8px 12px;">Admin</a>
      </nav>
    </div>
  </header>

  <main class="main">