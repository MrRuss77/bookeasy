<?php
/**
 * Book Easy – User dashboard
 * URL: http://localhost/bookeasy/frontend/pages/dashboard.php
 *
 * Profile summary, numbers, next trip, upcoming trips, recent bookings,
 * payment history and saved itineraries.
 * PREVIEW: bookings and payments are sample data until Phase 8 (see account.php).
 */
require_once __DIR__ . '/../../backend/config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../../backend/includes/packages.php';
require_once __DIR__ . '/../../backend/includes/session.php';
require_once __DIR__ . '/../../backend/includes/itinerary.php';
require_once __DIR__ . '/../../backend/includes/account.php';

startSecureSession();

$user        = getCurrentUser();
$bookings    = getUserBookings();
$upcoming    = getUpcomingBookings();
$nextTrip    = $upcoming[0] ?? null;
$payments    = getUserPayments();
$itineraries = getSavedItineraries();
$firstName   = explode(' ', $user['full_name'])[0];

/** Link to a package page with the booking's date and travellers filled in. */
$tripLink = function (string $page, array $booking): string {
    return url('pages/' . $page . '?' . http_build_query([
        'id'          => $booking['package_id'],
        'travel_date' => $booking['travel_date'],
        'travellers'  => $booking['num_travellers'],
    ]));
};

$pageTitle      = 'My Dashboard – Book Easy';
$pageCss        = 'account';
$showSiteNav    = false;
$showSiteFooter = false;
$accountPage    = 'dashboard';

require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/account-layout-start.php';
?>

<header class="account-header">
    <div>
        <h1 class="account-header__title">Welcome back, <?= e($firstName) ?></h1>
        <p class="account-header__text">Here is everything about your upcoming adventures.</p>
    </div>
    <a class="btn btn--primary" href="<?= e(url('pages/packages.php')) ?>">Browse Packages</a>
</header>

<div class="dashboard-top">
    <!-- Profile card -->
    <section class="panel profile-card" aria-label="Your profile">
        <div class="profile-card__head">
            <span class="avatar" aria-hidden="true"><?= e(getInitials($user['full_name'])) ?></span>
            <div>
                <p class="profile-card__name"><?= e($user['full_name']) ?></p>
                <p class="profile-card__since">Member since <?= e(date('M Y', strtotime($user['created_at']))) ?></p>
            </div>
        </div>
        <ul class="profile-card__details">
            <li><?= icon('mail') ?><?= e($user['email']) ?></li>
            <li><?= icon('phone') ?><?= formatPhone($user) !== '' ? e(formatPhone($user)) : 'No phone number' ?></li>
        </ul>
        <a class="btn btn--outline btn--block btn--sm" href="<?= e(url('pages/profile.php')) ?>">Edit Profile</a>
    </section>

    <div class="dashboard-top__right">
        <!-- Numbers -->
        <ul class="stats">
            <li class="panel stat">
                <span class="icon-box"><?= icon('map') ?></span>
                <strong class="stat__number"><?= count($upcoming) ?></strong>
                <span class="stat__label">Upcoming <?= count($upcoming) === 1 ? 'trip' : 'trips' ?></span>
            </li>
            <li class="panel stat">
                <span class="icon-box"><?= icon('bookmark') ?></span>
                <strong class="stat__number"><?= count($bookings) ?></strong>
                <span class="stat__label">Total bookings</span>
            </li>
            <li class="panel stat">
                <span class="icon-box"><?= icon('route') ?></span>
                <strong class="stat__number"><?= count($itineraries) ?></strong>
                <span class="stat__label">Saved <?= count($itineraries) === 1 ? 'itinerary' : 'itineraries' ?></span>
            </li>
        </ul>

        <!-- Next trip banner -->
        <?php if ($nextTrip): ?>
            <section class="next-trip" aria-label="Your next trip"
                     style="--next-trip-photo: url('<?= e(asset('images/destinations/' . $nextTrip['package']['image'])) ?>')">
                <div>
                    <p class="next-trip__eyebrow">
                        Next trip · <?= $nextTrip['days_until'] === 0 ? 'today' : 'in ' . $nextTrip['days_until'] . ' ' . ($nextTrip['days_until'] === 1 ? 'day' : 'days') ?>
                    </p>
                    <h2 class="next-trip__title"><?= e($nextTrip['package']['title']) ?></h2>
                    <p class="next-trip__text">
                        <?= e(date('D j M Y', strtotime($nextTrip['travel_date']))) ?> ·
                        <?= (int) $nextTrip['num_travellers'] ?> <?= $nextTrip['num_travellers'] === 1 ? 'traveller' : 'travellers' ?> ·
                        Ref <?= e($nextTrip['booking_ref']) ?>
                    </p>
                </div>
                <a class="btn btn--white" href="<?= e(url('pages/booking.php?ref=' . urlencode($nextTrip['booking_ref']))) ?>">View Booking</a>
            </section>
        <?php else: ?>
            <section class="panel empty-panel">
                <p>No upcoming trips. Time to plan your next adventure!</p>
            </section>
        <?php endif; ?>
    </div>
