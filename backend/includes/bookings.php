<?php
/**
 * Book Easy – creating bookings, payments and cancellations (BACKEND)
 *
 * Safety rules used here:
 *   - The price is ALWAYS read from the database. The browser only sends the
 *     package id, date and number of travellers; it never says what to pay.
 *   - Each change runs in a TRANSACTION: all steps succeed, or none are saved.
 *   - "SELECT ... FOR UPDATE" locks the row while we work on it, so two clicks
 *     at the same moment cannot, for example, pay the same booking twice.
 *   - Every booking query includes the user's id, so nobody can pay for or
 *     cancel another person's booking.
 *
 * PAYMENTS ARE IN TEST MODE: no money is taken. A payment is saved with
 * is_test = 1 and a "TEST-" transaction id. Connecting real Khalti or eSewa
 * needs a merchant account and their sandbox keys (see the progress log).
 */
require_once __DIR__ . '/account.php';
require_once __DIR__ . '/itinerary.php';

const PAYMENTS_ARE_TEST_MODE = true;

/** A problem the customer can understand (shown on the page as it is). */
class BookingException extends RuntimeException
{
}

/**
 * Create a pending booking with its itinerary.
 * $plan is the customer's saved itinerary, or the original one.
 * Returns the new booking reference, e.g. "BE-2026-00007".
 */
function createBooking(int $userId, int $packageId, string $travelDate, int $travellers, array $plan): string
{
    $pdo = db();
    $pdo->beginTransaction();
    try {
        // Lock the package row and read the CURRENT price and group size
        $package = dbQuery(
            "SELECT price, max_people FROM tour_packages WHERE package_id = ? AND status = 'active' FOR UPDATE",
            [$packageId]
        )->fetch();
        if (!$package) {
            throw new BookingException('This tour package is no longer available.');
        }
        if (checkTravelDate($travelDate) !== '') {
            throw new BookingException(checkTravelDate($travelDate));
        }
        if ($travellers < 1 || $travellers > (int) $package['max_people']) {
            throw new BookingException('Travellers must be from 1 to ' . (int) $package['max_people'] . '.');
        }

        // One active booking per tour and date is enough (stops double bookings
        // from a double click or the Back button)
        $existing = dbQuery(
            "SELECT booking_ref FROM bookings
             WHERE user_id = ? AND package_id = ? AND travel_date = ? AND status IN ('pending', 'confirmed')",
            [$userId, $packageId, $travelDate]
        )->fetchColumn();
        if ($existing) {
            throw new BookingException("You already have booking $existing for this tour on this date.");
        }

        $total = round((float) $package['price'] * $travellers, 2);

        // The reference uses the new booking_id, which we only know after the
        // INSERT, so a temporary unique value is stored first and replaced
        dbQuery(
            'INSERT INTO bookings (booking_ref, user_id, package_id, travel_date, num_travellers, total_price, status)
             VALUES (?, ?, ?, ?, ?, ?, ?)',
            ['TMP-' . bin2hex(random_bytes(6)), $userId, $packageId, $travelDate, $travellers, $total, 'pending']
        );
        $bookingId = (int) $pdo->lastInsertId();
        $reference = sprintf('BE-%s-%05d', date('Y'), $bookingId);
        dbQuery('UPDATE bookings SET booking_ref = ? WHERE booking_id = ?', [$reference, $bookingId]);

        // The customer's itinerary is stored with the booking
        $details = getPackageDetails($packageId);
        writeBookingPlan($details, $bookingId, $plan);

        $pdo->commit();
        return $reference;
    } catch (Throwable $error) {
        $pdo->rollBack();
        throw $error;
    }
}

/**
 * Pay for a pending booking (TEST MODE).
 * $succeeds = false records a failed payment, to show what happens then.
 */
function payForBooking(int $userId, int $bookingId, string $method, bool $succeeds): void
{
    if (!isset(PAYMENT_METHODS[$method])) {
        throw new BookingException('Choose Khalti or eSewa.');
    }

    $pdo = db();
    $pdo->beginTransaction();
    try {
        $booking = dbQuery(
            'SELECT status, total_price FROM bookings WHERE booking_id = ? AND user_id = ? FOR UPDATE',
            [$bookingId, $userId]
        )->fetch();
        if (!$booking) {
            throw new BookingException('Booking not found.');
        }
        if ($booking['status'] !== 'pending') {
            throw new BookingException('This booking is not waiting for payment.');
        }

        if ($succeeds) {
            dbQuery(
                "INSERT INTO payments (booking_id, amount, method, transaction_id, status, is_test, paid_at)
                 VALUES (?, ?, ?, ?, 'paid', 1, NOW())",
                [$bookingId, $booking['total_price'], $method, 'TEST-' . strtoupper(bin2hex(random_bytes(5)))]
            );
            dbQuery("UPDATE bookings SET status = 'confirmed' WHERE booking_id = ?", [$bookingId]);
        } else {
            dbQuery(
                "INSERT INTO payments (booking_id, amount, method, transaction_id, status, is_test)
                 VALUES (?, ?, ?, NULL, 'failed', 1)",
                [$bookingId, $booking['total_price'], $method]
            );
        }
        $pdo->commit();
    } catch (Throwable $error) {
        $pdo->rollBack();
        throw $error;
    }
}

/** Cancel a booking that has not been paid yet. */
function cancelBooking(int $userId, int $bookingId): void
{
    $changed = dbQuery(
        "UPDATE bookings SET status = 'cancelled' WHERE booking_id = ? AND user_id = ? AND status = 'pending'",
        [$bookingId, $userId]
    )->rowCount();

    if ($changed === 0) {
        throw new BookingException('Only bookings that are waiting for payment can be cancelled online. Please contact us about paid bookings.');
    }
}
