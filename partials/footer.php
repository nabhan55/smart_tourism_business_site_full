  </main>

  <footer class="footer">
    <div class="container footer-inner">
      <?php
        require_once __DIR__ . '/../lib/settings.php';
        $siteTitle = setting('site_title', 'Smart Tourism Destination');
        $phone = setting('contact_phone','');
        $email = setting('contact_email','');
      ?>
      <p>© <?= date('Y') ?> <?= e($siteTitle) ?></p>
      <p class="muted">
        <?= $phone ? 'Phone: ' . e($phone) . ' • ' : '' ?>
        <?= $email ? 'Email: ' . e($email) . ' • ' : '' ?>
        Admin-controlled content
      </p>
    </div>
  </footer>

  <?php
    $waNumber  = preg_replace('/\D+/', '', setting('whatsapp_number', ''));
    $waMessage = setting('whatsapp_message', 'Hello! I want to book a tour.');
    if ($waNumber):
      $waUrl = 'https://wa.me/' . $waNumber . '?text=' . urlencode($waMessage);
  ?>
    <a class="wa-float" href="<?= e($waUrl) ?>" target="_blank" rel="noopener">
      <span class="wa-dot"></span>
      <span><strong>WhatsApp</strong> <span class="muted">Book Now</span></span>
    </a>
  <?php endif; ?>

  <script src="<?= e(url('assets/js/main.js')) ?>"></script>
</body>
</html>
