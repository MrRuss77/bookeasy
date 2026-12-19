<?php
/**
 * Reusable bookings table (dashboard and My Bookings page).
 * Expects $tableBookings: bookings from getUserBookings().
 */
?>
<div class="table-wrap">
    <table class="data-table">
        <thead>
            <tr>
                <th scope="col">Booking ref</th>
                <th scope="col">Package</th>
                <th scope="col">Travel date</th>
                <th scope="col">Travellers</th>
                <th scope="col">Total</th>
                <th scope="col">Status</th>
                <th scope="col"><span class="visually-hidden">Actions</span></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tableBookings as $booking): ?>
                <tr>
                    <td class="data-table__ref"><?= e($booking['booking_ref']) ?></td>
                    <td><?= e($booking['package']['title']) ?></td>
                    <td><?= e(date('j M Y', strtotime($booking['travel_date']))) ?></td>
                    <td><?= (int) $booking['num_travellers'] ?></td>
                    <td><?= e(formatPrice($booking['total_price'])) ?></td>
                    <td><?= statusBadge($booking['status'], BOOKING_STATUSES[$booking['status']]['label']) ?></td>
                    <td>
                        <a class="table-link" href="<?= e(url('pages/booking.php?ref=' . urlencode($booking['booking_ref']))) ?>"
                           aria-label="View booking <?= e($booking['booking_ref']) ?>"><?= icon('eye') ?>View</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
