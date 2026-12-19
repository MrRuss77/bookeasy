<?php
/**
 * Book Easy – Customise Your Itinerary
 * URL: http://localhost/bookeasy/frontend/pages/customise-itinerary.php?id=1
 *      (optional: &travel_date=2027-01-10&travellers=2 from the details page)
 *
 * Shows one column per day. Movable activities can be dragged to another day
 * (or moved with the "Day" menu on each card, which also works without
 * JavaScript and with the keyboard). Fixed activities show a lock.
 *
 * Two ways to open it:
 *   ?id=1                  – plan a package before booking. Saved to the account
 *                            (saved_itineraries) or, for visitors, the session.
 *   ?booking=BE-2026-00001 – change the itinerary of one of your upcoming
 *                            bookings. Saved in booking_activities.
 *
 * Saving: the form is POSTed back to this page, backend/handlers/itinerary.php
 * checks the CSRF token and every rule again (backend/includes/itinerary.php).
 */
require_once __DIR__ . '/../../backend/config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../../backend/includes/account.php';
require_once __DIR__ . '/../../backend/includes/itinerary.php';
require_once __DIR__ . '/../../backend/handlers/itinerary.php';

$booking = null;
if (isset($_GET['booking'])) {
    requireLogin();
    // Only the user's own, upcoming (not cancelled or finished) bookings
    $booking = getUserBooking($_GET['booking']);
    $package = ($booking && $booking['is_upcoming']) ? getPackageDetails($booking['package_id']) : null;
} else {
    $packageId = readPackageId($_GET['id'] ?? null);
    $package   = $packageId !== null ? getPackageDetails($packageId) : null;
}

if ($package === null) {
    http_response_code(404);
    $pageTitle = 'Package not found – Book Easy';
} else {
    $pageTitle = 'Customise ' . $package['title'] . ' – Book Easy';
    $canCustomise = isCustomisable($package);

    if ($booking) {
        // The booking already knows the date and the travellers
        $trip = ['travel_date' => $booking['travel_date'], 'travellers' => $booking['num_travellers'], 'errors' => []];
        $hasTravellers = true;
        $bookingUrl = url('pages/booking.php?ref=' . urlencode($booking['booking_ref']));
        $selfUrl    = url('pages/customise-itinerary.php?booking=' . urlencode($booking['booking_ref']));
        $detailsUrl = $bookingUrl;   // "Cancel" goes back to the booking
    } else {
        // Trip details carried from the details page (checked, but not required)
        $trip = readBookingSelection($_GET, $package, false);
        // Only show travellers if a valid number was really passed in the URL
        $hasTravellers = isset($_GET['travellers']) && empty($trip['errors']['travellers']);
        $tripQuery = array_filter([
            'id'          => $package['id'],
            'travel_date' => $trip['travel_date'],
            'travellers'  => $hasTravellers ? $trip['travellers'] : null,
        ]);
        $selfUrl    = url('pages/customise-itinerary.php?' . http_build_query($tripQuery));
        $detailsUrl = url('pages/package-details.php?' . http_build_query($tripQuery));
    }

    $originalPlan = getOriginalPlan($package);
    $savedPlan    = $booking ? getBookingPlan($package, $booking['booking_id']) : getSavedPlan($package);
    $formErrors   = [];
    $submittedPlan = null;

    if ($canCustomise && $_SERVER['REQUEST_METHOD'] === 'POST') {
        // Only returns if the plan could not be saved (otherwise it redirects)
        $result = handleItineraryForm($package, $_POST, $selfUrl, $booking);
        $formErrors    = $result['errors'];
        $submittedPlan = $result['plan'];
    }

    $flash = takeFlash();

    // What the board shows: the rejected form (so the user can fix it),
    // otherwise the saved version, otherwise the operator's original plan
    $baselinePlan = $savedPlan ?? $originalPlan;   // what "unsaved changes" compares with
    // A rejected plan is only shown again if it can be drawn: every activity
    // present, nothing unknown, and only real day numbers (tampered forms are not)
    $canShowSubmitted = $submittedPlan
        && !array_diff_key($originalPlan, $submittedPlan)
        && !array_diff_key($submittedPlan, $originalPlan)
        && !array_diff($submittedPlan, array_column($package['days'], 'day_number'));
    $currentPlan  = $canShowSubmitted ? $submittedPlan : $baselinePlan;
    $planDays     = buildPlanDays($package, $currentPlan);
    $activities   = getPackageActivities($package);

    $dayCount     = count($package['days']);
    $fixedCount   = count(array_filter($activities, fn($a) => $a['fixed']));
    $changeCount  = countPlanChanges($package, $currentPlan);
    $hasUnsavedChanges = $currentPlan != $baselinePlan;

    /** The calendar date of a day, e.g. "Sat 10 Jan", or '' without a travel date. */
    $dayDate = function (int $dayNumber) use ($trip): string {
        if ($trip['travel_date'] === '') {
            return '';
        }
        return date('D j M', strtotime($trip['travel_date'] . ' +' . ($dayNumber - 1) . ' days'));
    };

    // Everything customise-itinerary.js needs to apply the same rules in the browser
    $clientData = [
        'maxPerDay'    => MAX_ACTIVITIES_PER_DAY,
        'days'         => array_map(fn($day) => [
            'number'    => $day['day_number'],
            'base'      => $day['base'],
            'freeFrom'  => $day['free_from'],
            'freeUntil' => $day['free_until'],
        ], $package['days']),
        'activities'   => array_values(array_map(fn($a) => [
            'id'          => $a['id'],
            'name'        => $a['name'],
            'time'        => $a['start_time'],
            'fixed'       => $a['fixed'],
            'originalDay' => $a['original_day'],
        ], $activities)),
        'originalPlan' => $originalPlan,
        'savedPlan'    => $baselinePlan,
    ];
}

