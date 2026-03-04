<?php
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/helpers.php';
require_admin();
ensure_upload_dirs();

$spot_id = isset($_GET['spot_id']) ? (int)$_GET['spot_id'] : 0;

if (isset($_GET['delete'])) {
  $id = (int)$_GET['delete'];
  $h = db_one("SELECT image FROM hotels WHERE id=?", [$id]);
  db_query("DELETE FROM hotels WHERE id=?", [$id]);
  if ($h && !empty($h['image'])) @unlink(UPLOAD_HOTELS . $h['image']);
  header('Location: hotels.php' . ($spot_id ? '?spot_id=' . $spot_id : ''));
  exit;
}

$spots = db_all("SELECT id, name FROM spots ORDER BY name ASC");
$hotels = $spot_id
  ? db_all("SELECT h.*, s.name spot_name FROM hotels h JOIN spots s ON s.id=h.spot_id WHERE h.spot_id=? ORDER BY h.id DESC", [$spot_id])
  : db_all("SELECT h.*, s.name spot_name FROM hotels h JOIN spots s ON s.id=h.spot_id ORDER BY h.id DESC");

$nav = 'hotels';
$title = 'Admin | Hotels';
include __DIR__ . '/partials/admin_header.php';
?>

<div class="split">
  <div>
    <h3 style="margin:0">Hotels</h3>
    <p class="muted" style="margin:4px 0 0">You can filter by destination.</p>
  </div>
  <div class="right" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
    <form method="get" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
      <select class="select" name="spot_id" onchange="this.form.submit()">
        <option value="0">All destinations</option>
        <?php foreach ($spots as $s): ?>
          <option value="<?= (int)$s['id'] ?>" <?= $spot_id==(int)$s['id']?'selected':'' ?>><?= e($s['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <?php if ($spot_id): ?><a class="badge" href="hotels.php">Clear</a><?php endif; ?>
    </form>
    <a class="btn" href="<?= e(url('hotel_edit.php' . ($spot_id ? '?spot_id='.$spot_id : ''))) ?>">+ Add New</a>
  </div>
</div>

<div class="card" style="overflow:hidden;margin-top:12px;">
  <table class="table">
    <thead>
      <tr>
        <th>Photo</th>
        <th>Hotel</th>
        <th>Destination</th>
        <th>Phone</th>
        <th>Price/Night</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!$hotels): ?>
        <tr><td colspan="6" class="muted">No hotels yet.</td></tr>
      <?php else: foreach ($hotels as $h): ?>
        <tr>
          <td style="width:90px">
            <?php if (!empty($h['image'])): ?>
              <img src="<?= e(url('../uploads/hotels/' . $h['image'])) ?>" style="width:80px;height:55px;object-fit:cover;border-radius:10px;">
            <?php else: ?><span class="badge">No image</span><?php endif; ?>
          </td>
          <td><strong><?= e($h['name']) ?></strong></td>
          <td><?= e($h['spot_name']) ?></td>
          <td><?= e($h['phone']) ?></td>
          <td><?= e($h['price_per_night']) ?></td>
          <td>
            <a class="badge" href="<?= e(url('hotel_edit.php?id='.(int)$h['id'])) ?>">Edit</a>
            <a class="badge" onclick="return confirm('Delete this hotel?')" href="<?= e(url('hotels.php?delete='.(int)$h['id'] . ($spot_id ? '&spot_id='.$spot_id : ''))) ?>">Delete</a>
          </td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>

<?php include __DIR__ . '/partials/admin_footer.php'; ?>
