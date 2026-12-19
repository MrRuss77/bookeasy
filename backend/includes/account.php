<?php
/**
 * Book Easy – the logged-in user's account: profile, bookings and payments (BACKEND)
 *
 * Every query includes "WHERE user_id = ?" with the id from the session, so a
 * user can only ever see or change THEIR OWN bookings and payments, even if they
 * type someone else's booking reference into the address bar.
 */
require_once __DIR__ . '/packages.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/validation.php';

// Booking statuses (same values as the bookings.status ENUM)
const BOOKING_STATUSES = [
    'pending'   => ['label' => 'Pending',   'text' => 'Waiting for payment. Your place is confirmed once you pay.'],
    'confirmed' => ['label' => 'Confirmed', 'text' => 'Paid and confirmed. You are all set for your trip.'],
    'completed' => ['label' => 'Completed', 'text' => 'This trip has finished. We hope you enjoyed it!'],
    'cancelled' => ['label' => 'Cancelled', 'text' => 'This booking was cancelled.'],
];

// Payment statuses (same values as the payments.status ENUM)
const PAYMENT_STATUSES = [
    'pending'  => 'Pending',
    'paid'     => 'Paid',
    'failed'   => 'Failed',
    'refunded' => 'Refunded',
];

// Payment methods customers can choose
const PAYMENT_METHODS = [
    'khalti' => 'Khalti',
    'esewa'  => 'eSewa',
];

// Filter tabs on the My Bookings page
const BOOKING_FILTERS = [
    'all'       => 'All',
    'upcoming'  => 'Upcoming',
    'pending'   => 'Pending',
    'completed' => 'Completed',
    'cancelled' => 'Cancelled',
];

/* ---------- Reading the account ---------- */

/** The logged-in user (pages call requireLogin() first). */
function getCurrentUser(): array
{
    return currentUser() ?? [];
}

/** "RK" for "Russ Karki" (for the round avatar). */
function getInitials(string $fullName): string
{
    $words = preg_split('/\s+/u', trim($fullName), -1, PREG_SPLIT_NO_EMPTY);
    $first = $words[0] ?? '';
    $last  = count($words) > 1 ? end($words) : '';
    return mb_strtoupper(mb_substr($first, 0, 1) . mb_substr($last, 0, 1));
}

/** "+977 9812345678", or '' when there is no phone number. */
function formatPhone(array $user): string
{
    return $user['phone'] !== '' ? $user['country_code'] . ' ' . $user['phone'] : '';
}

/*
 * The package details are read in the same query (JOIN), WITHOUT checking that
 * the package is still active: a booking must stay visible even if the tour is
 * later withdrawn.
 */
const BOOKING_SELECT = "
    SELECT b.booking_id, b.booking_ref, b.package_id, b.travel_date, b.num_travellers,
           b.total_price, b.status, b.created_at,
           p.title, p.destination, p.image, p.duration_days, p.status AS package_status
    FROM bookings b
    JOIN tour_packages p ON p.package_id = b.package_id";

/**
 * Add the values the pages need to a booking row:
 *   'package'     – title, destination, image, duration_days
 *   'is_upcoming' – pending/confirmed and the trip has not started yet
 *   'days_until'  – days from today to the travel date (negative = in the past)
 *   'end_date'    – last day of the trip
 */
function bookingFromRow(array $row): array
{
    $today = new DateTime('today');
    $start = new DateTime($row['travel_date']);

    $booking = [
        'booking_id'     => (int) $row['booking_id'],
        'booking_ref'    => $row['booking_ref'],
        'package_id'     => (int) $row['package_id'],
        'travel_date'    => $row['travel_date'],
        'num_travellers' => (int) $row['num_travellers'],
        'total_price'    => (float) $row['total_price'],
        'status'         => $row['status'],
        'created_at'     => $row['created_at'],
        'package'        => [
            'title'         => $row['title'],
            'destination'   => $row['destination'],
            'image'         => $row['image'],
            'duration_days' => (int) $row['duration_days'],
            'is_active'     => $row['package_status'] === 'active',
        ],
    ];
    $booking['days_until']  = (int) $today->diff($start)->format('%r%a');
    $booking['end_date']    = (clone $start)->modify('+' . ($booking['package']['duration_days'] - 1) . ' days')->format('Y-m-d');
    $booking['is_upcoming'] = in_array($booking['status'], ['pending', 'confirmed'], true) && $booking['days_until'] >= 0;
    return $booking;
}

