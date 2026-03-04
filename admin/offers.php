<?php
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/helpers.php';
require_admin();

if (isset($_GET['delete'])) {
  $id = (int)$_GET['delete'];
  db_query("DELETE FROM offers WHERE id=?", [$id]);
  header('Location: offers.php');
  exit;
}

$offers = db_all("SELECT * FROM offers ORDER BY id DESC");
$nav = 'offers';
$title = 'Admin | Offers';
include __DIR__ . '/partials/admin_header.php';
?>

<div class="split">
  <h3 style="margin:0">Offers</h3>
  <div class="right">
    <a class="btn" href="<?= e(url('offer_edit.php')) ?>">+ Add New</a>
  </div>
</div>

<div class="card" style="overflow:hidden;margin-top:12px;">
  <table class="table">
    <thead>
      <tr>
        <th>Title</th>
        <th>Price</th>
        <th>Valid Until</th>
        <th>Active</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!$offers): ?>
        <tr><td colspan="5" class="muted">No offers yet.</td></tr>
      <?php else: foreach ($offers as $o): ?>
        <tr>
          <td><strong><?= e($o['title']) ?></strong></td>
          <td><?= e($o['price']) ?></td>
          <td><?= e($o['valid_until'] ?? '') ?></td>
          <td><?= $o['is_active'] ? 'Yes' : 'No' ?></td>
          <td>
            <a class="badge" href="<?= e(url('offer_edit.php?id='.(int)$o['id'])) ?>">Edit</a>
            <a class="badge" onclick="return confirm('Delete this offer?')" href="<?= e(url('offers.php?delete='.(int)$o['id'])) ?>">Delete</a>
          </td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>

<?php include __DIR__ . '/partials/admin_footer.php'; ?>
