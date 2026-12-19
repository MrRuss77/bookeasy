<?php
/**
 * Book Easy – Checkout: review the trip and confirm the booking
 * URL: http://localhost/bookeasy/frontend/pages/checkout.php?id=1&travel_date=2027-01-10&travellers=2
 * (reached from "Book Now" on the package page; visitors are asked to log in first)
 *
 * The page only shows what WILL be booked. Pressing "Confirm Booking" POSTs back
 * here; backend/includes/bookings.php checks everything again, reads the price
 * from the database and saves the booking with its itinerary in one transaction.
 */
require_once __DIR__ . '/../../backend/config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../../backend/includes/bookings.php';
require_once __DIR__ . '/../../backend/handlers/booking.php';

$user      = requireLogin();
$packageId = readPackageId($_GET['id'] ?? null);
$package   = $packageId !== null ? getPackageDetails($packageId) : null;
$formError = '';

if ($package === null) {
    http_response_code(404);
    $pageTitle = 'Package not found – Book Easy';
} else {
    // Date and travellers come from the URL: check them like the booking card does
    $selection = readBookingSelection($_GET, $package, true);
    $tripQuery = http_build_query(['id' => $package['id'], 'travel_date' => $selection['travel_date'], 'travellers' => $selection['travellers_text']]);
    if ($selection['errors']) {
        // Back to the package page, which shows what to fix
        redirectTo(BASE_URL . 'pages/package-details.php?' . $tripQuery . '&book=1#booking-title');
    }

    // The customer's saved itinerary for this tour, or the operator's plan
    $savedPlan  = getSavedPlan($package);
    $plan       = $savedPlan ?? getOriginalPlan($package);
    $changes    = countPlanChanges($package, $plan);
    $selfUrl    = url('pages/checkout.php?' . $tripQuery);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $formError = handleCheckoutForm($user, $package, $selection, $plan, $_POST); // redirects when it works
    }

    $total   = $package['price'] * $selection['travellers'];
    $endDate = date('Y-m-d', strtotime($selection['travel_date'] . ' +' . ($package['duration_days'] - 1) . ' days'));
    $pageTitle = 'Checkout – ' . $package['title'] . ' – Book Easy';
}

$pageCss        = 'account';
$pageScripts    = ['account'];
$showSiteNav    = false;
$showSiteFooter = false;
$accountPage    = 'bookings';

require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/account-layout-start.php';
?>

<?php if ($package === null): ?>

    <div class="empty-state">
        <span class="icon-box"><?= icon('search') ?></span>
        <h1 class="empty-state__title">Package not found</h1>
        <p>This tour package does not exist or is no longer available.</p>
        <a class="btn btn--primary" href="<?= e(url('pages/packages.php')) ?>">Browse all packages</a>
    </div>

<?php else: ?>

    <nav class="breadcrumb" aria-label="Breadcrumb">
        <ol>
            <li><a href="<?= e(url('pages/package-details.php?' . $tripQuery)) ?>"><?= e($package['title']) ?></a></li>
            <li aria-current="page">Checkout</li>
        </ol>
    </nav>

    <header class="account-header">
        <div>
            <h1 class="account-header__title">Review your booking</h1>
            <p class="account-header__text">Check the details below, then confirm. You pay on the next step.</p>
        </div>
    </header>

    <ol class="steps" aria-label="Booking steps">
        <li class="is-done">Choose date</li>
        <li class="is-current" aria-current="step">Review</li>
        <li>Pay</li>
    </ol>

    <?php if ($formError): ?>
        <div class="form-message form-message--error" role="alert"><?= e($formError) ?></div>
    <?php endif; ?>

    <div class="booking-layout">
        <section class="panel" aria-labelledby="trip-title">
            <div class="booking-trip">
                <img src="<?= e(asset('images/destinations/' . $package['image'])) ?>" alt="" width="240" height="160">
                <div>
                    <h2 class="panel__title" id="trip-title"><?= e($package['title']) ?></h2>
                    <dl class="facts">
                        <div><dt>Dates</dt>
                            <dd><?= e(date('D j M Y', strtotime($selection['travel_date']))) ?>
                                <?php if ($endDate !== $selection['travel_date']): ?>– <?= e(date('D j M Y', strtotime($endDate))) ?><?php endif; ?>
                            </dd></div>
                        <div><dt>Duration</dt><dd><?= e(formatDuration($package['duration_days'])) ?></dd></div>
                        <div><dt>Travellers</dt><dd><?= (int) $selection['travellers'] ?></dd></div>
                        <div><dt>Lead traveller</dt><dd><?= e($user['full_name']) ?></dd></div>
                    </dl>
                    <p class="checkout-plan">
                        <?= icon('route') ?>
                        <?php if ($changes > 0): ?>
                            Your customised itinerary (<?= $changes ?> <?= $changes === 1 ? 'change' : 'changes' ?>) will be saved with this booking.
                        <?php else: ?>
                            The tour operator's itinerary will be used. You can customise it after booking.
                        <?php endif; ?>
                    </p>
                    <p class="booking-trip__links">
                        <a class="btn btn--outline btn--sm" href="<?= e(url('pages/package-details.php?' . $tripQuery)) ?>">Change date or travellers</a>
                    </p>
                </div>
            </div>
        </section>

        <section class="panel price-panel" aria-labelledby="price-title">
            <h2 class="panel__title" id="price-title">Price</h2>
            <dl class="price-panel__lines">
                <div><dt><?= e(formatPrice($package['price'])) ?> × <?= (int) $selection['travellers'] ?> <?= $selection['travellers'] === 1 ? 'traveller' : 'travellers' ?></dt>
                     <dd><?= e(formatPrice($total)) ?></dd></div>
                <div class="price-panel__total"><dt>Total</dt><dd><?= e(formatPrice($total)) ?></dd></div>
            </dl>

            <form method="post" action="<?= e($selfUrl) ?>">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <button class="btn btn--primary btn--block" type="submit">Confirm Booking</button>
            </form>
            <p class="price-panel__note">Your place is held as “Pending” until you pay. The price is checked again when you confirm.</p>
        </section>
    </div>

<?php endif; ?>

<?php
require __DIR__ . '/../includes/account-layout-end.php';
require __DIR__ . '/../includes/footer.php';
?>
