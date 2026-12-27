<?php
/**
 * EXAMPLE of the fixed admin account.
 *
 * 1. Copy this file to backend/config/admin.php (kept out of Git).
 * 2. Choose your own strong password there.
 * 3. Run once:  C:\xampp\php\php.exe backend\database\create-admin.php
 *
 * The website never reads this file. Only create-admin.php does, and it saves
 * the password in MySQL as a hash. Run it again to reset a forgotten password.
 */
const ADMIN_NAME     = 'Admin';
const ADMIN_EMAIL    = 'admin@bookeasy.com.np';
const ADMIN_PASSWORD = 'choose-a-strong-password';
