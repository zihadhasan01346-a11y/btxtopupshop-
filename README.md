# BTX TopUp Shop — PHP + MySQL starter

This is a starter website. It includes registration/login, a demo Free Fire package list,
top-up order submission, wallet display, manual add-money requests, and basic admin pages.

IMPORTANT:
- Demo package prices are examples. Change them before using the site.
- Orders remain pending until an admin updates them. This code does NOT deliver diamonds.
- Add-money requests are manual review only. This code does NOT process bKash/Nagad/Rocket payments.
- Never ask customers for payment PINs or OTPs. Real automated payments need an authorized
  payment provider and server-side verification. Ask a parent/guardian or responsible adult
  to help with any real merchant/payment account.

## Setup
1. Create a MySQL database and database user on a PHP host.
2. Copy `config.example.php` to `config.php`; enter database details and a long random APP_KEY.
3. Import `schema.sql` into the database using phpMyAdmin or your host's database tool.
4. Upload all project files to your PHP host (PHP 8.1+ with PDO MySQL).
5. Open `/install-admin.php` once and create the first admin with a strong password.
6. DELETE `install-admin.php` immediately after creating the admin.
7. Open the site, register a customer account, and test.

For Railway, use a PHP deployment/container and a MySQL service. Configure DB_HOST,
DB_PORT, DB_NAME, DB_USER, DB_PASS and APP_KEY as environment variables. A plain static
HTML deployment will not run this PHP project.
