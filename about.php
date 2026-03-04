<?php
require_once __DIR__ . '/lib/helpers.php';
require_once __DIR__ . '/lib/settings.php';

$page = 'about';
$siteTitle = setting('site_title','Smart Tourism Destination');
$title = $siteTitle . ' | About';

include __DIR__ . '/partials/header.php';
?>

<section class="section">
  <div class="container">
    <h2>About Smart Tourism</h2>
    <p>
      <strong>Smart Tourism</strong> is a modern travel and destination management platform designed to help tourists
      discover the best places, exclusive offers, hotels, and smart travel services in one convenient website.
    </p>

    <p>
      Our mission is to make travel planning simple, smart, and enjoyable.
      We provide updated destination information, special travel packages, easy booking options,
      and customer support to ensure a smooth travel experience.
    </p>

    <div class="split">
      <div class="card" style="padding:16px">
        <h3 style="margin:0 0 8px">Our Mission</h3>
        <ul style="margin:0; padding-left:18px; color:var(--muted)">
          <li>Provide accurate and updated travel information</li>
          <li>Offer smart booking and easy communication (WhatsApp / Phone)</li>
          <li>Promote local tourism destinations and businesses</li>
          <li>Ensure safe and comfortable travel experiences</li>
        </ul>
      </div>

      <div class="card" style="padding:16px">
        <h3 style="margin:0 0 8px">What We Offer</h3>
        <ul style="margin:0; padding-left:18px; color:var(--muted)">
          <li>Tourist spot directory with photos & details</li>
          <li>Special offers & travel packages</li>
          <li>Hotel suggestions for each destination</li>
          <li>Online booking request form</li>
          <li>Tourist helpdesk & support</li>
        </ul>
      </div>
    </div>

    <div class="section">
      <h2>Why choose Smart Tourism?</h2>
      <div class="card" style="padding:16px">
        <ul style="margin:0; padding-left:18px; color:var(--muted)">
          <li>Easy to browse destinations and offers</li>
          <li>Admin panel to manage content anytime</li>
          <li>Quick booking support via WhatsApp</li>
          <li>Modern design with customizable theme & backgrounds</li>
          <li>Location map support for customer trust</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>