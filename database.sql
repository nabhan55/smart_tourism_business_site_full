-- Create DB and tables
CREATE DATABASE IF NOT EXISTS `smart_tourism` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `smart_tourism`;

CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS spots (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  category ENUM('nature','heritage','culture','adventure','other') DEFAULT 'other',
  location VARCHAR(160) DEFAULT '',
  description TEXT,
  image VARCHAR(255) DEFAULT '',
  is_featured TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS offers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(160) NOT NULL,
  details TEXT,
  price VARCHAR(60) DEFAULT '',
  valid_until DATE NULL,
  is_active TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS hotels (
  id INT AUTO_INCREMENT PRIMARY KEY,
  spot_id INT NOT NULL,
  name VARCHAR(160) NOT NULL,
  address VARCHAR(255) DEFAULT '',
  phone VARCHAR(80) DEFAULT '',
  price_per_night VARCHAR(60) DEFAULT '',
  description TEXT,
  image VARCHAR(255) DEFAULT '',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_hotels_spot FOREIGN KEY (spot_id) REFERENCES spots(id) ON DELETE CASCADE
);

-- Default admin login:
-- username: admin
-- password: admin123
INSERT INTO admins (username, password_hash)
SELECT 'admin', '$2y$10$NOxCKycKphTGbbKBuY.ReeRfywW3OjIu6zsegDwo7x.JUo1iJk0yO'
WHERE NOT EXISTS (SELECT 1 FROM admins WHERE username='admin');


-- ===== Additional CMS tables (Settings / Backgrounds / Bookings) =====
CREATE TABLE IF NOT EXISTS site_settings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  setting_key VARCHAR(100) NOT NULL UNIQUE,
  setting_value TEXT
);

CREATE TABLE IF NOT EXISTS page_backgrounds (
  id INT AUTO_INCREMENT PRIMARY KEY,
  page_key VARCHAR(50) NOT NULL UNIQUE,
  image_path VARCHAR(255) NOT NULL DEFAULT ''
);

CREATE TABLE IF NOT EXISTS bookings (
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
);

-- Default site settings
INSERT INTO site_settings (setting_key, setting_value)
SELECT 'site_title', 'Smart Tourism Destination'
WHERE NOT EXISTS (SELECT 1 FROM site_settings WHERE setting_key='site_title');

INSERT INTO site_settings (setting_key, setting_value)
SELECT 'primary_color', '#6ee7ff'
WHERE NOT EXISTS (SELECT 1 FROM site_settings WHERE setting_key='primary_color');

INSERT INTO site_settings (setting_key, setting_value)
SELECT 'secondary_color', '#a78bfa'
WHERE NOT EXISTS (SELECT 1 FROM site_settings WHERE setting_key='secondary_color');

INSERT INTO site_settings (setting_key, setting_value)
SELECT 'whatsapp_message', 'Hello! I want to book a tour.'
WHERE NOT EXISTS (SELECT 1 FROM site_settings WHERE setting_key='whatsapp_message');
