<?php
declare(strict_types=1);
session_start();
$cfgPath = __DIR__ . '/config.php';
$cfg = require (file_exists($cfgPath) ? $cfgPath : __DIR__ . '/config.example.php');

function db(): PDO {
    global $cfg;
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;
    $dsn = "mysql:host={$cfg['db_host']};port={$cfg['db_port']};dbname={$cfg['db_name']};charset=utf8mb4";
    $pdo = new PDO($dsn, $cfg['db_user'], $cfg['db_pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}
function e(string $v): string { return htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function csrf(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function check_csrf(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(400); exit('Invalid request. Reload the page and try again.');
    }
}
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function require_login(): void {
    if (!current_user()) { header('Location: login.php'); exit; }
}
function require_admin(): void {
    require_login();
    if ((current_user()['role'] ?? '') !== 'admin') { http_response_code(403); exit('Access denied'); }
}
function cash(float $amount): string { return '৳' . number_format($amount, 2); }
function flash(string $message): void { $_SESSION['flash'] = $message; }
function show_flash(): void {
    if (!empty($_SESSION['flash'])) {
        echo '<div class="notice">' . e($_SESSION['flash']) . '</div>';
        unset($_SESSION['flash']);
    }
}
function page_start(string $title): void {
    echo '<!doctype html><html lang="bn"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">';
    echo '<title>' . e($title) . ' | BTX TopUp Shop</title><link rel="stylesheet" href="assets/style.css"></head><body>';
    echo '<header><a class="brand" href="index.php">⚡ BTX <span>TopUp Shop</span></a><nav>';
    echo '<a href="topup.php">Top Up</a><a href="add-money.php">Add Money</a><a href="orders.php">Orders</a>';
    if (current_user()) echo '<a href="wallet.php">Wallet</a><a href="logout.php">Logout</a>';
    else echo '<a href="login.php">Login</a><a href="register.php">Register</a>';
    if (current_user() && current_user()['role'] === 'admin') echo '<a href="admin/index.php">Admin</a>';
    echo '</nav></header><main>'; show_flash();
}
function page_end(): void {
    echo '</main><footer>BTX TopUp Shop · Demo storefront · Customer support</footer></body></html>';
}
