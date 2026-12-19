<?php
/**
 * Book Easy – One booking: trip details, status and its payments
 * URL: http://localhost/bookeasy/frontend/pages/booking.php?ref=BE-2026-00012
 * PREVIEW: sample bookings until Phase 8. In Phase 8 the booking is looked up
 * with "WHERE booking_ref = ? AND user_id = ?", so nobody can open another
 * user's booking by changing the reference in the URL.
 */
require_once __DIR__ . '/../../backend/config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../../backend/includes/packages.php';
require_once __DIR__ . '/../../backend/includes/session.php';
require_once __DIR__ . '/../../backend/includes/itinerary.php';
require_once __DIR__ . '/../../backend/includes/account.php';

startSecureSession();

$booking = getUserBooking($_GET['ref'] ?? null);

if ($booking === null) {
    http_response_code(404);
    $pageTitle = 'Booking not found – Book Easy';
} else {
    $pageTitle = 'Booking ' . $booking['booking_ref'] . ' – Book Easy';
    $package   = getPackageDetails($booking['package_id']);
    $status    = BOOKING_STATUSES[$booking['status']];
    $tablePayments  = getUserPayments($booking['booking_ref']);
    $showBookingRef = false;

    $tripQuery = http_build_query([
        'id'          => $booking['package_id'],
        'travel_date' => $booking['travel_date'],
        'travellers'  => $booking['num_travellers'],
    ]);
    // Customising only makes sense for trips that have not happened or been cancelled
    $canCustomise = $booking['is_upcoming'] && $package !== null && isCustomisable($package);
}

$pageCss        = 'account';
$showSiteNav    = false;
$showSiteFooter = false;
$accountPage    = 'bookings';

require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/account-layout-start.php';
?>

<?php if ($booking === null): ?>

    <div class="empty-state">
        <span class="icon-box"><?= icon('search') ?></span>
        <h1 class="empty-state__title">Booking not found</h1>
        <p>We could not find this booking in your account.</p>
        <a class="btn btn--primary" href="<?= e(url('pages/bookings.php')) ?>">Back to My Bookings</a>
    </div>

<?php else: ?>

    <nav class="breadcrumb" aria-label="Breadcrumb">
        <ol>
            <li><a href="<?= e(url('pages/bookings.php')) ?>">My Bookings</a></li>
            <li aria-current="page"><?= e($booking['booking_ref']) ?></li>
        </ol>
    </nav>

    <header class="account-header">
        <div>
            <h1 class="account-header__title"><?= e($booking['package']['title']) ?></h1>
            <p class="account-header__text">Booking <?= e($booking['booking_ref']) ?> · made on <?= e(date('j M Y', strtotime($booking['created_at']))) ?></p>
        </div>
        <?= statusBadge($booking['status'], $status['label']) ?>
    </header>

    <div class="booking-layout">
        <section class="panel" aria-labelledby="trip-title">
            <div class="booking-trip">
                <img src="<?= e(asset('images/destinations/' . $booking['package']['image'])) ?>" alt=""
                     width="240" height="160" loading="lazy">
                <div>
                    <h2 class="panel__title" id="trip-title">Trip details</h2>
                    <dl class="facts">
                        <div><dt>Dates</dt>
                            <dd><?= e(date('D j M Y', strtotime($booking['travel_date']))) ?>
                                <?php if ($booking['end_date'] !== $booking['travel_date']): ?>
                                    – <?= e(date('D j M Y', strtotime($booking['end_date']))) ?>
                                <?php endif; ?>
                            </dd></div>
                        <div><dt>Duration</dt><dd><?= e(formatDuration((int) $booking['package']['duration_days'])) ?></dd></div>
                        <div><dt>Destination</dt><dd><?= e($booking['package']['destination']) ?></dd></div>
                        <div><dt>Travellers</dt><dd><?= (int) $booking['num_travellers'] ?></dd></div>
                        <div><dt>Total</dt><dd><strong><?= e(formatPrice($booking['total_price'])) ?></strong></dd></div>
                    </dl>
                    <p class="booking-trip__links">
                        <a class="btn btn--outline btn--sm" href="<?= e(url('pages/package-details.php?' . $tripQuery)) ?>#itinerary">View Itinerary</a>
                        <?php if ($canCustomise): ?>
                            <a class="btn btn--primary btn--sm" href="<?= e(url('pages/customise-itinerary.php?' . $tripQuery)) ?>">Customise Itinerary</a>
                        <?php endif; ?>
                    </p>
                </div>
            </div>
        </section>

        <section class="panel status-panel status-panel--<?= e($booking['status']) ?>" aria-labelledby="status-title">
            <h2 class="panel__title" id="status-title">Booking status</h2>
            <p class="status-panel__label"><?= statusBadge($booking['status'], $status['label']) ?></p>
            <p><?= e($status['text']) ?></p>
            <?php if ($booking['is_upcoming']): ?>
                <p class="status-panel__countdown">
                    <?= $booking['days_until'] === 0 ? 'Your trip starts today.' : 'Your trip starts in ' . $booking['days_until'] . ' ' . ($booking['days_until'] === 1 ? 'day' : 'days') . '.' ?>
                </p>
            <?php endif; ?>
        </section>
    </div>

    <section class="panel" aria-labelledby="payments-title">
        <div class="panel__head">
            <h2 class="panel__title" id="payments-title">Payments for this booking</h2>
        </div>
        <?php if ($tablePayments): ?>
            <?php include __DIR__ . '/../includes/payments-table.php'; ?>
        <?php else: ?>
            <p class="empty-panel__text">No payments for this booking yet.</p>
        <?php endif; ?>
    </section>

<?php endif; ?>

<?php
require __DIR__ . '/../includes/account-layout-end.php';
require __DIR__ . '/../includes/footer.php';
?>