$pageCss     = 'customise-itinerary';
$activePage  = 'packages';
$pageScripts = ['customise-itinerary'];

require __DIR__ . '/../includes/header.php';
?>

<main id="main">

<?php if ($package === null): ?>

    <section class="section section--alt">
        <div class="container">
            <div class="empty-state">
                <span class="icon-box"><?= icon('search') ?></span>
                <?php if ($booking !== null || isset($_GET['booking'])): ?>
                    <h1 class="empty-state__title">This itinerary cannot be changed</h1>
                    <p>We could not find an upcoming booking with this reference in your account.</p>
                <?php else: ?>
                    <h1 class="empty-state__title">Package not found</h1>
                    <p>This tour package does not exist or is no longer available.</p>
                <?php endif; ?>
                <a class="btn btn--primary" href="<?= e(url('pages/packages.php')) ?>">Browse all packages</a>
            </div>
        </div>
    </section>

<?php elseif (!$canCustomise): ?>

    <section class="section section--alt">
        <div class="container">
            <div class="empty-state">
                <span class="icon-box"><?= icon('lock') ?></span>
                <h1 class="empty-state__title">This itinerary is fixed</h1>
                <p>The schedule of “<?= e($package['title']) ?>” is set by the tour operator (for example for safety on treks), so its activities cannot be moved.</p>
                <a class="btn btn--primary" href="<?= e($detailsUrl) ?>">Back to the package</a>
            </div>
        </div>
    </section>

