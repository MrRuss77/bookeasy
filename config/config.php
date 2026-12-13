<?php
/**
 * General site settings, loaded on every page.
 *
 * Database login details will live in config/database.php instead.
 * That file is listed in .gitignore so passwords never reach GitHub.
 */

define('SITE_NAME', 'Book Easy');

// The folder the site lives in, as seen by the browser (http://localhost/bookeasy/).
// Every link and image path is built from this, so pages inside /pages or /admin still work.
define('BASE_URL', '/bookeasy/');

date_default_timezone_set('Asia/Kathmandu');
