<?php
/**
 * Opening part of every account page (dashboard, bookings, profile):
 * the left sidebar menu, then the start of the main area with the preview notice.
 * Close it with account-layout-end.php.
 *
 * Set before including:
 *   $accountPage – which menu item to highlight: 'dashboard', 'bookings' or 'profile'
 */
$accountPage = $accountPage ?? '';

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

        <a class="account-sidebar__back" href="<?= e(url('index.php')) ?>"><?= icon('arrow-left') ?>Back to website</a>
    </aside>

    <main class="account__main" id="main">
        <?php if (ACCOUNT_IS_PREVIEW): ?>
            <!-- Honest notice until login and bookings are connected (Phase 8) -->
            <div class="preview-notice" role="note">
                <?= icon('info') ?>
                <p>
                    <strong>Preview with sample data.</strong>
                    Login is not connected yet, so the account details, bookings and payments shown here are examples
                    to review the layout; nothing was booked or paid. Saved itineraries and profile changes are real
                    and kept for this browser session.
                </p>
            </div>
        <?php endif; ?>
