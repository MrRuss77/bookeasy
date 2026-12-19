<?php
/**
 * Book Easy – My Bookings (all bookings with status filter tabs)
 * URL: http://localhost/bookeasy/frontend/pages/bookings.php?status=upcoming
 * PREVIEW: sample bookings until Phase 8.
 */
require_once __DIR__ . '/../../backend/config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../../backend/includes/packages.php';
require_once __DIR__ . '/../../backend/includes/session.php';
require_once __DIR__ . '/../../backend/includes/account.php';

startSecureSession();

// The filter must be one of the known tabs; anything else shows "All"
$filter = $_GET['status'] ?? 'all';
$filter = (is_string($filter) && isset(BOOKING_FILTERS[$filter])) ? $filter : 'all';

$allBookings   = getUserBookings();
$tableBookings = filterBookings($allBookings, $filter);

$pageTitle      = 'My Bookings – Book Easy';
$pageCss        = 'account';
$showSiteNav    = false;
$showSiteFooter = false;
$accountPage    = 'bookings';

require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/account-layout-start.php';
?>

<header class="account-header">
    <div>
        <h1 class="account-header__title">My Bookings</h1>
        <p class="account-header__text">All your tour bookings and their status.</p>
    </div>
    <a class="btn btn--primary" href="<?= e(url('pages/packages.php')) ?>">Browse Packages</a>
</header>

<section class="panel" aria-labelledby="bookings-title">
    <h2 class="visually-hidden" id="bookings-title">Bookings</h2>

    <!-- Filter tabs are plain links, so they work without JavaScript and can be bookmarked -->
    <nav class="filter-tabs" aria-label="Filter bookings by status">
        <?php foreach (BOOKING_FILTERS as $value => $label): ?>
            <?php $count = count(filterBookings($allBookings, $value)); ?>
            <a class="filter-tabs__link<?= $value === $filter ? ' is-active' : '' ?>"
               href="<?= e(url('pages/bookings.php' . ($value === 'all' ? '' : '?status=' . $value))) ?>"
               <?= $value === $filter ? 'aria-current="page"' : '' ?>>
                <?= e($label) ?> <span class="filter-tabs__count"><?= $count ?></span>
            </a>
        <?php endforeach; ?>
    </nav>

    <?php if ($tableBookings): ?>
        <?php include __DIR__ . '/../includes/bookings-table.php'; ?>
    <?php else: ?>
        <p class="empty-panel__text">No <?= e(mb_strtolower(BOOKING_FILTERS[$filter])) ?> bookings.</p>
    <?php endif; ?>

    <!-- What each status means -->
    <dl class="status-help">
        <?php foreach (BOOKING_STATUSES as $status => $info): ?>
            <div>
                <dt><?= statusBadge($status, $info['label']) ?></dt>
                <dd><?= e($info['text']) ?></dd>
            </div>
        <?php endforeach; ?>
    </dl>
</section>

<?php
require __DIR__ . '/../includes/account-layout-end.php';
require __DIR__ . '/../includes/footer.php';
?>
