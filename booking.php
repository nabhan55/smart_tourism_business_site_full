<?php
require_once __DIR__ . '/lib/db.php';
require_once __DIR__ . '/lib/helpers.php';
require_once __DIR__ . '/lib/settings.php';
ensure_upload_dirs();

$page = 'booking';
$title = setting('site_title', 'Smart Tourism Destination') . ' | Booking';

$spots = db_all("SELECT id, name FROM spots ORDER BY name ASC");
$hotels = db_all("SELECT id, spot_id, name FROM hotels ORDER BY name ASC");

$pref_spot = isset($_GET['spot_id']) ? (int)$_GET['spot_id'] : 0;
$pref_hotel = isset($_GET['hotel_id']) ? (int)$_GET['hotel_id'] : 0;

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim((string)($_POST['name'] ?? ''));
  $phone = trim((string)($_POST['phone'] ?? ''));
  $email = trim((string)($_POST['email'] ?? ''));
  $date = trim((string)($_POST['travel_date'] ?? ''));
  $persons = (int)($_POST['persons'] ?? 1);
  $spot_id = (int)($_POST['spot_id'] ?? 0);
  $hotel_id = (int)($_POST['hotel_id'] ?? 0);
  $notes = trim((string)($_POST['notes'] ?? ''));

  if ($name === '' || $phone === '' || $date === '' || $spot_id <= 0) {
    $error = 'Please fill required fields (Name, Phone, Travel date, Destination).';
  } else {
    if ($persons <= 0) $persons = 1;
    db_query("INSERT INTO bookings (customer_name, phone, email, travel_date, persons, spot_id, hotel_id, notes, status)
              VALUES (?,?,?,?,?,?,?,?, 'new')",
              [$name, $phone, $email, $date, $persons, $spot_id, $hotel_id, $notes]);
    $success = 'Booking request submitted! We will contact you soon.';
    $pref_spot = $spot_id;
    $pref_hotel = $hotel_id;
  }
}

include __DIR__ . '/partials/header.php';
?>

<section class="section">
  <div class="container">
    <h2>Online Booking</h2>
    <p class="muted">Send your booking request. Our team will confirm by phone/WhatsApp.</p>

    <?php if ($success): ?>
      <div class="card pad" style="border:1px solid rgba(52,211,153,.35)"><?= e($success) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
      <div class="card pad" style="border:1px solid rgba(251,113,133,.35)"><?= e($error) ?></div>
    <?php endif; ?>

    <div class="card pad" style="margin-top:14px; max-width: 820px;">
      <form method="post" class="form" style="display:grid; gap:12px;">
        <div class="grid" style="grid-template-columns: 1fr 1fr; gap:12px;">
          <input class="input" name="name" placeholder="Your name *" required />
          <input class="input" name="phone" placeholder="Phone / WhatsApp *" required />
        </div>
        <input class="input" type="email" name="email" placeholder="Email (optional)" />

        <div class="grid" style="grid-template-columns: 1fr 1fr; gap:12px;">
          <input class="input" type="date" name="travel_date" required />
          <input class="input" type="number" name="persons" min="1" value="1" />
        </div>

        <div class="grid" style="grid-template-columns: 1fr 1fr; gap:12px;">
          <select class="select" name="spot_id" required>
            <option value="">Select Destination *</option>
            <?php foreach ($spots as $s): ?>
              <option value="<?= (int)$s['id'] ?>" <?= ($pref_spot==(int)$s['id'])?'selected':'' ?>>
                <?= e($s['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>

          <select class="select" name="hotel_id">
            <option value="0">Select Hotel (optional)</option>
            <?php foreach ($hotels as $h): ?>
              <option value="<?= (int)$h['id'] ?>" <?= ($pref_hotel==(int)$h['id'])?'selected':'' ?>>
                <?= e($h['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <textarea class="textarea" name="notes" rows="5" placeholder="Notes (optional)"></textarea>

        <button class="btn" type="submit">Submit Booking</button>
      </form>
    </div>
  </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
