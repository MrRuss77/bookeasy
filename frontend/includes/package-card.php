<?php
/**
 * Reusable tour package card (used on the homepage now, and the listing page in Phase 3).
 *
 * Expects a $package array. The keys use the same names as the columns in the
 * tour_packages table, so later we can pass a database row straight in.
 * ('rating' is not in the database yet; we will add reviews later.)
 *
 * Optional: $cardLinkQuery, extra values for the details link, e.g.
 * ['travel_date' => '2027-01-10', 'travellers' => 2] so the booking card is pre-filled.
 */
$detailsQuery = ['id' => (int) $package['id']] + ($cardLinkQuery ?? []);
$detailsUrl   = url('pages/package-details.php?' . http_build_query($detailsQuery));
$days       = (int) $package['duration_days'];
?>
<article class="package-card">
    <div class="package-card__media">
        <img src="<?= e(asset('images/destinations/' . $package['image'])) ?>"
             alt="<?= e($package['title']) ?>" width="400" height="260" loading="lazy">
        <span class="package-card__badge"><?= icon('map-pin') ?><?= e($package['destination']) ?></span>
    </div>

    <div class="package-card__body">
        <div class="package-card__title-row">
            <h3 class="package-card__title"><?= e($package['title']) ?></h3>
            <span class="package-card__rating" aria-label="Rated <?= e($package['rating']) ?> out of 5">
                <?= icon('star') ?><?= e($package['rating']) ?>
            </span>
        </div>

        <p class="package-card__text"><?= e($package['description']) ?></p>

        <ul class="package-card__meta">
            <li><?= icon('clock') ?><?= $days ?> <?= $days === 1 ? 'Day' : 'Days' ?></li>
            <li><?= icon('users') ?>Max <?= (int) $package['max_people'] ?></li>
        </ul>

        <div class="package-card__footer">
            <p class="package-card__price">
                <span>From</span>
                <strong><?= e(formatPrice($package['price'])) ?></strong>
                <span>/ person</span>
            </p>
            <a class="btn btn--primary btn--sm" href="<?= e($detailsUrl) ?>"
               aria-label="View details for <?= e($package['title']) ?>">View Details</a>
        </div>
    </div>
</article>
