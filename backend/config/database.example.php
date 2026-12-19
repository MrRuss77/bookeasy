<?php
/**
 * Database login details – EXAMPLE.
 *
 * To set up the project on a new computer:
 *   1. Copy this file to database.php (same folder). database.php is in
 *      .gitignore, so the real password never reaches GitHub.
 *   2. Create a MySQL user that can only use the bookeasy database
 *      (in phpMyAdmin → SQL, or the mysql command line as root):
 *        CREATE USER 'bookeasy_app'@'localhost' IDENTIFIED BY 'choose-a-long-password';
 *        GRANT SELECT, INSERT, UPDATE, DELETE ON bookeasy.* TO 'bookeasy_app'@'localhost';
 *   3. Put that password below.
 */
define('DB_HOST', 'localhost');
define('DB_NAME', 'bookeasy');
define('DB_USER', 'bookeasy_app');
define('DB_PASS', 'choose-a-long-password');
