<?php
/**
 * Book Easy – handles checkout, payment and cancel forms (BACKEND)
 *
 * Every handler: 1. checks the CSRF token, 2. lets bookings.php re-check
 * everything against the database, 3. redirects (Post/Redirect/Get), so
 * refreshing the page never sends the form a second time.
 * On a problem it returns the message to show.
 */

/** Checkout: create the booking, then go to the payment page. */
function handleCheckoutForm(array $user, array $package, array $selection, array $plan, array $post): string
{
    if (!isValidCsrfToken($post['csrf_token'] ?? null)) {
        return 'Your session has expired. Please try again.';
    }
    try {
        $reference = createBooking($user['user_id'], $package['id'], $selection['travel_date'], $selection['travellers'], $plan);
    } catch (BookingException $error) {
        return $error->getMessage();
    }
    setFlash('success', "Booking $reference has been created. Pay now to confirm your place.");
    redirectTo(BASE_URL . 'pages/payment.php?ref=' . urlencode($reference));
}

/** Payment page: record a (test) payment. */
function handlePaymentForm(array $user, array $booking, array $post): string
{
    if (!isValidCsrfToken($post['csrf_token'] ?? null)) {
        return 'Your session has expired. Please try again.';
    }
    $method   = is_string($post['method'] ?? null) ? $post['method'] : '';
    $succeeds = ($post['action'] ?? '') !== 'fail';

    try {
        payForBooking($user['user_id'], $booking['booking_id'], $method, $succeeds);
    } catch (BookingException $error) {
        return $error->getMessage();
    }

    $bookingUrl = BASE_URL . 'pages/booking.php?ref=' . urlencode($booking['booking_ref']);
    if ($succeeds) {
        setFlash('success', 'Payment received (test mode, no money was taken). Your booking is confirmed!');
        redirectTo($bookingUrl);
    }
    setFlash('error', 'The payment failed (test). Nothing was charged and your booking is still pending. You can try again.');
    redirectTo(BASE_URL . 'pages/payment.php?ref=' . urlencode($booking['booking_ref']));
}

/** Booking page: cancel an unpaid booking. */
function handleCancelForm(array $user, array $booking, array $post): string
{
    if (!isValidCsrfToken($post['csrf_token'] ?? null)) {
        return 'Your session has expired. Please try again.';
    }
    try {
        cancelBooking($user['user_id'], $booking['booking_id']);
    } catch (BookingException $error) {
        return $error->getMessage();
    }
    setFlash('success', 'Booking ' . $booking['booking_ref'] . ' has been cancelled.');
    redirectTo(BASE_URL . 'pages/booking.php?ref=' . urlencode($booking['booking_ref']));
}
