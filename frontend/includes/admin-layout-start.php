<?php
/**
 * Opening part of every admin page: the navy sidebar, then the main area.
 * Uses the same building blocks as the customer account pages (account.css),
 * with the admin colours from admin.css. Close it with account-layout-end.php.
 *
 * Set before including:
 *   $adminPage – which menu item to highlight, e.g. 'dashboard'
 */
$adminPage  = $adminPage ?? '';
$adminFlash = takeFlash();

// Each management page is added here when it is built, so no link is ever broken
$adminLinks = [
    'dashboard' => ['label' => 'Overview', 'icon' => 'grid', 'href' => url('admin/dashboard.php')],
];
?>
<div class="account admin">
    <aside class="account-sidebar">
        <div>
            <a class="logo" href="<?= e(url('admin/dashboard.php')) ?>" aria-label="Book Easy admin dashboard">
                <span class="logo__mark"><?= icon('logo') ?></span>
                <span>Book<span class="logo__accent">Easy</span></span>
            </a>
            <span class="admin-tag">Admin panel</span>
        </div>

        <nav class="account-nav" aria-label="Admin menu">
            <ul>
                <?php foreach ($adminLinks as $key => $link): ?>
                    <li>
                        <a class="account-nav__link<?= $key === $adminPage ? ' is-active' : '' ?>"
                           href="<?= e($link['href']) ?>" <?= $key === $adminPage ? 'aria-current="page"' : '' ?>>
                            <?= icon($link['icon']) ?><?= e($link['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <div class="account-sidebar__links">
            <a class="account-sidebar__back" href="<?= e(url('index.php')) ?>"><?= icon('arrow-left') ?>View website</a>
            <form action="<?= e(url('pages/logout.php')) ?>" method="post">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <button class="account-sidebar__back account-sidebar__logout" type="submit"><?= icon('logout') ?>Log out</button>
            </form>
        </div>
    </aside>

    <main class="account__main" id="main">
        <?php if ($adminFlash): ?>
            <div class="form-message form-message--<?= e($adminFlash['type']) ?>" role="status"><?= e($adminFlash['message']) ?></div>
        <?php endif; ?>
