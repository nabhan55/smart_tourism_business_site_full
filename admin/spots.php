<?php
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/helpers.php';
require_admin();
ensure_upload_dirs();

if (isset($_GET['delete'])) {
  $id = (int)$_GET['delete'];
  $s = db_one("SELECT image FROM spots WHERE id=?", [$id]);
  db_query("DELETE FROM spots WHERE id=?", [$id]);
  if ($s && !empty($s['image'])) {
    @unlink(UPLOAD_SPOTS . $s['image']);
  }
  header('Location: spots.php');
  exit;
}

$spots = db_all("SELECT * FROM spots ORDER BY id DESC");
$nav = 'spots';
$title = 'Admin | Destinations';
include __DIR__ . '/partials/admin_header.php';
?>

<div class="split">
  <h3 style="margin:0">Destinations</h3>
  <div class="right">
    <a class="btn" href="<?= e(url('spot_edit.php')) ?>">+ Add New</a>
  </div>
</div>

<div class="card" style="overflow:hidden;margin-top:12px;">
  <table class="table">
    <thead>
      <tr>
        <th>Photo</th>
        <th>Name</th>
        <th>Category</th>
        <th>Location</th>
        <th>Featured</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!$spots): ?>
        <tr><td colspan="6" class="muted">No destinations yet.</td></tr>
      <?php else: foreach ($spots as $s): ?>
        <tr>
          <td style="width:90px">
            <?php if (!empty($s['image'])): ?>
              <img src="<?= e(url('../uploads/spots/' . $s['image'])) ?>" style="width:80px;height:55px;object-fit:cover;border-radius:10px;">
            <?php else: ?><span class="badge">No image</span><?php endif; ?>
          </td>
          <td><strong><?= e($s['name']) ?></strong></td>
          <td><span class="badge"><?= e($s['category']) ?></span></td>
          <td><?= e($s['location']) ?></td>
          <td><?= $s['is_featured'] ? 'Yes' : 'No' ?></td>
          <td>
            <a class="badge" href="<?= e(url('spot_edit.php?id='.(int)$s['id'])) ?>">Edit</a>
            <a class="badge" href="<?= e(url('hotels.php?spot_id='.(int)$s['id'])) ?>">Hotels</a>
            <a class="badge" onclick="return confirm('Delete this destination? Hotels will also be deleted.')" href="<?= e(url('spots.php?delete='.(int)$s['id'])) ?>">Delete</a>
          </td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>

<?php include __DIR__ . '/partials/admin_footer.php'; ?>
