<?php
require_once __DIR__ . '/lib/helpers.php';
require_once __DIR__ . '/lib/settings.php';
$page = 'services';
$siteTitle = setting('site_title','Smart Tourism Destination');
$title = $siteTitle . ' | \1';
include __DIR__ . '/partials/header.php';
?>
<section class="section">
  <div class="container">
    <h2>Smart Services</h2>
    <p>Highlight the digital features and services offered to tourists.</p>

    <div class="grid-3">
      <div class="feature card">
        <div class="icon">🎫</div>
        <h3>E‑ticketing</h3>
        <p>Online tickets for attractions, events, and transport.</p>
      </div>
      <div class="feature card">
        <div class="icon">📲</div>
        <h3>QR-based guide</h3>
        <p>Scan at spots for history, audio guide, and directions.</p>
      </div>
      <div class="feature card">
        <div class="icon">🤖</div>
        <h3>Chat support</h3>
        <p>Tourist chatbot for FAQs, routes, and emergency help.</p>
      </div>
      <div class="feature card">
        <div class="icon">🚦</div>
        <h3>Crowd & traffic</h3>
        <p>Live crowd indicator and smart routing suggestions.</p>
      </div>
      <div class="feature card">
        <div class="icon">🏨</div>
        <h3>Booking</h3>
        <p>Hotels, guides, transport — centralized booking portal.</p>
      </div>
      <div class="feature card">
        <div class="icon">🧭</div>
        <h3>Smart itinerary</h3>
        <p>Personalized plan based on interest, time, and budget.</p>
      </div>
      <div class="feature card">
        <div class="icon">🌦️</div>
        <h3>Weather alerts</h3>
        <p>Severe weather notifications and safety guidelines.</p>
      </div>
      <div class="feature card">
        <div class="icon">🗑️</div>
        <h3>Smart waste</h3>
        <p>Waste points, smart bins, eco rules, and reporting.</p>
      </div>
      <div class="feature card">
        <div class="icon">📈</div>
        <h3>Analytics</h3>
        <p>Visitor statistics dashboard for authorities (demo-ready).</p>
      </div>
    </div>

    <div class="section">
      <h2>Suggested tech stack (optional)</h2>
      <div class="card" style="padding:16px">
        <ul style="margin:0; padding-left:18px; color:var(--muted)">
          <li><strong style="color:rgba(234,240,255,.92)">Frontend:</strong> HTML + CSS + JavaScript (this template)</li>
          <li><strong style="color:rgba(234,240,255,.92)">Backend:</strong> Node.js / PHP / Django (for booking & data)</li>
          <li><strong style="color:rgba(234,240,255,.92)">Database:</strong> MySQL / PostgreSQL / MongoDB</li>
          <li><strong style="color:rgba(234,240,255,.92)">APIs:</strong> Maps, weather, payment gateway</li>
        </ul>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
