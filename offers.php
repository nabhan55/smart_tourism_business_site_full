<?php
require_once __DIR__ . '/lib/db.php';
require_once __DIR__ . '/lib/helpers.php';
require_once __DIR__ . '/lib/settings.php';

$page = 'offers';
$siteTitle = setting('site_title','Smart Tourism Destination');
$title = $siteTitle . ' | \1';

$offers = db_all("SELECT * FROM offers WHERE is_active = 1 ORDER BY id DESC");

include __DIR__ . '/partials/header.php';
?>

<section class="section">
  <div class="container">
    <h2>Offers</h2>
    <p class="muted">All active offers.</p>

    <?php if (!$offers): ?>
      <div class="card pad"><p>No active offers right now.</p></div>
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
