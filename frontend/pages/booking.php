<?php
/**
 * Book Easy – One booking: trip details, status, itinerary and payments
 * URL: http://localhost/bookeasy/frontend/pages/booking.php?ref=BE-2026-00012
 *
 * The booking is looked up with "WHERE booking_ref = ? AND user_id = ?", so
 * nobody can open another user's booking by changing the reference in the URL.
 * Unpaid (pending) bookings can be paid or cancelled from here.
 */
require_once __DIR__ . '/../../backend/config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../../backend/includes/bookings.php';
require_once __DIR__ . '/../../backend/handlers/booking.php';

$user    = requireLogin();
$booking = getUserBooking($_GET['ref'] ?? null);
$formError = '';

if ($booking === null) {
    http_response_code(404);
    $pageTitle = 'Booking not found – Book Easy';
} else {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'cancel') {
        $formError = handleCancelForm($user, $booking, $_POST); // redirects when it works
    }

    $pageTitle = 'Booking ' . $booking['booking_ref'] . ' – Book Easy';
    $package   = getPackageDetails($booking['package_id']); // null if the tour was withdrawn
    $status    = BOOKING_STATUSES[$booking['status']];
    $tablePayments  = getUserPayments($booking['booking_ref']);
    $showBookingRef = false;

    // The customer's own itinerary, stored with the booking (booking_activities)
    $planDays = [];
    $changeCount = 0;
    if ($package !== null) {
        $plan        = getBookingPlan($package, $booking['booking_id']);
        $planDays    = buildPlanDays($package, $plan);
        $changeCount = countPlanChanges($package, $plan);
    }
    // Customising only makes sense for trips that have not happened or been cancelled
    $canCustomise = $booking['is_upcoming'] && $package !== null && isCustomisable($package);
    $isPending    = $booking['status'] === 'pending';
}

$pageCss        = 'account';
$pageScripts    = ['account'];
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

    <?php if ($formError): ?>
        <div class="form-message form-message--error" role="alert"><?= e($formError) ?></div>
    <?php endif; ?>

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
                        <div><dt>Duration</dt><dd><?= e(formatDuration($booking['package']['duration_days'])) ?></dd></div>
                        <div><dt>Destination</dt><dd><?= e($booking['package']['destination']) ?></dd></div>
                        <div><dt>Travellers</dt><dd><?= $booking['num_travellers'] ?></dd></div>
                        <div><dt>Total</dt><dd><strong><?= e(formatPrice($booking['total_price'])) ?></strong></dd></div>
                    </dl>
                    <?php if ($canCustomise): ?>
                        <p class="booking-trip__links">
                            <a class="btn btn--outline btn--sm" href="<?= e(url('pages/customise-itinerary.php?booking=' . urlencode($booking['booking_ref']))) ?>">Customise Itinerary</a>
                        </p>
                    <?php endif; ?>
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

            <?php if ($isPending): ?>
                <div class="status-panel__actions">
                    <a class="btn btn--primary btn--block" href="<?= e(url('pages/payment.php?ref=' . urlencode($booking['booking_ref']))) ?>">Pay now</a>
                    <form method="post" action="<?= e(url('pages/booking.php?ref=' . urlencode($booking['booking_ref']))) ?>"
                          data-confirm="Cancel booking <?= e($booking['booking_ref']) ?>? This cannot be undone.">
                        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                        <button class="link-button status-panel__cancel" type="submit" name="action" value="cancel">Cancel booking</button>
                    </form>
                </div>
            <?php endif; ?>
        </section>
    </div>

    <?php if ($planDays): ?>
        <section class="panel" id="itinerary" aria-labelledby="itinerary-title">
            <div class="panel__head">
                <h2 class="panel__title" id="itinerary-title">Your itinerary</h2>
                <span class="panel__note">
                    <?= $changeCount === 0 ? 'Original plan' : $changeCount . ' ' . ($changeCount === 1 ? 'change' : 'changes') . ' from the original' ?>
                </span>
            </div>
            <ol class="plan-list">
                <?php foreach ($planDays as $day): ?>
                    <li class="plan-list__day">
                        <p class="plan-list__date">
                            Day <?= $day['day_number'] ?> ·
                            <?= e(date('D j M', strtotime($booking['travel_date'] . ' +' . ($day['day_number'] - 1) . ' days'))) ?> ·
                            <?= e($day['base']) ?>
                        </p>
                        <h3 class="plan-list__title"><?= e($day['title']) ?></h3>
                        <ul>
                            <?php foreach ($day['activities'] as $activity): ?>
                                <li>
                                    <span class="plan-list__time"><?= e($activity['start_time']) ?></span>
                                    <?= e($activity['name']) ?>
                                    <?php if ($activity['original_day'] !== $day['day_number']): ?>
                                        <span class="plan-list__moved">moved from Day <?= $activity['original_day'] ?></span>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                <?php endforeach; ?>
            </ol>
        </section>
    <?php endif; ?>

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
