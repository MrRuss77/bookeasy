<?php
/**
 * Shared page header: <head>, opening <body> and the navigation bar.
 *
 * A page can set these variables BEFORE including this file:
 *   $pageTitle   - text shown in the browser tab
 *   $pageCss     - extra stylesheet for this page only, e.g. 'home' loads assets/css/home.css
 *                  (or a list: ['account', 'admin'])
 *   $activePage  - which nav link to highlight: 'home', 'destinations', 'packages', 'about', 'contact'
 *   $pageScripts - extra JS files for this page (used by footer.php)
 *   $showSiteNav - set to false to hide the navbar (login/register pages)
 */
// Settings live in the backend folder: frontend/includes -> ../../backend/config
require_once __DIR__ . '/../../backend/config/config.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/../../backend/includes/auth.php';

// Security headers (sent before any HTML):
//   nosniff        – the browser must not guess file types (stops some script tricks)
//   frame DENY     – other sites cannot show our pages in a hidden frame ("clickjacking")
//   referrer       – other sites only see our domain, not full addresses with booking refs
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');

$loggedInUser = currentUser();

$pageTitle  = $pageTitle  ?? SITE_NAME;
$activePage = $activePage ?? '';
$showSiteNav = $showSiteNav ?? true;

// One list of links, so the menu only has to be changed in one place.
$navLinks = [
    'home'         => ['label' => 'Home',          'href' => url('index.php')],
    'destinations' => ['label' => 'Destinations',  'href' => url('index.php#destinations')],
    'packages'     => ['label' => 'Tour Packages', 'href' => url('pages/packages.php')],
    'about'        => ['label' => 'About Us',      'href' => url('index.php#why-us')],
    'contact'      => ['label' => 'Contact',       'href' => url('index.php#contact')],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Book Easy – plan, customise and book tour packages across Nepal.">
    <title><?= e($pageTitle) ?></title>

    <!-- Fonts: Poppins for headings, Inter for body text (same as the Figma design) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700&display=swap">

    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
    <?php foreach ((array) ($pageCss ?? []) as $cssFile): ?>
        <link rel="stylesheet" href="<?= e(asset('css/' . $cssFile . '.css')) ?>">
    <?php endforeach; ?>
</head>
<body>
    <!-- Lets keyboard users jump past the menu straight to the content -->
    <a class="skip-link" href="#main">Skip to main content</a>

    <?php if ($showSiteNav): ?>
    <header class="site-header">
        <nav class="navbar container" aria-label="Main navigation">
            <a class="logo" href="<?= e(url('index.php')) ?>" aria-label="Book Easy home">
                <span class="logo__mark"><?= icon('logo') ?></span>
                <span>Book<span class="logo__accent">Easy</span></span>
            </a>

            <!-- Hamburger button: only visible on small screens (see style.css) -->
            <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="nav-menu" aria-label="Open menu">
                <?= icon('menu', 'icon nav-toggle__open') ?>
                <?= icon('close', 'icon nav-toggle__close') ?>
            </button>

            <div class="nav-menu" id="nav-menu">
                <ul class="nav-links">
                    <?php foreach ($navLinks as $key => $link): ?>
                        <li>
                            <a class="nav-link<?= $key === $activePage ? ' is-active' : '' ?>"
                               href="<?= e($link['href']) ?>"
                               <?= $key === $activePage ? 'aria-current="page"' : '' ?>>
                                <?= e($link['label']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <div class="nav-actions">
                    <?php if ($loggedInUser): ?>
                        <?php if (isAdmin($loggedInUser)): ?>
                            <a class="btn btn--primary btn--sm" href="<?= e(url('admin/dashboard.php')) ?>">Admin Panel</a>
                        <?php else: ?>
                            <a class="btn btn--primary btn--sm" href="<?= e(url('pages/dashboard.php')) ?>">My Dashboard</a>
                        <?php endif; ?>
                        <!-- Logging out changes data, so it is a POST form with a CSRF token, not a link -->
                        <form action="<?= e(url('pages/logout.php')) ?>" method="post">
                            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                            <button class="btn btn--outline btn--sm" type="submit">Log out</button>
                        </form>
                    <?php else: ?>
                        <a class="btn btn--outline btn--sm" href="<?= e(url('pages/login.php')) ?>">Login</a>
                        <a class="btn btn--primary btn--sm" href="<?= e(url('pages/register.php')) ?>">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
    </header>
    <?php endif; ?>
