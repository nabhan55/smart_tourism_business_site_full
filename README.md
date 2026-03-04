# Smart Tourism Business Site (Admin Controlled)

## Run on XAMPP (Localhost)

1. Copy the project folder to:
   - `C:\xampp\htdocs\smart_tourism_business_site\`

2. Start **Apache** + **MySQL** in XAMPP.

3. Create database:
   - Open: `http://localhost/phpmyadmin`
   - Create DB: `smart_tourism`

4. Import DB:
   - Select database `smart_tourism`
   - Import file: `database.sql`

5. Open website:
   - Front: `http://localhost/smart_tourism_business_site/`
   - Admin: `http://localhost/smart_tourism_business_site/admin/login.php`

Default admin:
- username: `admin`
- password: `admin123` (change it from Admin → Website Settings)

---

## Admin Features (A–Z Control)

- Destinations (spots) + images + featured
- Hotels (per destination)
- Offers (active/inactive)
- **Bookings** (view, confirm/cancel, delete)
- **Website Settings**
  - Site title
  - Logo upload
  - WhatsApp button (number + message)
  - Theme colors (primary/secondary)
  - Contact info + Google Map embed
  - Global + per-page background images

---

## Go Live on Hosting (cPanel) – Step by step

### A) Upload files
1. Login to cPanel
2. Open **File Manager**
3. Go to **public_html**
4. Upload the project files (extract the zip in public_html)
   - If you keep the folder name, site URL will be: `yourdomain.com/smart_tourism_business_site/`
   - If you want the site at root (`yourdomain.com/`), upload the *inside files* directly to `public_html/`

### B) Create database
1. cPanel → **MySQL Databases**
2. Create:
   - Database: e.g. `youruser_smart_tourism`
   - User: e.g. `youruser_touruser`
3. Add the user to the database and give **ALL PRIVILEGES**

### C) Import database
1. cPanel → **phpMyAdmin**
2. Select your database
3. Import `database.sql`

### D) Update DB config
Open `config.php` and set:
- `DB_HOST` = `localhost`
- `DB_NAME` = your cPanel DB name (e.g. `youruser_smart_tourism`)
- `DB_USER` = your cPanel DB user
- `DB_PASS` = your DB password

### E) SSL (HTTPS)
In cPanel:
- Use **SSL/TLS Status** to enable HTTPS
- Or ask hosting support to enable free SSL

---

## Notes
- Upload folders:
  - `uploads/` must be writable on hosting (permissions 755/775).
