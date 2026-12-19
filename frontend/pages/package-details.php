<?php
/**
 * Book Easy – Package details
 * URL: http://localhost/bookeasy/frontend/pages/package-details.php?id=1
 *
 * Shows one package: photos, key facts, overview, day-by-day itinerary,
 * what is included, and a booking card (travel date, travellers, total price).
 *
 * The booking card is a GET form back to this page. PHP checks the values
 * (packages.php → readBookingSelection). Real booking and payment are built in
 * Phase 8, so a valid form only shows a summary and says nothing was booked.
 */

// Load settings and the backend FIRST: if the package does not exist we must
// send "404 Not Found" before any HTML is written.
require_once __DIR__ . '/../../backend/config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../../backend/includes/packages.php';
require_once __DIR__ . '/../../backend/includes/itinerary.php';

$packageId = readPackageId($_GET['id'] ?? null);
$package   = $packageId !== null ? getPackageDetails($packageId) : null;

if ($package === null) {
    http_response_code(404);
    $pageTitle = 'Package not found – Book Easy';
} else {
    $pageTitle = $package['title'] . ' – Book Easy';

    // Booking card values; "book=1" means the Book Now button was pressed
    $isBookingSubmitted = ($_GET['book'] ?? '') === '1';
    $booking  = readBookingSelection($_GET, $package, $isBookingSubmitted);
    // null when the number of travellers is not valid yet
    $subtotal = $booking['travellers'] !== null ? $package['price'] * $booking['travellers'] : null;
    $bookingIsValid = $isBookingSubmitted && !$booking['errors'];

    // "Customise Itinerary" (Phase 6), keeping the chosen date and travellers
    $canCustomise = isCustomisable($package);
    $customiseUrl = url('pages/customise-itinerary.php?' . http_build_query(array_filter([
        'id'          => $package['id'],
        'travel_date' => $booking['travel_date'],
        'travellers'  => $booking['travellers'],
    ])));

    // Main photo first, then any extra photos
    $photos = array_merge(
        [['file' => $package['image'], 'alt' => $package['title']]],
        $package['gallery']
    );
}

$pageCss     = 'package-details';
$activePage  = 'packages';
$pageScripts = ['validation', 'package-details'];

require __DIR__ . '/../includes/header.php';
?>

<main id="main">

<?php if ($package === null): ?>

    <!-- ===== Package not found (wrong, missing or inactive id) ===== -->
    <section class="section section--alt">
        <div class="container">
            <div class="empty-state">
                <span class="icon-box"><?= icon('search') ?></span>
                <h1 class="empty-state__title">Package not found</h1>
                <p>This tour package does not exist or is no longer available.</p>
                <a class="btn btn--primary" href="<?= e(url('pages/packages.php')) ?>">Browse all packages</a>
            </div>
        </div>
    </section>

