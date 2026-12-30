# HireSwipe
Needs PHP 8.2+ (pdo_mysql, fileinfo) and MySQL 8 or MariaDB.

## XAMPP / WAMP / MAMP
1. Copy this folder into `htdocs` (WAMP: `www`).
2. In phpMyAdmin, Import `hireswipe.sql` (creates the `hireswipe_app` database, tables and demo data).
3. Check `config.php`. MAMP usually uses port 8889 and password root.
4. Open http://localhost/hireswipe and set APP_URL in `config.php` to that address.

## Without Apache (Windows, macOS, Linux)
Run `php -S localhost:8000 router.php` in this folder.
Ubuntu packages: `sudo apt install php-cli php-mysql mariadb-server`, and create a database user with a password.

## Demo accounts
employer@demo.test and candidate@demo.test, password Demo@12345. Delete them before going live.

## Going live
Use HTTPS, set DEV to 0 and APP_URL to your domain, use a dedicated database user, and configure PHP mail.
On Apache, AllowOverride must be on so .htaccess files apply. On Nginx, deny /includes, /uploads, config.php, router.php, *.sql and *.md.
`uploads/` must be writable by PHP.
