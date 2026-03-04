<?php
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/helpers.php';
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/settings.php';
require_admin();

$nav = 'settings';
$title = 'Admin | Website Settings';

$msg = '';
$error = '';

function upload_image(string $field, string $subdir) : ?string {
  if (!isset($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) return null;

  $tmp = $_FILES[$field]['tmp_name'];
  $name = $_FILES[$field]['name'];
  $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
  $allowed = ['jpg','jpeg','png','webp'];
  if (!in_array($ext, $allowed, true)) return null;

  $dir = __DIR__ . '/../uploads/' . trim($subdir,'/') . '/';
  if (!is_dir($dir)) @mkdir($dir, 0775, true);

  $filename = $field . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
  $dest = $dir . $filename;
  if (!move_uploaded_file($tmp, $dest)) return null;

  return 'uploads/' . trim($subdir,'/') . '/' . $filename;
}

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $action = (string)($_POST['action'] ?? '');

  // ===== Password =====
  if ($action === 'password') {
    $current = (string)($_POST['current_password'] ?? '');
    $new = (string)($_POST['new_password'] ?? '');
    $confirm = (string)($_POST['confirm_password'] ?? '');

    if ($new === '' || strlen($new) < 6) $error = 'New password must be at least 6 characters.';
    elseif ($new !== $confirm) $error = 'New password and confirm password do not match.';
    else {
      $admin = admin_user();
      $u = db_one("SELECT * FROM admins WHERE id=?", [(int)$admin['id']]);
      if (!$u || !password_verify($current, $u['password_hash'])) $error = 'Current password is wrong.';
      else {
        $hash = password_hash($new, PASSWORD_DEFAULT);
        db_query("UPDATE admins SET password_hash=? WHERE id=?", [$hash, (int)$admin['id']]);
        $msg = 'Password updated successfully.';
      }
    }
  }

  // ===== General settings =====
  if ($action === 'general') {
    set_setting('site_title', trim((string)($_POST['site_title'] ?? 'Smart Tourism Destination')));
    set_setting('whatsapp_number', trim((string)($_POST['whatsapp_number'] ?? '')));
    set_setting('whatsapp_message', trim((string)($_POST['whatsapp_message'] ?? 'Hello! I want to book a tour.')));
    $msg = 'General settings saved.';
  }

  // ===== Theme =====
  if ($action === 'theme') {
    set_setting('primary_color', trim((string)($_POST['primary_color'] ?? '#6ee7ff')));
    set_setting('secondary_color', trim((string)($_POST['secondary_color'] ?? '#a78bfa')));
    $msg = 'Theme updated.';
  }

  // ===== Contact =====
  if ($action === 'contact') {
    set_setting('contact_hotline', trim((string)($_POST['contact_hotline'] ?? '')));
    set_setting('contact_phone', trim((string)($_POST['contact_phone'] ?? '')));
    set_setting('contact_email', trim((string)($_POST['contact_email'] ?? '')));
    set_setting('contact_address', trim((string)($_POST['contact_address'] ?? '')));
    set_setting('contact_hours', trim((string)($_POST['contact_hours'] ?? '')));
    set_setting('contact_map_embed', (string)($_POST['contact_map_embed'] ?? ''));
    $msg = 'Contact info saved.';
  }

  // ===== Media: Logo =====
  if ($action === 'logo') {
    $path = upload_image('logo_file', 'site');
    if (!$path) $error = 'Logo upload failed. Only JPG/PNG/WEBP allowed.';
    else {
      set_setting('logo_path', $path);
      $msg = 'Logo updated.';
    }
  }

  // ===== Backgrounds =====
  if ($action === 'backgrounds') {
    // Global
    $g = upload_image('bg_global', 'site');
    if ($g) set_setting('background_image', $g);

    // Per page uploads
    $pages = ['home','destinations','offers','services','about','contact','spot','booking'];
    foreach ($pages as $p) {
      $field = 'bg_' . $p;
      $path = upload_image($field, 'site');
      if ($path) {
        db_query("INSERT INTO page_backgrounds (page_key, image_path)
                  VALUES (?, ?)
                  ON DUPLICATE KEY UPDATE image_path=VALUES(image_path)", [$p, $path]);
      }
    }
    $msg = 'Backgrounds updated. (Uploaded ones are saved.)';
  }
}

// Load current values
$site_title = setting('site_title', 'Smart Tourism Destination');
$logo_path = setting('logo_path', '');
$wa_number = setting('whatsapp_number', '');
$wa_message = setting('whatsapp_message', 'Hello! I want to book a tour.');
$primary = setting('primary_color', '#6ee7ff');
$secondary = setting('secondary_color', '#a78bfa');

$contact_hotline = setting('contact_hotline', '');
$contact_phone = setting('contact_phone', '');
$contact_email = setting('contact_email', '');
$contact_address = setting('contact_address', '');
$contact_hours = setting('contact_hours', '');
$contact_map_embed = setting('contact_map_embed', '');

$global_bg = setting('background_image', '');
$page_bgs = [];
foreach (['home','destinations','offers','services','about','contact','spot','booking'] as $p) {
  $row = db_one("SELECT image_path FROM page_backgrounds WHERE page_key=? LIMIT 1", [$p]);
  $page_bgs[$p] = $row['image_path'] ?? '';
}

include __DIR__ . '/partials/admin_header.php';
?>

<?php if ($msg): ?><div class="card pad" style="border:1px solid rgba(52,211,153,.35)"><?= e($msg) ?></div><?php endif; ?>
<?php if ($error): ?><div class="card pad" style="border:1px solid rgba(251,113,133,.35)"><?= e($error) ?></div><?php endif; ?>

<div class="grid" style="grid-template-columns: 1fr; gap:14px;">

  <div class="card pad">
    <h3 style="margin-top:0">General</h3>
    <form method="post" class="form" style="display:grid; gap:12px;">
      <input type="hidden" name="action" value="general">
      <label>
        <div class="muted">Site Title</div>
        <input class="input" name="site_title" value="<?= e($site_title) ?>" required>
      </label>

      <div class="grid" style="grid-template-columns: 1fr 1fr; gap:12px;">
        <label>
          <div class="muted">WhatsApp Number (international format)</div>
          <input class="input" name="whatsapp_number" value="<?= e($wa_number) ?>" placeholder="8801XXXXXXXXX">
        </label>
        <label>
          <div class="muted">WhatsApp Default Message</div>
          <input class="input" name="whatsapp_message" value="<?= e($wa_message) ?>">
        </label>
      </div>

      <button class="btn" type="submit">Save General</button>
    </form>
  </div>

  <div class="card pad">
    <h3 style="margin-top:0">Logo</h3>
    <?php if ($logo_path): ?>
      <div class="muted" style="margin-bottom:8px">Current:</div>
      <img src="<?= e(url('../' . $logo_path)) ?>" alt="logo" style="width:80px;height:80px;object-fit:cover;border-radius:18px;border:1px solid rgba(255,255,255,.12)">
    <?php else: ?>
      <p class="muted">No logo uploaded yet (default gradient icon will show).</p>
    <?php endif; ?>
    <form method="post" enctype="multipart/form-data" style="display:flex; gap:10px; flex-wrap:wrap; align-items:center; margin-top:10px">
      <input type="hidden" name="action" value="logo">
      <input type="file" name="logo_file" accept=".jpg,.jpeg,.png,.webp" required>
      <button class="btn" type="submit">Upload Logo</button>
    </form>
  </div>

  <div class="card pad">
    <h3 style="margin-top:0">Theme Colors</h3>
    <form method="post" class="form" style="display:grid; gap:12px;">
      <input type="hidden" name="action" value="theme">
      <div class="grid" style="grid-template-columns: 1fr 1fr; gap:12px;">
        <label>
          <div class="muted">Primary Color</div>
          <input class="input" name="primary_color" value="<?= e($primary) ?>" placeholder="#6ee7ff">
        </label>
        <label>
          <div class="muted">Secondary Color</div>
          <input class="input" name="secondary_color" value="<?= e($secondary) ?>" placeholder="#a78bfa">
        </label>
      </div>
      <button class="btn" type="submit">Update Theme</button>
    </form>
    <p class="muted" style="margin-bottom:0">Tip: use HEX colors like #0ea5e9</p>
  </div>

  <div class="card pad">
    <h3 style="margin-top:0">Contact Info</h3>
    <form method="post" class="form" style="display:grid; gap:12px;">
      <input type="hidden" name="action" value="contact">

      <div class="grid" style="grid-template-columns: 1fr 1fr; gap:12px;">
        <label><div class="muted">Hotline</div><input class="input" name="contact_hotline" value="<?= e($contact_hotline) ?>"></label>
        <label><div class="muted">Phone</div><input class="input" name="contact_phone" value="<?= e($contact_phone) ?>"></label>
      </div>

      <div class="grid" style="grid-template-columns: 1fr 1fr; gap:12px;">
        <label><div class="muted">Email</div><input class="input" name="contact_email" value="<?= e($contact_email) ?>"></label>
        <label><div class="muted">Business Hours</div><input class="input" name="contact_hours" value="<?= e($contact_hours) ?>"></label>
      </div>

      <label><div class="muted">Address</div><input class="input" name="contact_address" value="<?= e($contact_address) ?>"></label>

      <label>
        <div class="muted">Google Map Embed Code (iframe)</div>
        <textarea class="textarea" name="contact_map_embed" rows="5" placeholder="<iframe ...></iframe>"><?= e($contact_map_embed) ?></textarea>
      </label>

      <button class="btn" type="submit">Save Contact</button>
    </form>
  </div>

  <div class="card pad">
    <h3 style="margin-top:0">Background Images</h3>
    <p class="muted">Upload only the backgrounds you want to change. Others will remain unchanged.</p>

    <form method="post" enctype="multipart/form-data" style="display:grid; gap:12px;">
      <input type="hidden" name="action" value="backgrounds">

      <label>
        <div class="muted">Global Background (all pages fallback)</div>
        <?php if ($global_bg): ?>
          <div class="muted" style="font-size:12px"><?= e($global_bg) ?></div>
        <?php endif; ?>
        <input type="file" name="bg_global" accept=".jpg,.jpeg,.png,.webp">
      </label>

      <div class="grid" style="grid-template-columns: 1fr 1fr; gap:12px;">
        <?php foreach (['home','destinations','offers','services','about','contact','spot','booking'] as $p): ?>
          <label>
            <div class="muted"><?= ucfirst($p) ?> Background</div>
            <?php if (!empty($page_bgs[$p])): ?>
              <div class="muted" style="font-size:12px"><?= e($page_bgs[$p]) ?></div>
            <?php endif; ?>
            <input type="file" name="bg_<?= e($p) ?>" accept=".jpg,.jpeg,.png,.webp">
          </label>
        <?php endforeach; ?>
      </div>

      <button class="btn" type="submit">Save Backgrounds</button>
    </form>
  </div>

  <div class="card pad">
    <h3 style="margin-top:0">Admin Password</h3>
    <form method="post" style="display:grid;gap:12px;">
      <input type="hidden" name="action" value="password">
      <label>
        <div class="muted">Current password</div>
        <input class="input" type="password" name="current_password" required />
      </label>
      <label>
        <div class="muted">New password</div>
        <input class="input" type="password" name="new_password" required />
      </label>
      <label>
        <div class="muted">Confirm new password</div>
        <input class="input" type="password" name="confirm_password" required />
      </label>
      <button class="btn" type="submit">Update Password</button>
    </form>
  </div>

</div>

<?php include __DIR__ . '/partials/admin_footer.php'; ?>