<?php else: ?>

    <!-- ===== Breadcrumb and photos ===== -->
    <section class="details-top">
        <div class="container">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <ol>
                    <li><a href="<?= e(url('index.php')) ?>">Home</a></li>
                    <li><a href="<?= e(url('pages/packages.php')) ?>">Tour Packages</a></li>
                    <li aria-current="page"><?= e($package['title']) ?></li>
                </ol>
            </nav>

            <div class="gallery<?= count($photos) > 1 ? ' gallery--multi' : '' ?>">
                <img class="gallery__main" id="gallery-main"
                     src="<?= e(asset('images/destinations/' . $photos[0]['file'])) ?>"
                     alt="<?= e($photos[0]['alt']) ?>" width="800" height="440">

                <?php if (count($photos) > 1): ?>
                    <ul class="gallery__thumbs" aria-label="More photos">
                        <?php foreach ($photos as $index => $photo): ?>
                            <li>
                                <!-- Buttons, so the photos can also be changed with the keyboard -->
                                <button class="gallery__thumb" type="button"
                                        data-src="<?= e(asset('images/destinations/' . $photo['file'])) ?>"
                                        data-alt="<?= e($photo['alt']) ?>"
                                        aria-pressed="<?= $index === 0 ? 'true' : 'false' ?>"
                                        aria-label="Show photo <?= $index + 1 ?>: <?= e($photo['alt']) ?>">
                                    <img src="<?= e(asset('images/destinations/' . $photo['file'])) ?>"
                                         alt="" width="200" height="140" loading="lazy">
                                </button>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="section section--alt details">
        <div class="container details__layout">

            <!-- ===== Left column: information ===== -->
            <div class="details__content">
                <header class="details__header">
                    <?php if (!empty($package['featured'])): ?>
                        <span class="details__badge">Featured</span>
                    <?php endif; ?>
                    <h1 class="details__title"><?= e($package['title']) ?></h1>
                    <ul class="details__facts">
                        <li><?= icon('map-pin') ?><?= e($package['destination']) ?></li>
                        <li><?= icon('clock') ?><?= e(formatDuration((int) $package['duration_days'])) ?></li>
                        <li><?= icon('users') ?>Max <?= (int) $package['max_people'] ?> people</li>
                        <li class="details__rating" aria-label="Rated <?= e($package['rating']) ?> out of 5">
                            <?= icon('star') ?><strong><?= e($package['rating']) ?></strong>
                        </li>
                    </ul>
                </header>

                <!-- Jump links to each section of the page -->
                <nav class="details-tabs" aria-label="Package sections">
                    <a href="#overview">Overview</a>
                    <a href="#itinerary">Itinerary</a>
                    <a href="#included">Included</a>
                </nav>

                <section class="details-card" id="overview" aria-labelledby="overview-title">
                    <h2 class="details-card__title" id="overview-title">Overview</h2>
                    <p class="details__overview"><?= e($package['overview']) ?></p>
                </section>

                <section class="details-card" id="itinerary" aria-labelledby="itinerary-title">
                    <div class="details-card__head">
                        <h2 class="details-card__title" id="itinerary-title">Day-by-Day Itinerary</h2>
                        <div class="details-card__links">
                            <?php if (count($package['days']) > 1): ?>
                                <!-- Shown by package-details.js; hidden if JavaScript is off -->
                                <button class="link-button" type="button" id="toggle-days" hidden>Expand all</button>
                            <?php endif; ?>
                            <?php if ($canCustomise): ?>
                                <a class="link-button link-button--icon" href="<?= e($customiseUrl) ?>"><?= icon('route') ?>Customise this itinerary</a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if (!$package['days']): ?>
                        <p class="details__muted">The day-by-day plan for this package will be published soon.</p>
                    <?php endif; ?>

                    <div class="days">
                        <?php foreach ($package['days'] as $day): ?>
                            <!-- <details> opens and closes without any JavaScript.
                                 Day 1 starts open, like the design. -->
                            <details class="day" <?= $day['day_number'] === 1 ? 'open' : '' ?>>
                                <summary class="day__summary">
                                    <span class="day__badge" aria-hidden="true">D<?= $day['day_number'] ?></span>
                                    <span class="day__heading">
                                        <span class="day__number">Day <?= $day['day_number'] ?></span>
                                        <span class="day__title"><?= e($day['title']) ?></span>
                                    </span>
                                    <?= icon('chevron-down', 'icon day__chevron') ?>
                                </summary>

                                <div class="day__body">
                                    <?php if (!empty($day['description'])): ?>
                                        <p class="day__description"><?= e($day['description']) ?></p>
                                    <?php endif; ?>

                                    <ol class="timeline">
                                        <?php foreach ($day['activities'] as $activity): ?>
                                            <li class="timeline__item">
                                                <?php if (!empty($activity['start_time'])): ?>
                                                    <time class="timeline__time"><?= e($activity['start_time']) ?></time>
                                                <?php else: ?>
                                                    <span class="timeline__time"></span>
                                                <?php endif; ?>
                                                <div class="timeline__content">
                                                    <h3 class="timeline__name"><?= e($activity['name']) ?></h3>
                                                    <?php if (!empty($activity['description'])): ?>
                                                        <p class="timeline__text"><?= e($activity['description']) ?></p>
                                                    <?php endif; ?>
                                                    <?php if (!empty($activity['location'])): ?>
                                                        <p class="timeline__location"><?= icon('map-pin') ?><?= e($activity['location']) ?></p>
                                                    <?php endif; ?>
                                                </div>
                                            </li>
                                        <?php endforeach; ?>
                                    </ol>
                                </div>
                            </details>
                        <?php endforeach; ?>
                    </div>
                </section>

                <section class="details-card" id="included" aria-labelledby="included-title">
                    <h2 class="details-card__title" id="included-title">What's Included</h2>
                    <div class="included">
                        <div>
                            <h3 class="included__heading">Included</h3>
                            <ul class="included__list">
                                <?php foreach ($package['included'] as $item): ?>
                                    <li><span class="included__icon included__icon--yes"><?= icon('check-circle') ?></span><?= e($item) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <div>
                            <h3 class="included__heading">Not included</h3>
                            <ul class="included__list">
                                <?php foreach ($package['not_included'] as $item): ?>
                                    <li><span class="included__icon included__icon--no"><?= icon('close') ?></span><?= e($item) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </section>
            </div>

            <!-- ===== Right column: booking card ===== -->
            <aside class="booking-card" aria-labelledby="booking-title">
                <h2 class="visually-hidden" id="booking-title">Book this package</h2>
                <p class="booking-card__price">
                    <strong><?= e(formatPrice($package['price'])) ?></strong> <span>/ person</span>
                </p>

                <form id="booking-form" action="<?= e(url('pages/package-details.php')) ?>#booking-message"
                      method="get" novalidate
                      data-price="<?= (int) $package['price'] ?>"
                      data-max-people="<?= (int) $package['max_people'] ?>">
                    <input type="hidden" name="id" value="<?= (int) $package['id'] ?>">
                    <input type="hidden" name="book" value="1">

                    <div class="form-group">
                        <label class="form-label" for="travel-date">Travel date</label>
                        <input class="form-control<?= isset($booking['errors']['travel_date']) ? ' is-invalid' : '' ?>"
                               type="date" id="travel-date" name="travel_date"
                               value="<?= e($booking['travel_date']) ?>"
                               min="<?= e(date('Y-m-d')) ?>" max="<?= e(date('Y-m-d', strtotime('+1 year'))) ?>"
                               aria-describedby="travel-date-error"
                               <?= isset($booking['errors']['travel_date']) ? 'aria-invalid="true"' : '' ?>>
                        <p class="field-error" id="travel-date-error" aria-live="polite"><?= e($booking['errors']['travel_date'] ?? '') ?></p>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="travellers">Travellers</label>
                        <div class="stepper">
                            <button class="stepper__button" type="button" data-step="-1" aria-label="Fewer travellers" hidden><?= icon('minus') ?></button>
                            <input class="form-control stepper__input<?= isset($booking['errors']['travellers']) ? ' is-invalid' : '' ?>"
                                   type="number" id="travellers" name="travellers" inputmode="numeric"
                                   min="1" max="<?= (int) $package['max_people'] ?>" step="1"
                                   value="<?= e($booking['travellers_text']) ?>"
                                   <?= isset($booking['errors']['travellers']) ? 'aria-invalid="true"' : '' ?>
                                   aria-describedby="travellers-hint travellers-error">
                            <button class="stepper__button" type="button" data-step="1" aria-label="More travellers" hidden><?= icon('plus') ?></button>
                        </div>
                        <p class="form-hint" id="travellers-hint">Up to <?= (int) $package['max_people'] ?> people per booking.</p>
                        <p class="field-error" id="travellers-error" aria-live="polite"><?= e($booking['errors']['travellers'] ?? '') ?></p>
                    </div>

                    <dl class="price-summary">
                        <div>
                            <dt id="price-line">
                                <?= e(formatPrice($package['price'])) ?> ×
                                <?= $booking['travellers'] !== null
                                    ? (int) $booking['travellers'] . ' ' . ($booking['travellers'] === 1 ? 'traveller' : 'travellers')
                                    : 'travellers' ?>
                            </dt>
                            <dd id="price-subtotal"><?= $subtotal !== null ? e(formatPrice($subtotal)) : '–' ?></dd>
                        </div>
                        <div class="price-summary__total">
                            <dt>Total</dt>
                            <dd id="price-total"><?= $subtotal !== null ? e(formatPrice($subtotal)) : '–' ?></dd>
                        </div>
                    </dl>

                    <button class="btn btn--primary btn--block btn--lg" type="submit">Book Now</button>
                    <?php if ($canCustomise): ?>
                        <a class="btn btn--outline btn--block booking-card__customise" href="<?= e($customiseUrl) ?>">Customise Itinerary</a>
                    <?php else: ?>
                        <p class="booking-card__fixed"><?= icon('lock') ?>This itinerary is set by the tour operator.</p>
                    <?php endif; ?>

                    <?php if ($bookingIsValid): ?>
                        <!-- Honest message: nothing is saved until Phase 8 -->
                        <div class="form-message form-message--success" id="booking-message" role="status">
                            Your choices are valid: <?= e(date('D, j M Y', strtotime($booking['travel_date']))) ?>,
                            <?= (int) $booking['travellers'] ?> <?= $booking['travellers'] === 1 ? 'traveller' : 'travellers' ?>,
                            total <?= e(formatPrice($subtotal)) ?>.
                            Online booking and payment will be connected in a later phase, so nothing has been booked yet.
                        </div>
                    <?php elseif ($booking['errors']): ?>
                        <div class="form-message form-message--error" id="booking-message" role="alert">
                            Please fix the highlighted fields.
                        </div>
                    <?php else: ?>
                        <div class="form-message" id="booking-message" role="status" hidden></div>
                    <?php endif; ?>
                </form>

                <p class="booking-card__note"><?= icon('shield') ?>Prices are per person and shown in Nepali rupees.</p>
            </aside>
        </div>
    </section>

<?php endif; ?>

</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
