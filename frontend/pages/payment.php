<?php
/**
 * Book Easy – Pay for a booking (TEST MODE)
 * URL: http://localhost/bookeasy/frontend/pages/payment.php?ref=BE-2026-00001
 *
 * HONEST NOTE: there is no real payment gateway yet, so no money is ever taken.
 * The page says so clearly, every payment is saved with is_test = 1 and a
 * "TEST-" transaction id, and the "Simulate a failed payment" button shows
 * what happens when a payment does not go through.
 */
require_once __DIR__ . '/../../backend/config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../../backend/includes/bookings.php';
require_once __DIR__ . '/../../backend/handlers/booking.php';

$user    = requireLogin();
$booking = getUserBooking($_GET['ref'] ?? null);
$formError = '';
$chosenMethod = 'khalti';

if ($booking !== null && $booking['status'] !== 'pending') {
    // Already paid or cancelled: nothing to pay here
    redirectTo(BASE_URL . 'pages/booking.php?ref=' . urlencode($booking['booking_ref']));
}

if ($booking === null) {
    http_response_code(404);
    $pageTitle = 'Booking not found – Book Easy';
} else {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $chosenMethod = is_string($_POST['method'] ?? null) && isset(PAYMENT_METHODS[$_POST['method']]) ? $_POST['method'] : 'khalti';
        $formError = handlePaymentForm($user, $booking, $_POST); // redirects when it works
    }
    $pageTitle = 'Pay for ' . $booking['booking_ref'] . ' – Book Easy';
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
            <li><a href="<?= e(url('pages/booking.php?ref=' . urlencode($booking['booking_ref']))) ?>"><?= e($booking['booking_ref']) ?></a></li>
            <li aria-current="page">Payment</li>
        </ol>
    </nav>

    <header class="account-header">
        <div>
            <h1 class="account-header__title">Payment</h1>
            <p class="account-header__text"><?= e($booking['package']['title']) ?> · <?= e(date('D j M Y', strtotime($booking['travel_date']))) ?> · <?= $booking['num_travellers'] ?> <?= $booking['num_travellers'] === 1 ? 'traveller' : 'travellers' ?></p>
        </div>
    </header>

    <ol class="steps" aria-label="Booking steps">
        <li class="is-done">Choose date</li>
        <li class="is-done">Review</li>
        <li class="is-current" aria-current="step">Pay</li>
    </ol>

    <div class="test-notice" role="note">
        <?= icon('info') ?>
        <p><strong>Test mode – no money is taken.</strong>
            Book Easy is not connected to a real payment provider yet. Choosing a method and pressing Pay records a
            <em>test</em> payment, so you can see how confirmed bookings and payment history work.</p>
    </div>

    <?php if ($formError): ?>
        <div class="form-message form-message--error" role="alert"><?= e($formError) ?></div>
    <?php endif; ?>

    <div class="booking-layout">
        <section class="panel" aria-labelledby="method-title">
            <h2 class="panel__title" id="method-title">Choose how to pay</h2>
            <form method="post" action="<?= e(url('pages/payment.php?ref=' . urlencode($booking['booking_ref']))) ?>" id="payment-form">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <fieldset class="pay-methods">
                    <legend class="visually-hidden">Payment method</legend>
                    <?php foreach (PAYMENT_METHODS as $value => $label): ?>
                        <label class="pay-method">
                            <input type="radio" name="method" value="<?= e($value) ?>" <?= $value === $chosenMethod ? 'checked' : '' ?>>
                            <span class="pay-method__name"><?= e($label) ?></span>
                            <span class="pay-method__text">Digital wallet (test)</span>
                        </label>
                    <?php endforeach; ?>
                </fieldset>
                <button class="btn btn--primary btn--block" type="submit" name="action" value="pay">
                    Pay <?= e(formatPrice($booking['total_price'])) ?> (test)
                </button>
                <button class="link-button pay-fail" type="submit" name="action" value="fail">Simulate a failed payment</button>
            </form>
        </section>

        <section class="panel price-panel" aria-labelledby="summary-title">
            <h2 class="panel__title" id="summary-title">Booking <?= e($booking['booking_ref']) ?></h2>
            <dl class="price-panel__lines">
                <div><dt>Tour</dt><dd><?= e($booking['package']['title']) ?></dd></div>
                <div><dt>Travellers</dt><dd><?= $booking['num_travellers'] ?></dd></div>
                <div class="price-panel__total"><dt>Total</dt><dd><?= e(formatPrice($booking['total_price'])) ?></dd></div>
            </dl>
            <p class="price-panel__note">Not ready to pay? Your booking stays “Pending” in <a href="<?= e(url('pages/bookings.php')) ?>">My Bookings</a>.</p>
        </section>
    </div>

<?php endif; ?>

<?php
require __DIR__ . '/../includes/account-layout-end.php';
require __DIR__ . '/../includes/footer.php';
?>
