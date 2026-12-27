<?php
/**
 * Book Easy – create the fixed admin account (or reset its password)
 *
 * Run from the project folder:
 *   C:\xampp\php\php.exe backend\database\create-admin.php
 *
 * There is no "register as admin" page on the website: this script, run on the
 * computer itself, is the only way to get an admin account.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$adminFile = __DIR__ . '/../config/admin.php';
if (!is_file($adminFile)) {
    exit("Missing backend/config/admin.php. Copy admin.example.php and choose a password first.\n");
}

require_once __DIR__ . '/../config/config.php';
require_once $adminFile;
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/validation.php';

// Same password rules as every other account
$errors = validateNewPassword(ADMIN_PASSWORD, ADMIN_PASSWORD);
if ($errors) {
    exit('Password in admin.php: ' . implode(' ', $errors) . "\n");
}

$email = mb_strtolower(ADMIN_EMAIL);
$hash  = password_hash(ADMIN_PASSWORD, PASSWORD_DEFAULT);
$user  = dbQuery('SELECT user_id, role FROM users WHERE email = ?', [$email])->fetch();

if ($user && $user['role'] !== 'admin') {
    // Never turn a customer's account into an admin by accident
    exit("A customer account already uses $email. Choose another ADMIN_EMAIL.\n");
}

if ($user) {
    dbQuery('UPDATE users SET full_name = ?, password_hash = ? WHERE user_id = ?', [ADMIN_NAME, $hash, $user['user_id']]);
    echo "Admin password updated for $email.\n";
} else {
    dbQuery("INSERT INTO users (full_name, email, password_hash, role) VALUES (?, ?, ?, 'admin')", [ADMIN_NAME, $email, $hash]);
    echo "Admin account created: $email\n";
}
