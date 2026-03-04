<?php
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/helpers.php';
require_admin();
ensure_upload_dirs();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$spot_id_prefill = isset($_GET['spot_id']) ? (int)$_GET['spot_id'] : 0;

$hotel = $id ? db_one("SELECT * FROM hotels WHERE id=?", [$id]) : null;

$spots = db_all("SELECT id, name FROM spots ORDER BY name ASC");
if (!$spots) { header('Location: spots.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $spot_id = (int)($_POST['spot_id'] ?? 0);
  $name = trim($_POST['name'] ?? '');
  $address = trim($_POST['address'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $price_per_night = trim($_POST['price_per_night'] ?? '');
  $description = trim($_POST['description'] ?? '');

  if ($spot_id <= 0) $error = 'Please select a destination.';
  if (!$error && $name === '') $error = 'Hotel name is required.';

  $imgName = $hotel['image'] ?? '';
  if (!$error && isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) $error = 'Image upload failed.';
    else {
      $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
      if (!in_array($ext, ['jpg','jpeg','png','webp'])) $error = 'Use jpg/png/webp image.';
      else {
        $imgName = 'hotel_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], UPLOAD_HOTELS . $imgName);
        if ($hotel && !empty($hotel['image'])) @unlink(UPLOAD_HOTELS . $hotel['image']);
      }
    }
  }

  if (!$error) {
    if ($hotel) {
      db_query("UPDATE hotels SET spot_id=?, name=?, address=?, phone=?, price_per_night=?, description=?, image=? WHERE id=?",
        [$spot_id,$name,$address,$phone,$price_per_night,$description,$imgName,$id]);
    } else {
      db_query("INSERT INTO hotels (spot_id, name, address, phone, price_per_night, description, image) VALUES (?,?,?,?,?,?,?)",
        [$spot_id,$name,$address,$phone,$price_per_night,$description,$imgName]);
    }
    header('Location: hotels.php?spot_id=' . $spot_id);
    exit;
  }
}

$nav = 'hotels';
$title = $hotel ? 'Admin | Edit Hotel' : 'Admin | Add Hotel';
include __DIR__ . '/partials/admin_header.php';

$selected_spot = $hotel['spot_id'] ?? ($spot_id_prefill ?: ($spots[0]['id'] ?? 0));
?>

<div class="card pad" style="max-width:900px;">
  <h3><?= $hotel ? 'Edit Hotel' : 'Add New Hotel' ?></h3>

  <?php if ($error): ?>
    <div class="card pad" style="border:1px solid rgba(220,0,0,.3)"><?= e($error) ?></div>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data" style="display:grid;gap:12px;margin-top:12px;">
    <label>
      <div class="muted">Destination *</div>
      <select class="select" name="spot_id" required>
        <?php foreach ($spots as $s): ?>
          <option value="<?= (int)$s['id'] ?>" <?= (int)$selected_spot === (int)$s['id'] ? 'selected' : '' ?>><?= e($s['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </label>

    <label>
      <div class="muted">Hotel Name *</div>
      <input class="input" name="name" value="<?= e($hotel['name'] ?? '') ?>" required />
    </label>

    <label>
      <div class="muted">Address</div>
      <input class="input" name="address" value="<?= e($hotel['address'] ?? '') ?>" />
    </label>

    <div class="grid" style="grid-template-columns:1fr 1fr;gap:12px;">
      <label>
        <div class="muted">Phone</div>
        <input class="input" name="phone" value="<?= e($hotel['phone'] ?? '') ?>" />
      </label>
      <label>
        <div class="muted">Price per night</div>
        <input class="input" name="price_per_night" value="<?= e($hotel['price_per_night'] ?? '') ?>" placeholder="e.g., 2500 BDT" />
      </label>
    </div>

    <label>
      <div class="muted">Description</div>
      <textarea class="input" name="description" rows="6"><?= e($hotel['description'] ?? '') ?></textarea>
    </label>

    <label>
      <div class="muted">Photo (jpg/png/webp)</div>
      <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" />
      <?php if (!empty($hotel['image'])): ?>
        <div style="margin-top:8px;">
          <img src="<?= e(url('../uploads/hotels/' . $hotel['image'])) ?>" style="width:240px;height:160px;object-fit:cover;border-radius:14px;">
        </div>
      <?php endif; ?>
    </label>

    <div style="display:flex;gap:10px;flex-wrap:wrap;">
      <button class="btn" type="submit">Save</button>
      <a class="btn btn-ghost" href="<?= e(url('hotels.php')) ?>">Cancel</a>
    </div>
  </form>
</div>

<?php include __DIR__ . '/partials/admin_footer.php'; ?>
