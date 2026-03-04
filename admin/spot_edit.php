<?php
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/helpers.php';
require_admin();
ensure_upload_dirs();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$spot = $id ? db_one("SELECT * FROM spots WHERE id=?", [$id]) : null;

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $category = $_POST['category'] ?? 'other';
  $location = trim($_POST['location'] ?? '');
  $description = trim($_POST['description'] ?? '');
  $is_featured = isset($_POST['is_featured']) ? 1 : 0;

  if ($name === '') $error = 'Name is required.';

  $imgName = $spot['image'] ?? '';
  if (!$error && isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) $error = 'Image upload failed.';
    else {
      $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
      if (!in_array($ext, ['jpg','jpeg','png','webp'])) $error = 'Use jpg/png/webp image.';
      else {
        $imgName = 'spot_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], UPLOAD_SPOTS . $imgName);
        if ($spot && !empty($spot['image'])) @unlink(UPLOAD_SPOTS . $spot['image']);
      }
    }
  }

  if (!$error) {
    if ($spot) {
      db_query("UPDATE spots SET name=?, category=?, location=?, description=?, image=?, is_featured=? WHERE id=?",
        [$name,$category,$location,$description,$imgName,$is_featured,$id]);
    } else {
      db_query("INSERT INTO spots (name, category, location, description, image, is_featured) VALUES (?,?,?,?,?,?)",
        [$name,$category,$location,$description,$imgName,$is_featured]);
    }
    header('Location: spots.php');
    exit;
  }
}

$nav = 'spots';
$title = $spot ? 'Admin | Edit Destination' : 'Admin | Add Destination';
include __DIR__ . '/partials/admin_header.php';
?>

<div class="card pad" style="max-width:900px;">
  <h3><?= $spot ? 'Edit Destination' : 'Add New Destination' ?></h3>

  <?php if ($error): ?>
    <div class="card pad" style="border:1px solid rgba(220,0,0,.3)"><?= e($error) ?></div>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data" style="display:grid;gap:12px;margin-top:12px;">
    <label>
      <div class="muted">Name *</div>
      <input class="input" name="name" value="<?= e($spot['name'] ?? '') ?>" required />
    </label>

    <div class="grid" style="grid-template-columns:1fr 1fr;gap:12px;">
      <label>
        <div class="muted">Category</div>
        <select class="select" name="category">
          <?php
            $cats = ['nature','heritage','culture','adventure','other'];
            $cur = $spot['category'] ?? 'other';
            foreach ($cats as $c) {
              $sel = ($cur === $c) ? 'selected' : '';
              echo "<option value='".e($c)."' $sel>".e(ucfirst($c))."</option>";
            }
          ?>
        </select>
      </label>

      <label>
        <div class="muted">Location</div>
        <input class="input" name="location" value="<?= e($spot['location'] ?? '') ?>" />
      </label>
    </div>

    <label>
      <div class="muted">Description</div>
      <textarea class="input" name="description" rows="6"><?= e($spot['description'] ?? '') ?></textarea>
    </label>

    <label>
      <div class="muted">Photo (jpg/png/webp)</div>
      <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" />
      <?php if (!empty($spot['image'])): ?>
        <div style="margin-top:8px;">
          <img src="<?= e(url('../uploads/spots/' . $spot['image'])) ?>" style="width:240px;height:160px;object-fit:cover;border-radius:14px;">
        </div>
      <?php endif; ?>
    </label>

    <label style="display:flex;gap:10px;align-items:center;">
      <input type="checkbox" name="is_featured" <?= !empty($spot['is_featured']) ? 'checked' : '' ?> />
      <span>Show on Home page as Featured</span>
    </label>

    <div style="display:flex;gap:10px;flex-wrap:wrap;">
      <button class="btn" type="submit">Save</button>
      <a class="btn btn-ghost" href="<?= e(url('spots.php')) ?>">Cancel</a>
    </div>
  </form>
</div>

<?php include __DIR__ . '/partials/admin_footer.php'; ?>
