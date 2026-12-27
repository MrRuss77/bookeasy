<?php
/**
 * Book Easy – Admin dashboard
 * URL: http://127.0.0.1/bookeasy/frontend/admin/dashboard.php
 *
 * Totals and the newest bookings, read live from MySQL (backend/includes/admin.php).
 */
require_once __DIR__ . '/../../backend/config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../../backend/includes/admin.php';

$admin  = requireAdmin();   // must stay first: keeps everyone else out
$totals = getAdminTotals();
$recentBookings = getRecentBookings(5);

$cards = [
    ['label' => 'Total users',         'number' => $totals['users'],    'icon' => 'users',       'note' => $totals['users_this_month'] . ' joined this month'],
    ['label' => 'Total tour packages', 'number' => $totals['packages'], 'icon' => 'box',         'note' => $totals['packages_active'] . ' active on the website'],
    ['label' => 'Total bookings',      'number' => $totals['bookings'], 'icon' => 'bookmark',    'note' => $totals['bookings_pending'] . ' waiting for payment'],
    // Honest label: until a real provider is connected, paid amounts are test money
    ['label' => 'Total payments',      'number' => $totals['payments'], 'icon' => 'credit-card',
     'note'  => formatPrice($totals['paid_amount']) . ' paid' . ($totals['real_payments'] === 0 ? ' (test mode)' : '')],
];

$pageTitle      = 'Admin dashboard – Book Easy';
$pageCss        = ['account', 'admin'];
$showSiteNav    = false;
$showSiteFooter = false;
$adminPage      = 'dashboard';

require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/admin-layout-start.php';
?>

<header class="account-header">
    <div>
        <h1 class="account-header__title">Dashboard Overview</h1>
        <p class="account-header__text"><?= e(date('l, j F Y')) ?></p>
    </div>
    <div class="admin-user">
        <span class="avatar avatar--sm" aria-hidden="true"><?= e(getInitials($admin['full_name'])) ?></span>
        <p><strong><?= e($admin['full_name']) ?></strong><span><?= e($admin['email']) ?></span></p>
    </div>
</header>

<ul class="admin-stats">
    <?php foreach ($cards as $card): ?>
        <li class="panel admin-stat">
            <span class="admin-stat__label"><?= e($card['label']) ?></span>
            <span class="icon-box"><?= icon($card['icon']) ?></span>
            <strong class="admin-stat__number"><?= e(number_format($card['number'])) ?></strong>
            <span class="admin-stat__note"><?= e($card['note']) ?></span>
        </li>
    <?php endforeach; ?>
</ul>

<section class="panel" aria-labelledby="recent-title">
    <div class="panel__head">
        <h2 class="panel__title" id="recent-title">Recent bookings</h2>
    </div>
    <?php if ($recentBookings): ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th scope="col">Ref</th>
                        <th scope="col">Customer</th>
                        <th scope="col">Package</th>
                        <th scope="col">Travel date</th>
                        <th scope="col">Amount</th>
                        <th scope="col">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentBookings as $booking): ?>
                        <tr>
                            <td class="data-table__ref"><?= e($booking['booking_ref']) ?></td>
                            <td><?= e($booking['customer']) ?></td>
                            <td><?= e($booking['package_title']) ?></td>
                            <td><?= e(date('j M Y', strtotime($booking['travel_date']))) ?></td>
                            <td><?= e(formatPrice($booking['total_price'])) ?></td>
                            <td><?= statusBadge($booking['status'], BOOKING_STATUSES[$booking['status']]['label']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="empty-panel__text">No bookings yet.</p>
    <?php endif; ?>
</section>

<?php
require __DIR__ . '/../includes/account-layout-end.php';
require __DIR__ . '/../includes/footer.php';
?>
