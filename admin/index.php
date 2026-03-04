<?php
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/helpers.php';
require_admin();

$nav = 'dashboard';
$title = 'Admin | Dashboard';

$spot_count = db_one("SELECT COUNT(*) c FROM spots")['c'] ?? 0;
$offer_count = db_one("SELECT COUNT(*) c FROM offers")['c'] ?? 0;
$hotel_count = db_one("SELECT COUNT(*) c FROM hotels")['c'] ?? 0;

include __DIR__ . '/partials/admin_header.php';
?>

<div class="grid">
  <div class="card pad">
    <h3>Destinations</h3>
    <p class="muted"><?= (int)$spot_count ?> total</p>
    <a class="btn" href="<?= e(url('spots.php')) ?>">Manage</a>
  </div>
  <div class="card pad">
    <h3>Offers</h3>
    <p class="muted"><?= (int)$offer_count ?> total</p>
    <a class="btn" href="<?= e(url('offers.php')) ?>">Manage</a>
  </div>
  <div class="card pad">
    <h3>Hotels</h3>
    <p class="muted"><?= (int)$hotel_count ?> total</p>
    <a class="btn" href="<?= e(url('hotels.php')) ?>">Manage</a>
  </div>
</div>

<div class="card pad" style="margin-top:16px;">
  <h3>How to update website content</h3>
  <ol class="muted">
    <li>Add Destinations (with photo).</li>
    <li>For each Destination, add Hotels.</li>
    <li>Create Offers to show on home page + offers page.</li>
  </ol>
</div>

<?php include __DIR__ . '/partials/admin_footer.php'; ?>
