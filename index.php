<?php
require_once __DIR__ . '/lib/db.php';
require_once __DIR__ . '/lib/helpers.php';
require_once __DIR__ . '/lib/settings.php';
ensure_upload_dirs();

$page = 'home';
$siteTitle = setting('site_title','Smart Tourism Destination');
$title = $siteTitle . ' | \1';

$featured = db_all("SELECT * FROM spots WHERE is_featured = 1 ORDER BY id DESC LIMIT 6");
$offers = db_all("SELECT * FROM offers WHERE is_active = 1 ORDER BY id DESC LIMIT 5");

include __DIR__ . '/partials/header.php';
?>

<section class="hero">
  <div class="container hero-inner">
    <div>
      <h1>Discover amazing destinations and book your dream trip in minutes.</h1>
      <p class="muted">Discover top destinations, best deals, and comfortable stays — all in one place</p>
      <div class="actions">
        <a class="btn" href="<?= e(url('destinations.php')) ?>">View Destinations</a>
        <a class="btn btn-ghost" href="<?= e(url('offers.php')) ?>">See Offers</a>
      </div>
    </div>
    <div class="hero-card">
      <h3>Quick Admin</h3>
      <p class="muted">Login to add/update destinations, offers, and hotels.</p>
      <a class="btn" href="<?= e(url('admin/login.php')) ?>">Go to Admin</a>
      <p class="muted" style="margin-top:10px;font-size:12px;">Default login: admin / admin123 (change it after install)</p>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="split">
      <div>
        <h2>Featured Destinations</h2>
        <p class="muted">Add your real tourist spots from the admin panel.</p>
      </div>
      <div class="right">
        <a class="badge" href="<?= e(url('destinations.php')) ?>">See all</a>
      </div>
    </div>

    <?php if (!$featured): ?>
      <div class="card">
        <p>No destinations added yet. Login to Admin → Destinations → Add New.</p>
      </div>
    <?php else: ?>
      <div class="grid">
        <?php foreach ($featured as $s): ?>
          <a class="card dest" href="<?= e(url('spot.php?id=' . (int)$s['id'])) ?>">
            <div class="thumb" style="background-image:url('<?= e(url('uploads/spots/' . ($s['image'] ?: ''))) ?>')"></div>
            <div class="pad">
              <h3><?= e($s['name']) ?></h3>
              <p class="muted"><?= e($s['location']) ?></p>
              <span class="badge"><?= e($s['category']) ?></span>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<section class="section alt">
  <div class="container">
    <h2>Latest Offers</h2>
    <p class="muted">Special deals you can promote to customers.</p>

    <?php if (!$offers): ?>
      <div class="card"><p>No active offers yet.</p></div>
    <?php else: ?>
      <div class="grid">
        <?php foreach ($offers as $o): ?>
          <div class="card pad">
            <h3><?= e($o['title']) ?></h3>
            <p class="muted"><?= nl2br(e($o['details'] ?? '')) ?></p>
            <div class="split">
              <span class="badge"><?= e($o['price'] ?: 'Contact for price') ?></span>
              <?php if (!empty($o['valid_until'])): ?>
                <span class="muted">Valid until <?= e($o['valid_until']) ?></span>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