/** The user's bookings, latest travel date first. */
function getUserBookings(): array
{
    $user = currentUser();
    if ($user === null) {
        return [];
    }
    $rows = dbQuery(BOOKING_SELECT . ' WHERE b.user_id = ? ORDER BY b.travel_date DESC, b.booking_id DESC', [$user['user_id']])->fetchAll();
    return array_map('bookingFromRow', $rows);
}

/** Upcoming trips, soonest first. */
function getUpcomingBookings(): array
{
    $upcoming = array_filter(getUserBookings(), fn($booking) => $booking['is_upcoming']);
    usort($upcoming, fn($a, $b) => strcmp($a['travel_date'], $b['travel_date']));
    return array_values($upcoming);
}

/** Keep only the bookings for one filter tab ('all', 'upcoming', or a status). */
function filterBookings(array $bookings, string $filter): array
{
    if ($filter === 'all') {
        return $bookings;
    }
    return array_values(array_filter($bookings, fn($booking) => $filter === 'upcoming'
        ? $booking['is_upcoming']
        : $booking['status'] === $filter));
}

/**
 * One of the user's bookings by its reference, or null.
 * The format is checked first, and the query also needs the user's id,
 * so another customer's reference simply finds nothing.
 */
function getUserBooking($reference): ?array
{
    $user = currentUser();
    if ($user === null || !is_string($reference) || !preg_match('/^BE-\d{4}-\d{5}$/', $reference)) {
        return null;
    }
    $row = dbQuery(BOOKING_SELECT . ' WHERE b.booking_ref = ? AND b.user_id = ?', [$reference, $user['user_id']])->fetch();
    return $row ? bookingFromRow($row) : null;
}

/** Payments, newest first; optionally only those for one booking. */
function getUserPayments(?string $bookingRef = null): array
{
    $user = currentUser();
    if ($user === null) {
        return [];
    }
    $sql = 'SELECT b.booking_ref, pay.amount, pay.method, pay.transaction_id, pay.status, pay.is_test,
                   pay.created_at, pay.paid_at
            FROM payments pay
            JOIN bookings b ON b.booking_id = pay.booking_id
            WHERE b.user_id = ?';
    $values = [$user['user_id']];
    if ($bookingRef !== null) {
        $sql .= ' AND b.booking_ref = ?';
        $values[] = $bookingRef;
    }
    return dbQuery($sql . ' ORDER BY pay.created_at DESC, pay.payment_id DESC', $values)->fetchAll();
}

/** "2 hours ago", "3 days ago" … for the saved itineraries list. */
function timeAgo(int $timestamp): string
{
    $seconds = max(0, time() - $timestamp);
    $units = [86400 => 'day', 3600 => 'hour', 60 => 'minute'];
    foreach ($units as $size => $name) {
        if ($seconds >= $size) {
            $count = intdiv($seconds, $size);
            return $count . ' ' . $name . ($count === 1 ? '' : 's') . ' ago';
        }
    }
    return 'just now';
}

/* ---------- Profile form ---------- */

/**
 * Check the profile form (same rules as the register form).
 * Returns ['values' => [...], 'errors' => [field => message]].
 */
function validateProfile(array $input, int $userId): array
{
    $result = validateAccountDetails($input);
    if (!isset($result['errors']['email']) && emailIsTaken($result['values']['email'], $userId)) {
        $result['errors']['email'] = 'Another account already uses this email.';
    }
    return $result;
}

function saveProfile(int $userId, array $values): void
{
    $hasPhone = $values['phone'] !== '';
    dbQuery(
        'UPDATE users SET full_name = ?, email = ?, country_code = ?, phone = ? WHERE user_id = ?',
        [$values['full_name'], $values['email'], $hasPhone ? $values['country_code'] : null, $hasPhone ? $values['phone'] : null, $userId]
    );
}
