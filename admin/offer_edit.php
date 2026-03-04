<?php
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/helpers.php';
require_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$offer = $id ? db_one("SELECT * FROM offers WHERE id=?", [$id]) : null;

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim($_POST['title'] ?? '');
  $price = trim($_POST['price'] ?? '');
  $details = trim($_POST['details'] ?? '');
  $valid_until = $_POST['valid_until'] ?? null;
  $is_active = isset($_POST['is_active']) ? 1 : 0;

  if ($title === '') $error = 'Title is required.';
  if (!$error) {
    $vu = $valid_until ? $valid_until : null;
    if ($offer) {
      db_query("UPDATE offers SET title=?, price=?, details=?, valid_until=?, is_active=? WHERE id=?",
        [$title,$price,$details,$vu,$is_active,$id]);
    } else {
      db_query("INSERT INTO offers (title, price, details, valid_until, is_active) VALUES (?,?,?,?,?)",
        [$title,$price,$details,$vu,$is_active]);
    }
    header('Location: offers.php');
    exit;
  }
}

$nav = 'offers';
$title = $offer ? 'Admin | Edit Offer' : 'Admin | Add Offer';
include __DIR__ . '/partials/admin_header.php';
?>

<div class="card pad" style="max-width:900px;">
  <h3><?= $offer ? 'Edit Offer' : 'Add New Offer' ?></h3>

  <?php if ($error): ?>
    <div class="card pad" style="border:1px solid rgba(220,0,0,.3)"><?= e($error) ?></div>
  <?php endif; ?>

  <form method="post" style="display:grid;gap:12px;margin-top:12px;">
    <label>
      <div class="muted">Title *</div>
      <input class="input" name="title" value="<?= e($offer['title'] ?? '') ?>" required />
    </label>

    <div class="grid" style="grid-template-columns:1fr 1fr;gap:12px;">
      <label>
        <div class="muted">Price (optional)</div>
        <input class="input" name="price" value="<?= e($offer['price'] ?? '') ?>" placeholder="e.g., 4999 BDT" />
      </label>
      <label>
        <div class="muted">Valid Until (optional)</div>
        <input class="input" type="date" name="valid_until" value="<?= e($offer['valid_until'] ?? '') ?>" />
      </label>
    </div>

    <label>
      <div class="muted">Details</div>
      <textarea class="input" name="details" rows="6"><?= e($offer['details'] ?? '') ?></textarea>
    </label>

    <label style="display:flex;gap:10px;align-items:center;">
      <input type="checkbox" name="is_active" <?= ($offer ? !empty($offer['is_active']) : true) ? 'checked' : '' ?> />
      <span>Active (show on website)</span>
    </label>

    <div style="display:flex;gap:10px;flex-wrap:wrap;">
      <button class="btn" type="submit">Save</button>
      <a class="btn btn-ghost" href="<?= e(url('offers.php')) ?>">Cancel</a>
    </div>
  </form>
</div>

<?php include __DIR__ . '/partials/admin_footer.php'; ?>
