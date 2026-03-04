<?php
require_once __DIR__ . '/lib/helpers.php';
require_once __DIR__ . '/lib/settings.php';

$page = 'contact';
$siteTitle = setting('site_title', 'Smart Tourism Destination');
$title = $siteTitle . ' | Contact';

$hotline = setting('contact_hotline', '333 (24/7)');
$email   = setting('contact_email', 'support@example.com');
$phone   = setting('contact_phone', '');
$address = setting('contact_address', 'Tourist Information Center');
$hours   = setting('contact_hours', '');
$map     = setting('contact_map_embed', '');

include __DIR__ . '/partials/header.php';
?>

<section class="section">
  <div class="container">
    <h2>Contact & Tourist Support</h2>
    <p class="muted">For booking or support, contact us using the details below.</p>

    <!-- ✅ Quick Message removed, only Helpdesk + Map -->
    <div class="card" style="padding:16px">
      <h3 style="margin:0 0 10px">Helpdesk</h3>

      <div class="card" style="padding:14px; margin-bottom:16px;">
        <?php if ($hotline): ?><div><strong>Hotline:</strong> <?= e($hotline) ?></div><?php endif; ?>
        <?php if ($phone): ?><div><strong>Phone:</strong> <?= e($phone) ?></div><?php endif; ?>
        <?php if ($email): ?><div><strong>Email:</strong> <?= e($email) ?></div><?php endif; ?>
        <?php if ($address): ?><div><strong>Location:</strong> <?= e($address) ?></div><?php endif; ?>
        <?php if ($hours): ?><div><strong>Hours:</strong> <?= e($hours) ?></div><?php endif; ?>
      </div>

      <h3 style="margin:0 0 10px">Map</h3>
      <div class="card" style="padding:0; overflow:hidden">
        <?php if ($map): ?>
          <?= $map ?>
        <?php else: ?>
          <div class="pad muted">Admin → Contact Settings থেকে Google Map embed code বসালে এখানে map দেখাবে।</div>
        <?php endif; ?>
      </div>
    </div>

  </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>