<?php
/**
 * Reusable payment history table (dashboard and booking details page).
 * Expects $tablePayments: payments from getUserPayments().
 * Optional $showBookingRef = false hides the booking column (on a single booking).
 * Optional $showTransaction = false hides the transaction id (dashboard, to save space).
 */
$showBookingRef  = $showBookingRef ?? true;
$showTransaction = $showTransaction ?? true;
?>
<div class="table-wrap">
    <table class="data-table">
        <thead>
            <tr>
                <th scope="col">Date</th>
                <?php if ($showBookingRef): ?><th scope="col">Booking ref</th><?php endif; ?>
                <th scope="col">Amount</th>
                <th scope="col">Method</th>
                <?php if ($showTransaction): ?><th scope="col">Transaction</th><?php endif; ?>
                <th scope="col">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tablePayments as $payment): ?>
                <tr>
                    <td><?= e(date('j M Y', strtotime($payment['created_at']))) ?></td>
                    <?php if ($showBookingRef): ?>
                        <td class="data-table__ref">
                            <a href="<?= e(url('pages/booking.php?ref=' . urlencode($payment['booking_ref']))) ?>"><?= e($payment['booking_ref']) ?></a>
                        </td>
                    <?php endif; ?>
                    <td><?= e(formatPrice($payment['amount'])) ?></td>
                    <td>
                        <?= e(PAYMENT_METHODS[$payment['method']] ?? $payment['method']) ?>
                        <?php if (!empty($payment['is_test'])): ?><span class="test-label" title="Test payment: no money was taken">Test</span><?php endif; ?>
                    </td>
                    <?php if ($showTransaction): ?>
                        <td class="data-table__muted"><?= $payment['transaction_id'] !== null ? e($payment['transaction_id']) : '–' ?></td>
                    <?php endif; ?>
                    <td><?= statusBadge($payment['status'], PAYMENT_STATUSES[$payment['status']] ?? $payment['status']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