</div>

<!-- Upcoming trips -->
<section class="panel" aria-labelledby="upcoming-title">
    <div class="panel__head">
        <h2 class="panel__title" id="upcoming-title">Upcoming Trips</h2>
        <a class="panel__link" href="<?= e(url('pages/bookings.php?status=upcoming')) ?>">View all</a>
    </div>
    <?php if ($upcoming): ?>
        <ul class="trip-grid">
            <?php foreach ($upcoming as $trip): ?>
                <?php $tripPackage = getPackageDetails($trip['package_id']); ?>
                <li class="trip-card">
                    <img src="<?= e(asset('images/destinations/' . $trip['package']['image'])) ?>" alt=""
                         width="120" height="96" loading="lazy">
                    <div>
                        <?= statusBadge($trip['status'], BOOKING_STATUSES[$trip['status']]['label']) ?>
                        <h3 class="trip-card__title"><?= e($trip['package']['title']) ?></h3>
                        <p class="trip-card__meta">
                            <span><?= icon('calendar') ?><?= e(date('D j M Y', strtotime($trip['travel_date']))) ?></span>
                            <span><?= icon('users') ?><?= (int) $trip['num_travellers'] ?> <?= $trip['num_travellers'] === 1 ? 'traveller' : 'travellers' ?></span>
                        </p>
                        <p class="trip-card__links">
                            <a href="<?= e($tripLink('package-details.php', $trip)) ?>#itinerary">View Itinerary</a>
                            <?php if ($tripPackage && isCustomisable($tripPackage)): ?>
                                <a href="<?= e($tripLink('customise-itinerary.php', $trip)) ?>">Customise</a>
                            <?php endif; ?>
                        </p>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p class="empty-panel__text">You have no upcoming trips.</p>
    <?php endif; ?>
</section>

<!-- Recent bookings -->
<section class="panel" aria-labelledby="bookings-title">
    <div class="panel__head">
        <h2 class="panel__title" id="bookings-title">My Bookings</h2>
        <a class="panel__link" href="<?= e(url('pages/bookings.php')) ?>">View all</a>
    </div>
    <?php $tableBookings = array_slice($bookings, 0, 4); ?>
    <?php if ($tableBookings): ?>
        <?php include __DIR__ . '/../includes/bookings-table.php'; ?>
    <?php else: ?>
        <p class="empty-panel__text">You have not booked a tour yet.</p>
    <?php endif; ?>
</section>

<div class="dashboard-bottom">
    <!-- Payment history -->
    <section class="panel" id="payment-history" aria-labelledby="payments-title">
        <div class="panel__head">
            <h2 class="panel__title" id="payments-title">Payment History</h2>
        </div>
        <?php $tablePayments = $payments; $showTransaction = false; ?>
        <?php if ($tablePayments): ?>
            <?php include __DIR__ . '/../includes/payments-table.php'; ?>
        <?php else: ?>
            <p class="empty-panel__text">No payments yet.</p>
        <?php endif; ?>
    </section>

    <!-- Saved itineraries (REAL: from this browser session, Phase 6) -->
    <section class="panel" id="saved-itineraries" aria-labelledby="itineraries-title">
        <div class="panel__head">
            <h2 class="panel__title" id="itineraries-title">Saved Itineraries</h2>
        </div>
        <?php if ($itineraries): ?>
            <ul class="saved-list">
                <?php foreach ($itineraries as $item): ?>
                    <li>
                        <a class="saved-item" href="<?= e(url('pages/customise-itinerary.php?id=' . (int) $item['package']['id'])) ?>">
                            <img src="<?= e(asset('images/destinations/' . $item['package']['image'])) ?>" alt=""
                                 width="56" height="56" loading="lazy">
                            <span class="saved-item__text">
                                <span class="saved-item__title"><?= e($item['package']['title']) ?></span>
                                <span class="saved-item__meta">
                                    Saved <?= e(timeAgo($item['saved_at'])) ?> ·
                                    <?= $item['changes'] ?> <?= $item['changes'] === 1 ? 'change' : 'changes' ?>
                                </span>
                            </span>
                            <?= icon('chevron-right') ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <div class="empty-panel__text">
                <p>No saved itineraries yet. Open a package and choose “Customise Itinerary” to plan your days.</p>
                <a class="btn btn--outline btn--sm" href="<?= e(url('pages/package-details.php?id=1')) ?>">Try it with Pokhara</a>
            </div>
        <?php endif; ?>
    </section>
</div>

<?php
require __DIR__ . '/../includes/account-layout-end.php';
require __DIR__ . '/../includes/footer.php';
?>
