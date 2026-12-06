# Ngurdam Honey — XAMPP Edition

Standalone PHP 8.3+ and MySQL website, independent of the React/Lovable website and its managed backend.

## First launch on Windows XAMPP

1. Extract the `ngurdam-honey` folder into `C:\xampp\htdocs\ngurdam-honey`.
2. In the XAMPP Control Panel, start **Apache** and **MySQL**.
3. Open `http://localhost/ngurdam-honey/` in a browser. The local setup page opens automatically.
4. Enter the XAMPP MySQL connection (normally host `127.0.0.1`, port `3306`, username `root`, and an empty password unless you changed it), then choose the first administrator's name, email, and a password of at least 12 characters.
5. Select **Create local site**. Setup creates a new, empty `ngurdam_honey` database, loads the SQL schema and public starter catalog, and then locks the installer.

The installer refuses to use a database that already contains tables. It does not connect to the live website or copy accounts, orders, newsletter signups, audit records, or payment data. The local product catalog starts with no stock quantity; enter local inventory in the Admin area before accepting orders.

## Requirements

- PHP 8.3 or later with `pdo_mysql`, `mbstring`, `fileinfo`, and `openssl` enabled.
- MySQL 8.0+ or MariaDB 10.6+.
- Apache `mod_rewrite` and `.htaccess` overrides enabled.
- Writable `config/` and `storage/` directories during first-time setup; on Windows XAMPP they are normally writable by the local Apache process.

## Local security notes

- The first administrator is created through the browser setup; there are no seeded staff passwords.
- Passwords use PHP's `password_hash`; forms are CSRF-protected; SQL uses PDO prepared statements.
- Customer self-registration can only create the `customer` role. Staff roles are assigned inside the Admin area.
- Guest order tracking uses a random access token, stored only as a hash, expiring after 90 days.
- Checkout totals and available stock are revalidated on the server inside a database transaction.
- Keep this local installation on a trusted machine. Before any internet hosting, configure HTTPS, secure database credentials, backups, email delivery, and production server rules.

## Project map

- `index.php`, `install.php` — front controller and one-time browser installer.
- `app/` — database, request helpers, authentication, business logic, and authorization.
- `config/` — installer-generated local connection settings (excluded from the ZIP).
- `database/schema.sql`, `database/seed.sql` — complete local schema and public-only starter data.
- `assets/` — self-contained photography, product imagery, styles, and browser scripts.
- `views/` — shared storefront, customer, Admin, and Moderator screens.
- `storage/` — local runtime files; protected from direct web access.