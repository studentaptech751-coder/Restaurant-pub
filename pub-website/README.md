# The Black Hart — Premium Pub Website

A complete, production-ready pub / bar website with a public site and a full
admin panel. Built with PHP 8, MySQL (PDO), Bootstrap 5 and vanilla JavaScript.
No external APIs or keys are required anywhere.

## Requirements

- PHP 8.0+ (PDO MySQL extension)
- MySQL 5.7+ / MariaDB 10.2+
- Apache with mod_rewrite (XAMPP, WAMP, cPanel shared hosting, InfinityFree)

## Quick Start (XAMPP / WAMP)

1. Copy the `pub-website` folder into your web root (e.g. `htdocs/`).
2. Start Apache and MySQL.
3. Create the database:
   - Open phpMyAdmin, import `database/database.sql`, then import `database/seed.sql`.
   - Or via CLI:
     mysql -u root -p < database/database.sql
     mysql -u root -p blackhart < database/seed.sql
4. Edit `config/config.php` and set your DB credentials
   (defaults: host 127.0.0.1, user root, empty password, database blackhart).
5. Visit http://localhost/pub-website/
6. Admin panel: http://localhost/pub-website/admin/
   Default login: username `admin`, password `password`.
   Change the password hash in the `admins` table:
   php -r "echo password_hash('YourNewPassword', PASSWORD_DEFAULT);"

## cPanel / Shared Hosting / InfinityFree

1. Upload all files to `public_html/` (or a subfolder).
2. Create a MySQL database + user in the control panel and import both SQL files.
3. Update `config/config.php` with the hosted credentials.
4. The base URL is auto-detected — subfolder installs work without changes.
5. Ensure the `uploads/` folder and subfolders are writable (chmod 755).

## Project Structure

- Public pages: index, about, menu, events, gallery, reservations, contact, reviews, 404
- `config/` app + database configuration
- `includes/` shared public header, navbar, footer, helpers, CSRF, auth
- `assets/css/style.css` the single public stylesheet (design system)
- `assets/js/main.js` the single public script
- `admin/` fully separate admin panel (own includes, CSS, JS)
- `database/` schema + seed data
- `uploads/` admin-uploaded images (PHP execution blocked via .htaccess)

## Managing the Site

All branding (name, tagline, logo, phone, email, address, hours, socials,
footer text, currency, reservation limits) lives in Admin → Settings.
Per-page SEO (meta, OG, robots, verification) lives in Admin → SEO,
including one-click regeneration of robots.txt and sitemap.xml.

## Security Notes

- Passwords hashed with password_hash(); sessions hardened (httponly, samesite,
  regeneration on login, login throttle).
- CSRF tokens on every form; PDO prepared statements everywhere; all output escaped.
- Uploads validated by MIME, extension and size; stored with hashed filenames;
  script execution inside uploads/ is disabled.
- .htaccess blocks directory listings and direct access to system folders.
- Before going live: set APP_DEBUG=false in config/config.php and change the
  admin password.

## Troubleshooting

- Blank page: check MySQL is running and credentials in config/config.php.
- 403 on uploads: ensure uploads/.htaccess is allowed by the host
  (some free hosts block .htaccess; remove that file if needed).
- Styles missing: confirm assets/css/style.css is reachable and CDN access
  (Bootstrap/Google Fonts) is not firewalled.