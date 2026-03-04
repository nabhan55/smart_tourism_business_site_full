<?php
require_once __DIR__ . '/db.php';

function settings_bootstrap() : void {
  static $done = false;
  if ($done) return;
  $done = true;

  // Core settings table
  db_query("CREATE TABLE IF NOT EXISTS site_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT
  )");

  // Per-page backgrounds
  db_query("CREATE TABLE IF NOT EXISTS page_backgrounds (
    id INT AUTO_INCREMENT PRIMARY KEY,
    page_key VARCHAR(50) NOT NULL UNIQUE,
    image_path VARCHAR(255) NOT NULL DEFAULT ''
  )");

  // Bookings
  db_query("CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(120) NOT NULL,
    phone VARCHAR(80) NOT NULL,
    email VARCHAR(160) DEFAULT '',
    travel_date DATE NOT NULL,
    persons INT DEFAULT 1,
    spot_id INT NOT NULL,
    hotel_id INT DEFAULT 0,
    notes TEXT,
    status ENUM('new','confirmed','cancelled') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
  )");

  // Default settings (only if missing)
  db_query("INSERT INTO site_settings (setting_key, setting_value)
            SELECT 'site_title', 'Smart Tourism Destination'
            WHERE NOT EXISTS (SELECT 1 FROM site_settings WHERE setting_key='site_title')");
  db_query("INSERT INTO site_settings (setting_key, setting_value)
            SELECT 'primary_color', '#6ee7ff'
            WHERE NOT EXISTS (SELECT 1 FROM site_settings WHERE setting_key='primary_color')");
  db_query("INSERT INTO site_settings (setting_key, setting_value)
            SELECT 'secondary_color', '#a78bfa'
            WHERE NOT EXISTS (SELECT 1 FROM site_settings WHERE setting_key='secondary_color')");
}

settings_bootstrap();

/** Get a setting value by key. */
function setting(string $key, $default = '') {
  $row = db_one("SELECT setting_value FROM site_settings WHERE setting_key=? LIMIT 1", [$key]);
  if (!$row) return $default;
  $v = $row['setting_value'];
  return ($v === null || $v === '') ? $default : $v;
}

/** Upsert a setting value. */
function set_setting(string $key, string $value) : void {
  db_query("INSERT INTO site_settings (setting_key, setting_value)
            VALUES (?, ?)
            ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)", [$key, $value]);
}

/** Get background image path for a page key, fallback to global background_image. */
function page_bg(string $pageKey, string $default = '') : string {
  $row = db_one("SELECT image_path FROM page_backgrounds WHERE page_key=? LIMIT 1", [$pageKey]);
  if ($row && !empty($row['image_path'])) return $row['image_path'];
  $global = setting('background_image', '');
  if ($global) return $global;
  return $default;
}
?>