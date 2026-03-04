<?php
require_once __DIR__ . '/lib/db.php';
require_once __DIR__ . '/lib/helpers.php';
require_once __DIR__ . '/lib/settings.php';
ensure_upload_dirs();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$spot = db_one("SELECT * FROM spots WHERE id = ? LIMIT 1", [$id]);
if (!$spot) { http_response_code(404); die('Destination not found'); }

$page = 'spot';
$title = 'Destination | ' . $spot['name'];

$hotels = db_all("SELECT * FROM hotels WHERE spot_id = ? ORDER BY id DESC", [$id]);

include __DIR__ . '/partials/header.php';
?>

<section class="section">
  <div class="container">
    <a class="badge" href="<?= e(url('destinations.php')) ?>">← Back to Destinations</a>

    <div class="actions" style="margin-top:12px">
      <a class="btn" href="<?= e(url('booking.php?spot_id='.(int)$spot['id'])) ?>">Book this destination</a>
    </div>


    <div class="card" style="margin-top:12px; overflow:hidden">
      <?php if (!empty($spot['image'])): ?>
        <img src="<?= e(url('uploads/spots/' . $spot['image'])) ?>" alt="<?= e($spot['name']) ?>" style="width:100%;max-height:360px;object-fit:cover;">
      <?php endif; ?>

      <div class="pad">
        <div class="split">
          <div>
            <h2><?= e($spot['name']) ?></h2>
            <p class="muted"><?= e($spot['location']) ?></p>
          </div>
          <div class="right">
            <span class="badge"><?= e($spot['category']) ?></span>
          </div>
        </div>

        <p><?= nl2br(e($spot['description'] ?? '')) ?>

        <?php if (!empty($spot['map_embed'] ?? '')): ?>
          <div style="margin-top:12px" class="card pad">
            <h3 style="margin-top:0">Location Map</h3>
            <div style="border-radius:14px; overflow:hidden; border:1px solid rgba(255,255,255,.10)">
              <?= $spot['map_embed'] ?>
            </div>
          </div>
        <?php endif; ?></p>
      </div>
    </div>
  </div>
</section>

<section class="section alt">
  <div class="container">
    <h2>Hotels for this place</h2>
    <p class="muted">Where customers can stay after visiting this destination.</p>

    <?php if (!$hotels): ?>
      <div class="card pad"><p>No hotels added yet for this destination.</p></div>
    <?php else: ?>
      <div class="grid">
        <?php foreach ($hotels as $h): ?>
          <div class="card" style="overflow:hidden">
            <?php if (!empty($h['image'])): ?>
              <img src="<?= e(url('uploads/hotels/' . $h['image'])) ?>" alt="<?= e($h['name']) ?>" style="width:100%;height:180px;object-fit:cover;">
            <?php endif; ?>
            <div class="pad">
              <h3><?= e($h['name']) ?></h3>
              <p class="muted"><?= e($h['address']) ?></p>
              <div class="split">
                <span class="badge"><?= e($h['price_per_night'] ?: 'Price: call') ?></span>
                <span class="muted"><?= e($h['phone']) ?></span>
              </div>
              <p class="muted"><?= nl2br(e($h['description'] ?? '')) ?></p>
              <div class="actions" style="margin-top:10px">
                <a class="btn" href="<?= e(url('booking.php?spot_id='.(int)$spot['id'].'&hotel_id='.(int)$h['id'])) ?>">Book this hotel</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
