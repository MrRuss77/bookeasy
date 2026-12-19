<?php
/**
 * Book Easy – the user's account: profile, bookings and payments (BACKEND)
 *
 * PREVIEW MODE (until Phase 8): there is no login yet, so the account, bookings
 * and payments come from backend/data/sample-account.php and every account page
 * says so. Profile edits are checked here and kept in the session.
 *
 * PHASE 8: getCurrentUser() reads the logged-in user (user_id in the session)
 * from the users table, and the booking/payment functions use prepared
 * statements with "WHERE user_id = ?", so users only ever see their own data.
 *
 * Needs packages.php and session.php.
 */

const ACCOUNT_IS_PREVIEW = true;

// Booking statuses (same values as the bookings.status ENUM)
const BOOKING_STATUSES = [
    'pending'   => ['label' => 'Pending',   'text' => 'Waiting for payment. Your place is not confirmed yet.'],
    'confirmed' => ['label' => 'Confirmed', 'text' => 'Paid and confirmed. You are all set for your trip.'],
    'completed' => ['label' => 'Completed', 'text' => 'This trip has finished. We hope you enjoyed it!'],
    'cancelled' => ['label' => 'Cancelled', 'text' => 'This booking was cancelled. Any payment has been refunded.'],
];

// Payment statuses (same values as the payments.status ENUM)
const PAYMENT_STATUSES = [
    'pending'  => 'Pending',
    'paid'     => 'Paid',
    'failed'   => 'Failed',
    'refunded' => 'Refunded',
];

const PAYMENT_METHODS = [
    'card'   => 'Card',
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

function getSampleAccount(): array
{
    static $account = null;
    if ($account === null) {
        $account = require __DIR__ . '/../data/sample-account.php';
    }
    return $account;
}

/** The current user, including any profile changes saved in this session. */
function getCurrentUser(): array
{
    startSecureSession();
    $user = getSampleAccount()['user'];
    $edits = $_SESSION['profile'] ?? [];
    return array_merge($user, array_intersect_key($edits, array_flip(['full_name', 'email', 'country_code', 'phone'])));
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

/**
 * The user's bookings, newest travel date first, each with its package and:
 *   'is_upcoming' – pending/confirmed and the trip has not started yet
 *   'days_until'  – days from today to the travel date (negative = in the past)
 *   'end_date'    – last day of the trip
 */
function getUserBookings(): array
{
    $today = new DateTime('today');
    $bookings = [];
    foreach (getSampleAccount()['bookings'] as $booking) {
        $package = getPackageById($booking['package_id']);
        if ($package === null) {
            continue;
        }
        $start = new DateTime($booking['travel_date']);
        $booking['package']     = $package;
        $booking['days_until']  = (int) $today->diff($start)->format('%r%a');
        $booking['end_date']    = (clone $start)->modify('+' . ($package['duration_days'] - 1) . ' days')->format('Y-m-d');
        $booking['is_upcoming'] = in_array($booking['status'], ['pending', 'confirmed'], true) && $booking['days_until'] >= 0;
        $bookings[] = $booking;
    }
    usort($bookings, fn($a, $b) => strcmp($b['travel_date'], $a['travel_date']));
    return $bookings;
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
 * The format is checked first, so odd input never reaches the database later.
 */
function getUserBooking($reference): ?array
{
    if (!is_string($reference) || !preg_match('/^BE-\d{4}-\d{5}$/', $reference)) {
        return null;
    }
    foreach (getUserBookings() as $booking) {
        if ($booking['booking_ref'] === $reference) {
            return $booking;
        }
    }
    return null;
}

/** Payments, newest first; optionally only those for one booking. */
function getUserPayments(?string $bookingRef = null): array
{
    $payments = getSampleAccount()['payments'];
    if ($bookingRef !== null) {
        $payments = array_filter($payments, fn($payment) => $payment['booking_ref'] === $bookingRef);
    }
    usort($payments, fn($a, $b) => strcmp($b['created_at'], $a['created_at']));
    return array_values($payments);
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
 * Check the profile form. The same rules as the register form (validation.js),
 * now also on the server. Returns ['values' => [...], 'errors' => [field => message]].
 */
function validateProfile(array $input): array
{
    $errors = [];
    $text = fn($key) => is_string($input[$key] ?? null) ? trim($input[$key]) : '';

    // Full name: letters in any language (\p{L}) and accent/vowel marks (\p{M})
    $fullName = preg_replace('/\s+/u', ' ', $text('full_name'));
    if ($fullName === '') {
        $errors['full_name'] = 'Please enter your full name.';
    } elseif (mb_strlen($fullName) < 2) {
        $errors['full_name'] = 'Name must be at least 2 characters.';
    } elseif (mb_strlen($fullName) > 100) {
        $errors['full_name'] = 'Name can be at most 100 characters.';
    } elseif (!preg_match("/^\\p{L}[\\p{L}\\p{M} .'-]*$/u", $fullName)) {
        $errors['full_name'] = 'Use letters, spaces, hyphens (-) or apostrophes (\') only.';
    }

    // Email: PHP's built-in check, plus the column length
    $email = mb_strtolower($text('email'));
    if ($email === '') {
        $errors['email'] = 'Please enter your email address.';
    } elseif (mb_strlen($email) > 150 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Enter a valid email, e.g. name@example.com.';
    }

    // Phone: optional; must match the chosen country's format (config.php)
    $countryCode = $text('country_code');
    if (!isset(PHONE_FORMATS[$countryCode])) {
        $errors['phone'] = 'Choose a country code from the list.';
        $countryCode = array_key_first(PHONE_FORMATS);
    }
    $phone = preg_replace('/[\s-]/', '', $text('phone'));
    if ($phone !== '' && !isset($errors['phone'])) {
        $format = PHONE_FORMATS[$countryCode];
        if (!ctype_digit($phone)) {
            $errors['phone'] = 'Phone number can contain digits only.';
        } elseif (!preg_match('/' . $format['pattern'] . '/', $phone)) {
            $errors['phone'] = "For $countryCode: {$format['rule']}.";
        }
    }

    return [
        'values' => ['full_name' => $fullName, 'email' => $email, 'country_code' => $countryCode, 'phone' => $phone],
        'errors' => $errors,
    ];
}

/** PHASE 8: UPDATE users SET full_name = ?, email = ?, phone = ? WHERE user_id = ? */
function saveProfile(array $values): void
{
    startSecureSession();
    $_SESSION['profile'] = $values;
}
