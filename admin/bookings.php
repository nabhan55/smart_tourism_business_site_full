<?php
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/helpers.php';
require_once __DIR__ . '/../lib/db.php';
require_admin();

$nav = 'bookings';
$title = 'Admin | Bookings';

$msg = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $action = (string)($_POST['action'] ?? '');
  $id = (int)($_POST['id'] ?? 0);

  if ($action === 'status' && $id > 0) {
    $status = (string)($_POST['status'] ?? 'new');
    if (!in_array($status, ['new','confirmed','cancelled'], true)) $status = 'new';
    db_query("UPDATE bookings SET status=? WHERE id=?", [$status, $id]);
    $msg = 'Booking updated.';
  }

  if ($action === 'delete' && $id > 0) {
    db_query("DELETE FROM bookings WHERE id=?", [$id]);
    $msg = 'Booking deleted.';
  }
}

$rows = db_all("SELECT b.*, s.name AS spot_name, h.name AS hotel_name
                FROM bookings b
                LEFT JOIN spots s ON s.id=b.spot_id
                LEFT JOIN hotels h ON h.id=b.hotel_id
                ORDER BY b.id DESC");

include __DIR__ . '/partials/admin_header.php';
?>

<?php if ($msg): ?><div class="card pad" style="border:1px solid rgba(52,211,153,.35)"><?= e($msg) ?></div><?php endif; ?>
<?php if ($error): ?><div class="card pad" style="border:1px solid rgba(251,113,133,.35)"><?= e($error) ?></div><?php endif; ?>

<div class="card pad">
  <h3 style="margin-top:0">Booking Requests</h3>
  <p class="muted">New bookings will appear here.</p>

  <?php if (!$rows): ?>
    <div class="card pad"><p>No bookings yet.</p></div>
  <?php else: ?>
    <div class="card" style="overflow:auto">
      <table style="width:100%; border-collapse:collapse; min-width:900px">
        <thead>
          <tr style="text-align:left">
            <th style="padding:10px;border-bottom:1px solid rgba(255,255,255,.1)">ID</th>
            <th style="padding:10px;border-bottom:1px solid rgba(255,255,255,.1)">Customer</th>
            <th style="padding:10px;border-bottom:1px solid rgba(255,255,255,.1)">Phone</th>
            <th style="padding:10px;border-bottom:1px solid rgba(255,255,255,.1)">Destination</th>
            <th style="padding:10px;border-bottom:1px solid rgba(255,255,255,.1)">Hotel</th>
            <th style="padding:10px;border-bottom:1px solid rgba(255,255,255,.1)">Date</th>
            <th style="padding:10px;border-bottom:1px solid rgba(255,255,255,.1)">Persons</th>
            <th style="padding:10px;border-bottom:1px solid rgba(255,255,255,.1)">Status</th>
            <th style="padding:10px;border-bottom:1px solid rgba(255,255,255,.1)">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($rows as $r): ?>
            <tr>
              <td style="padding:10px;border-bottom:1px solid rgba(255,255,255,.06)"><?= (int)$r['id'] ?></td>
              <td style="padding:10px;border-bottom:1px solid rgba(255,255,255,.06)">
                <strong><?= e($r['customer_name']) ?></strong>
                <?php if (!empty($r['email'])): ?><div class="muted" style="font-size:12px"><?= e($r['email']) ?></div><?php endif; ?>
                <?php if (!empty($r['notes'])): ?><div class="muted" style="font-size:12px"><?= nl2br(e($r['notes'])) ?></div><?php endif; ?>
              </td>
              <td style="padding:10px;border-bottom:1px solid rgba(255,255,255,.06)"><?= e($r['phone']) ?></td>
              <td style="padding:10px;border-bottom:1px solid rgba(255,255,255,.06)"><?= e($r['spot_name'] ?? '') ?></td>
              <td style="padding:10px;border-bottom:1px solid rgba(255,255,255,.06)"><?= e($r['hotel_name'] ?? '') ?></td>
              <td style="padding:10px;border-bottom:1px solid rgba(255,255,255,.06)"><?= e($r['travel_date']) ?></td>
              <td style="padding:10px;border-bottom:1px solid rgba(255,255,255,.06)"><?= (int)$r['persons'] ?></td>
              <td style="padding:10px;border-bottom:1px solid rgba(255,255,255,.06)">
                <form method="post" style="display:flex; gap:8px; align-items:center">
                  <input type="hidden" name="action" value="status">
                  <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                  <select class="select" name="status">
                    <option value="new" <?= ($r['status']==='new')?'selected':'' ?>>new</option>
                    <option value="confirmed" <?= ($r['status']==='confirmed')?'selected':'' ?>>confirmed</option>
                    <option value="cancelled" <?= ($r['status']==='cancelled')?'selected':'' ?>>cancelled</option>
                  </select>
                  <button class="btn btn-ghost" type="submit">Save</button>
                </form>
              </td>
              <td style="padding:10px;border-bottom:1px solid rgba(255,255,255,.06)">
                <form method="post" onsubmit="return confirm('Delete booking?');">
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                  <button class="btn" type="submit" style="background:rgba(251,113,133,.18); border:1px solid rgba(251,113,133,.35)">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/partials/admin_footer.php'; ?>
