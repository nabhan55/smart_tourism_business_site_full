<?php
require_once __DIR__ . '/lib/db.php';
require_once __DIR__ . '/lib/helpers.php';
require_once __DIR__ . '/lib/settings.php';
ensure_upload_dirs();

$page = 'destinations';
$siteTitle = setting('site_title','Smart Tourism Destination');
$title = $siteTitle . ' | \1';

$spots = db_all("SELECT * FROM spots ORDER BY id DESC");

include __DIR__ . '/partials/header.php';
?>

<section class="section">
  <div class="container">
    <h2>Destinations</h2>
    <p class="muted">Browse all tourist spots. Click one to see hotels and details.</p>

    <div class="toolbar">
      <input id="search" class="input" placeholder="Search by name..." />
      <select id="category" class="select">
        <option value="all">All categories</option>
        <option value="nature">Nature</option>
        <option value="heritage">Heritage</option>
        <option value="culture">Culture</option>
        <option value="adventure">Adventure</option>
        <option value="other">Other</option>
      </select>
    </div>

    <div class="card" style="overflow:hidden">
      <table class="table" aria-label="Destination list" id="destTable">
        <thead>
          <tr>
            <th>Photo</th>
            <th>Name</th>
            <th>Category</th>
            <th>Location</th>
            <th>Details</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$spots): ?>
            <tr><td colspan="5" class="muted">No destinations added yet.</td></tr>
          <?php else: ?>
            <?php foreach ($spots as $s): ?>
              <tr data-name="<?= e(strtolower($s['name'])) ?>" data-cat="<?= e($s['category']) ?>">
                <td style="width:90px">
                  <?php if (!empty($s['image'])): ?>
                    <img src="<?= e(url('uploads/spots/' . $s['image'])) ?>" alt="<?= e($s['name']) ?>" style="width:80px;height:55px;object-fit:cover;border-radius:10px;">
                  <?php else: ?>
                    <span class="badge">No image</span>
                  <?php endif; ?>
                </td>
                <td><strong><?= e($s['name']) ?></strong></td>
                <td><span class="badge"><?= e($s['category']) ?></span></td>
                <td><?= e($s['location']) ?></td>
                <td><a class="badge" href="<?= e(url('spot.php?id=' . (int)$s['id'])) ?>">Open</a></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<script>
// simple client-side filter (no build tools)
(function(){
  const search = document.getElementById('search');
  const category = document.getElementById('category');
  const rows = Array.from(document.querySelectorAll('#destTable tbody tr'));

  function apply(){
    const q = (search.value || '').toLowerCase().trim();
    const cat = category.value;
    rows.forEach(r => {
      const name = r.getAttribute('data-name') || '';
      const rc = r.getAttribute('data-cat') || '';
      const okName = !q || name.includes(q);
      const okCat = (cat === 'all') || (rc === cat);
      r.style.display = (okName && okCat) ? '' : 'none';
    });
  }
  if (search) search.addEventListener('input', apply);
  if (category) category.addEventListener('change', apply);
})();
</script>

<?php include __DIR__ . '/partials/footer.php'; ?>
