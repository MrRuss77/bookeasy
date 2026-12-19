<?php
/**
 * Opening part of every account page (dashboard, bookings, profile):
 * the left sidebar menu, then the start of the main area with the preview notice.
 * Close it with account-layout-end.php.
 *
 * Set before including:
 *   $accountPage – which menu item to highlight: 'dashboard', 'bookings' or 'profile'
 * It also shows any one-time message ("Booking created" ...) from setFlash().
 */
$accountPage  = $accountPage ?? '';
$accountFlash = takeFlash();

$accountLinks = [
    'dashboard'   => ['label' => 'Dashboard',         'icon' => 'grid',        'href' => url('pages/dashboard.php')],
    'bookings'    => ['label' => 'My Bookings',       'icon' => 'bookmark',    'href' => url('pages/bookings.php')],
    'itineraries' => ['label' => 'Saved Itineraries', 'icon' => 'route',       'href' => url('pages/dashboard.php#saved-itineraries')],
    'payments'    => ['label' => 'Payment History',   'icon' => 'credit-card', 'href' => url('pages/dashboard.php#payment-history')],
    'profile'     => ['label' => 'Profile',           'icon' => 'user',        'href' => url('pages/profile.php')],
];
?>
<div class="account">
    <aside class="account-sidebar">
        <a class="logo" href="<?= e(url('index.php')) ?>" aria-label="Book Easy home">
            <span class="logo__mark"><?= icon('logo') ?></span>
            <span>Book<span class="logo__accent">Easy</span></span>
        </a>

        <nav class="account-nav" aria-label="Account menu">
            <p class="account-nav__heading">Menu</p>
            <ul>
                <?php foreach ($accountLinks as $key => $link): ?>
                    <li>
                        <a class="account-nav__link<?= $key === $accountPage ? ' is-active' : '' ?>"
                           href="<?= e($link['href']) ?>" <?= $key === $accountPage ? 'aria-current="page"' : '' ?>>
                            <?= icon($link['icon']) ?><?= e($link['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <div class="help-box">
            <?= icon('headphones') ?>
            <p class="help-box__title">Need help with a trip?</p>
            <p class="help-box__text">Our travel team is happy to help.</p>
            <a class="btn btn--sky btn--sm" href="<?= e(url('index.php#contact')) ?>">Contact Support</a>
        </div>

        <div class="account-sidebar__links">
            <a class="account-sidebar__back" href="<?= e(url('index.php')) ?>"><?= icon('arrow-left') ?>Back to website</a>
            <form action="<?= e(url('pages/logout.php')) ?>" method="post">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <button class="account-sidebar__back account-sidebar__logout" type="submit"><?= icon('logout') ?>Log out</button>
            </form>
        </div>
    </aside>

    <main class="account__main" id="main">
        <?php if ($accountFlash): ?>
            <div class="form-message form-message--<?= e($accountFlash['type']) ?>" role="status"><?= e($accountFlash['message']) ?></div>
        <?php endif; ?>