<?php else: ?>

    <form class="customise" id="customise-form" action="<?= e($selfUrl) ?>" method="post" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

        <section class="customise__top">
            <div class="container">
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <ol>
                        <?php if ($booking): ?>
                            <li><a href="<?= e(url('pages/bookings.php')) ?>">My Bookings</a></li>
                            <li><a href="<?= e($bookingUrl) ?>"><?= e($booking['booking_ref']) ?></a></li>
                        <?php else: ?>
                            <li><a href="<?= e(url('index.php')) ?>">Home</a></li>
                            <li><a href="<?= e(url('pages/packages.php')) ?>">Tour Packages</a></li>
                            <li><a href="<?= e($detailsUrl) ?>"><?= e($package['title']) ?></a></li>
                        <?php endif; ?>
                        <li aria-current="page">Customise Itinerary</li>
                    </ol>
                </nav>

                <div class="customise__head">
                    <div>
                        <div class="customise__title-row">
                            <h1 class="customise__title">Customise Your Itinerary</h1>
                            <span class="unsaved-badge" id="unsaved-badge" <?= $hasUnsavedChanges ? '' : 'hidden' ?>>Unsaved changes</span>
                        </div>
                        <ul class="customise__meta">
                            <li><?= icon('route') ?><?= e($package['title']) ?></li>
                            <?php if ($trip['travel_date'] !== ''): ?>
                                <li><?= icon('calendar') ?><?= e($dayDate(1)) ?> – <?= e($dayDate($dayCount)) ?> <?= e(date('Y', strtotime($trip['travel_date'] . ' +' . ($dayCount - 1) . ' days'))) ?></li>
                            <?php endif; ?>
                            <?php if ($hasTravellers): ?>
                                <li><?= icon('users') ?><?= (int) $trip['travellers'] ?> <?= $trip['travellers'] === 1 ? 'traveller' : 'travellers' ?></li>
                            <?php endif; ?>
                        </ul>
                    </div>

                    <div class="customise__actions">
                        <!-- Without JavaScript this button asks the server to forget the saved version;
                             with JavaScript it resets the board on the page (not saved until "Save") -->
                        <button class="link-button customise__reset" type="submit" name="action" value="reset" id="reset-button">
                            <?= icon('reset') ?>Reset to original
                        </button>
                        <a class="btn btn--outline" href="<?= e($detailsUrl) ?>">Cancel</a>
                        <button class="btn btn--primary" type="submit" name="action" value="save">Save Itinerary</button>
                    </div>
                </div>

                <?php if ($flash): ?>
                    <div class="form-message form-message--<?= e($flash['type']) ?> customise__message" role="status">
                        <?= icon('check-circle') ?><span><?= e($flash['message']) ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($formErrors): ?>
                    <div class="form-message form-message--error customise__message" role="alert">
                        <?= icon('alert-circle') ?>
                        <div>
                            The itinerary was not saved:
                            <ul>
                                <?php foreach ($formErrors as $error): ?>
                                    <li><?= e($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Messages from drag and drop (read out by screen readers) -->
                <div class="form-message customise__message" id="move-message" role="status" aria-live="polite" hidden></div>

                <p class="customise__hint">
                    <?= icon('grip') ?>
                    <span>
                        Drag activities to another day, or use the “Day” menu on each card.
                        Each day is shown in time order. Activities with a lock are fixed by the tour operator and cannot be moved.
                    </span>
                </p>
            </div>
        </section>

        <section class="section section--alt customise__board-wrap">
            <div class="container">
                <div class="board">
                    <?php foreach ($planDays as $day): ?>
                        <section class="day-column" data-day="<?= $day['day_number'] ?>"
                                 aria-labelledby="day-<?= $day['day_number'] ?>-title">
                            <header class="day-column__head">
                                <span class="day-column__badge" aria-hidden="true">D<?= $day['day_number'] ?></span>
                                <div>
                                    <p class="day-column__date">
                                        Day <?= $day['day_number'] ?><?= $dayDate($day['day_number']) !== '' ? ' · ' . e($dayDate($day['day_number'])) : '' ?>
                                        · <?= e($day['base']) ?>
                                    </p>
                                    <h2 class="day-column__title" id="day-<?= $day['day_number'] ?>-title"><?= e($day['title']) ?></h2>
                                </div>
                            </header>

                            <ol class="day-column__list">
                                <?php foreach ($day['activities'] as $activity): ?>
                                    <li class="activity-card<?= $activity['fixed'] ? ' activity-card--fixed' : '' ?>"
                                        data-id="<?= (int) $activity['id'] ?>"
                                        data-time="<?= e($activity['start_time']) ?>">
                                        <div class="activity-card__top">
                                            <span class="activity-card__handle" aria-hidden="true">
                                                <?= $activity['fixed'] ? icon('lock') : icon('grip') ?>
                                            </span>
                                            <span class="time-chip"><?= icon('clock') ?><?= e($activity['start_time']) ?></span>
                                            <?php if ($activity['fixed']): ?>
                                                <span class="activity-card__fixed">Fixed</span>
                                            <?php elseif ($activity['original_day'] !== $day['day_number']): ?>
                                                <span class="activity-card__moved">Moved from Day <?= $activity['original_day'] ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <h3 class="activity-card__name"><?= e($activity['name']) ?></h3>
                                        <?php if (!empty($activity['description'])): ?>
                                            <p class="activity-card__text"><?= e($activity['description']) ?></p>
                                        <?php endif; ?>
                                        <?php if (!empty($activity['location'])): ?>
                                            <p class="activity-card__location"><?= icon('map-pin') ?><?= e($activity['location']) ?></p>
                                        <?php endif; ?>

                                        <?php if ($activity['fixed']): ?>
                                            <!-- Fixed: sent with the form, but the server still checks it was not changed -->
                                            <input type="hidden" name="day[<?= (int) $activity['id'] ?>]" value="<?= (int) $activity['original_day'] ?>">
                                        <?php else: ?>
                                            <div class="activity-card__move">
                                                <label for="day-<?= (int) $activity['id'] ?>">Day</label>
                                                <select class="activity-card__select" id="day-<?= (int) $activity['id'] ?>"
                                                        name="day[<?= (int) $activity['id'] ?>]">
                                                    <?php foreach ($package['days'] as $option): ?>
                                                        <option value="<?= $option['day_number'] ?>"
                                                            <?= $option['day_number'] === $day['day_number'] ? 'selected' : '' ?>>
                                                            Day <?= $option['day_number'] ?> – <?= e($option['base']) ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            </ol>
                        </section>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Summary bar -->
        <div class="customise-summary">
            <div class="container customise-summary__inner">
                <ul class="customise-summary__stats">
                    <li><strong><?= $dayCount ?></strong> days</li>
                    <li><strong><?= count($activities) ?></strong> activities</li>
                    <li><strong><?= $fixedCount ?></strong> fixed</li>
                    <li><strong id="change-count"><?= $changeCount ?></strong> <span id="change-label"><?= $changeCount === 1 ? 'change' : 'changes' ?></span> from the original</li>
                </ul>
                <p class="customise-summary__note">
                    <?php if ($booking): ?>
                        Changes apply to booking <?= e($booking['booking_ref']) ?> only.
                    <?php else: ?>
                        Your changes apply only to your trip. The original package stays the same.
                    <?php endif; ?>
                </p>
            </div>
        </div>
    </form>

    <!-- Data for customise-itinerary.js. JSON_HEX_TAG stops "</script>" in a name from ending this tag. -->
    <script type="application/json" id="itinerary-data"><?= json_encode($clientData, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>

<?php endif; ?>

</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
