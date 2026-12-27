<?php
/**
 * Book Easy – admin panel: access check and dashboard numbers (BACKEND)
 *
 * Every page in frontend/admin/ must call requireAdmin() before anything else.
 * Hiding the menu link is not security: this check is what keeps customers out.
 */
require_once __DIR__ . '/account.php';

/**
 * Visitors go to the login page; logged-in customers get "403 Access denied".
 * The role is read from MySQL on every request (see currentUser), so removing
 * someone's admin role works at once.
 */
function requireAdmin(): array
{
    $user = requireLogin();
    if (!isAdmin($user)) {
        http_response_code(403);
        require __DIR__ . '/../../frontend/includes/access-denied.php';
        exit;
    }
    return $user;
}

/** The totals for the dashboard cards, counted live in MySQL. */
function getAdminTotals(): array
{
    $row = dbQuery(
        "SELECT
            (SELECT COUNT(*) FROM users WHERE role = 'customer') AS users,
            (SELECT COUNT(*) FROM users WHERE role = 'customer'
                AND created_at >= DATE_FORMAT(CURDATE(), '%Y-%m-01')) AS users_this_month,
            (SELECT COUNT(*) FROM tour_packages) AS packages,
            (SELECT COUNT(*) FROM tour_packages WHERE status = 'active') AS packages_active,
            (SELECT COUNT(*) FROM bookings) AS bookings,
            (SELECT COUNT(*) FROM bookings WHERE status = 'pending') AS bookings_pending,
            (SELECT COUNT(*) FROM payments) AS payments,
            (SELECT COALESCE(SUM(amount), 0) FROM payments WHERE status = 'paid') AS paid_amount,
            (SELECT COUNT(*) FROM payments WHERE status = 'paid' AND is_test = 0) AS real_payments"
    )->fetch();

    $row['paid_amount'] = (float) $row['paid_amount'];
    foreach ($row as $name => $value) {
        if ($name !== 'paid_amount') {
            $row[$name] = (int) $value;
        }
    }
    return $row;
}

/** The newest bookings of all customers, with the customer's name. */
function getRecentBookings(int $limit = 5): array
{
    return dbQuery(
        'SELECT b.booking_ref, b.travel_date, b.total_price, b.status, b.created_at,
                u.full_name AS customer, p.title AS package_title
         FROM bookings b
         JOIN users u ON u.user_id = b.user_id
         JOIN tour_packages p ON p.package_id = b.package_id
         ORDER BY b.created_at DESC, b.booking_id DESC
         LIMIT ' . $limit
    )->fetchAll();
}
