<?php
/**
 * General site settings, loaded on every page.
 *
 * Database login details will live in backend/config/database.php instead.
 * That file is listed in .gitignore so passwords never reach GitHub.
 */

define('SITE_NAME', 'Book Easy');

// The folder the website pages live in, as seen by the browser (http://localhost/bookeasy/frontend/).
// Every link and image path is built from this, so pages inside /pages or /admin still work.
define('BASE_URL', '/bookeasy/frontend/');

date_default_timezone_set('Asia/Kathmandu');

/*
 * Phone number formats for the country-code dropdown.
 * 'pattern' is a regular expression for the number WITHOUT the country code.
 * The register form gives these to JavaScript, and later PHP will use the
 * same list to check the number again on the server – one list, no copies.
 */
const PHONE_FORMATS = [
    '+977' => ['country' => 'Nepal',          'pattern' => '^9[678]\d{8}$',          'example' => '98XXXXXXXX',  'rule' => '10 digits starting with 96, 97 or 98'],
    '+91'  => ['country' => 'India',          'pattern' => '^[6-9]\d{9}$',           'example' => '9XXXXXXXXX',  'rule' => '10 digits starting with 6, 7, 8 or 9'],
    '+44'  => ['country' => 'United Kingdom', 'pattern' => '^7\d{9}$',               'example' => '7XXXXXXXXX',  'rule' => '10 digits starting with 7 (leave out the first 0)'],
    '+1'   => ['country' => 'USA / Canada',   'pattern' => '^[2-9]\d{2}[2-9]\d{6}$', 'example' => '2025550123',  'rule' => '10 digits, e.g. 2025550123'],
];
