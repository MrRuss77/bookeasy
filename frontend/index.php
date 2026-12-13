<?php
/**
 * Book Easy – Homepage
 * URL: http://localhost/bookeasy/
 */

// Settings for header.php / footer.php
$pageTitle   = 'Book Easy – Plan, customise and book tours in Nepal';
$pageCss     = 'home';                   // loads assets/css/home.css
$activePage  = 'home';                   // highlights "Home" in the menu
$pageScripts = ['validation', 'home'];   // loads assets/js/validation.js then home.js

/* -------------------------------------------------------------
   SAMPLE DATA (Phase 1 – frontend only)
   In the backend phase these arrays will be replaced by MySQL queries,
   e.g. SELECT * FROM tour_packages WHERE status = 'active' LIMIT 3.
   The keys already match the database column names to make that easy.
   ------------------------------------------------------------- */
$searchDestinations = ['Pokhara', 'Chitwan', 'Kathmandu', 'Everest Region', 'Lumbini', 'Mustang'];

$popularDestinations = [
    ['name' => 'Pokhara',        'image' => 'pokhara.jpg',   'packages' => 18],
    ['name' => 'Chitwan',        'image' => 'chitwan.jpg',   'packages' => 9],
    ['name' => 'Kathmandu',      'image' => 'kathmandu.jpg', 'packages' => 14],
    ['name' => 'Everest Region', 'image' => 'everest.jpg',   'packages' => 7],
];

$featuredPackages = [
    [
        'id' => 1, 'title' => 'Pokhara Lakeside Getaway', 'destination' => 'Pokhara', 'image' => 'pokhara.jpg',
        'description' => 'Boating on Phewa Lake, Sarangkot sunrise and the World Peace Pagoda.',
        'duration_days' => 3, 'max_people' => 20, 'price' => 15000, 'rating' => 4.8,
    ],
    [
        'id' => 2, 'title' => 'Chitwan Jungle Safari', 'destination' => 'Chitwan', 'image' => 'chitwan.jpg',
        'description' => 'Jeep safari, canoe ride on the Rapti River and Tharu cultural evening.',
        'duration_days' => 2, 'max_people' => 20, 'price' => 12000, 'rating' => 4.7,
    ],
    [
        'id' => 3, 'title' => 'Everest Base Camp Trek', 'destination' => 'Solukhumbu', 'image' => 'everest.jpg',
        'description' => 'The classic Himalayan trek through Namche Bazaar to the foot of Everest.',
        'duration_days' => 12, 'max_people' => 20, 'price' => 95000, 'rating' => 4.9,
    ],
];

$steps = [
    ['icon' => 'box',         'title' => 'Choose a package',        'text' => 'Browse tour packages by destination, budget and trip length.'],
    ['icon' => 'sliders',     'title' => 'Customise your itinerary', 'text' => 'Drag and drop activities to build the day-by-day plan that suits you.'],
    ['icon' => 'credit-card', 'title' => 'Book and pay securely',   'text' => 'Confirm your dates and travellers, then pay online in a few clicks.'],
];

$features = [
    ['icon' => 'route',  'title' => 'Flexible itineraries',   'text' => 'Reorder activities day by day with simple drag and drop.'],
    ['icon' => 'sun',    'title' => 'Live weather updates',   'text' => 'See the forecast for your destination before you travel.'],
    ['icon' => 'plane',  'title' => 'Flight information',     'text' => 'Check flights to your destination alongside your booking.'],
    ['icon' => 'shield', 'title' => 'Secure online payment',  'text' => 'Pay safely with cards, Khalti or eSewa. Every booking is protected.'],
];

// Example reviews for the design. Later these can come from a reviews table.
$testimonials = [
    ['name' => 'Sita Sharma',  'initials' => 'SS', 'trip' => 'Pokhara Lakeside Getaway',
     'quote' => 'Customising the itinerary was so easy. I moved the boating to the evening and the sunset was unforgettable.'],
    ['name' => 'James Miller', 'initials' => 'JM', 'trip' => 'Chitwan Jungle Safari',
     'quote' => 'Clear prices, instant confirmation and the weather forecast helped us pack properly. Highly recommended!'],
    ['name' => 'Anil Gurung',  'initials' => 'AG', 'trip' => 'Everest Base Camp Trek',
     'quote' => 'Booked the Everest trek for my family in ten minutes. The day-by-day plan kept everyone organised.'],
];

require __DIR__ . '/includes/header.php';
?>

<main id="main">

    <!-- ===== 1. Hero with search ===== -->
    <section class="hero" aria-labelledby="hero-title">
        <div class="container">
            <div class="hero__content">
                <p class="hero__badge"><?= icon('map-pin') ?> Explore Nepal with Book Easy</p>
                <h1 class="hero__title" id="hero-title">Discover Your Next Adventure</h1>
                <p class="hero__text">
                    Plan, customise and book your perfect journey in one place. Handpicked tour packages,
                    day-by-day itineraries you can tailor, and secure online payment.
                </p>
            </div>

            <!--
                Search form. It uses GET because searching does not change any data,
                and the search can be bookmarked or shared as a link.
                "novalidate" turns off the browser's own pop-ups so our JavaScript
                can show clearer messages beside each field (see assets/js/home.js).
            -->
            <form class="search-box" id="search-form" action="<?= e(url('pages/packages.php')) ?>" method="get" novalidate>
                <div class="search-box__fields">
                    <div class="search-field">
                        <?= icon('map-pin') ?>
                        <div class="search-field__body">
                            <label for="destination">Destination</label>
                            <select id="destination" name="destination" required aria-describedby="destination-error">
                                <option value="">Where to?</option>
                                <?php foreach ($searchDestinations as $place): ?>
                                    <option value="<?= e($place) ?>"><?= e($place) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <p class="field-error" id="destination-error" aria-live="polite"></p>
                        </div>
                    </div>

                    <div class="search-field">
                        <?= icon('calendar') ?>
                        <div class="search-field__body">
                            <label for="travel-date">Travel date</label>
                            <input type="date" id="travel-date" name="travel_date" required aria-describedby="travel-date-error">
                            <p class="field-error" id="travel-date-error" aria-live="polite"></p>
                        </div>
                    </div>

                    <div class="search-field">
                        <?= icon('users') ?>
                        <div class="search-field__body">
                            <label for="travellers">Travellers</label>
                            <input type="number" id="travellers" name="travellers" value="2" min="1" max="20" step="1"
                                   inputmode="numeric" required aria-describedby="travellers-error">
                            <p class="field-error" id="travellers-error" aria-live="polite"></p>
                        </div>
                    </div>

                    <button class="btn btn--primary btn--lg search-box__submit" type="submit">
                        <?= icon('search') ?> Search Packages
                    </button>
                </div>
                <p class="form-message" id="search-message" role="status" hidden></p>
            </form>

            <ul class="hero__stats">
                <li><strong>4.9/5</strong> <span>from 2,000+ travellers</span></li>
                <li><strong>120+</strong> <span>tour packages</span></li>
                <li><strong>100%</strong> <span>secure payments</span></li>
            </ul>
        </div>
    </section>

    <!-- ===== 2. Popular destinations ===== -->
    <section class="section" id="destinations" aria-labelledby="destinations-title">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Destinations</span>
                    <h2 class="section-title" id="destinations-title">Popular Destinations</h2>
                    <p class="section-subtitle">Explore the most-loved places in Nepal, from lakeside towns to the roof of the world.</p>
                </div>
                <a class="link-arrow" href="<?= e(url('pages/packages.php')) ?>">View all destinations <?= icon('arrow-right') ?></a>
            </div>

            <ul class="destination-grid">
                <?php foreach ($popularDestinations as $place): ?>
                    <li>
                        <a class="destination-card" href="<?= e(url('pages/packages.php?destination=' . urlencode($place['name']))) ?>">
                            <img src="<?= e(asset('images/destinations/' . $place['image'])) ?>" alt=""
                                 width="300" height="360" loading="lazy">
                            <span class="destination-card__info">
                                <span class="destination-card__name"><?= e($place['name']) ?></span>
                                <span class="destination-card__count"><?= (int) $place['packages'] ?> packages</span>
                            </span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </section>

    <!-- ===== 3. Featured tour packages ===== -->
    <section class="section section--alt" id="packages" aria-labelledby="packages-title">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Tour packages</span>
                    <h2 class="section-title" id="packages-title">Featured Tour Packages</h2>
                    <p class="section-subtitle">Our most popular trips, each with a day-by-day itinerary you can customise.</p>
                </div>
                <a class="btn btn--outline" href="<?= e(url('pages/packages.php')) ?>">View all packages</a>
            </div>

            <div class="package-grid">
                <?php foreach ($featuredPackages as $package): ?>
                    <?php include __DIR__ . '/includes/package-card.php'; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ===== 4. How it works ===== -->
    <section class="section" aria-labelledby="steps-title">
        <div class="container">
            <div class="section-head section-head--center">
                <span class="eyebrow">How it works</span>
                <h2 class="section-title" id="steps-title">Your trip in three simple steps</h2>
            </div>

            <ol class="steps-grid">
                <?php foreach ($steps as $number => $step): ?>
                    <li class="step-card">
                        <span class="step-card__number" aria-hidden="true"><?= sprintf('%02d', $number + 1) ?></span>
                        <span class="icon-box"><?= icon($step['icon']) ?></span>
                        <h3 class="step-card__title"><?= e($step['title']) ?></h3>
                        <p class="step-card__text"><?= e($step['text']) ?></p>
                    </li>
                <?php endforeach; ?>
            </ol>
        </div>
    </section>

    <!-- ===== 5. Why choose Book Easy ===== -->
    <section class="section section--dark" id="why-us" aria-labelledby="why-title">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Why Book Easy</span>
                    <h2 class="section-title" id="why-title">Why Choose Book Easy</h2>
                    <p class="section-subtitle">Everything you need to plan a trip, in one trusted platform.</p>
                </div>
            </div>

            <ul class="feature-grid">
                <?php foreach ($features as $feature): ?>
                    <li class="feature-card">
                        <span class="icon-box icon-box--solid"><?= icon($feature['icon']) ?></span>
                        <h3 class="feature-card__title"><?= e($feature['title']) ?></h3>
                        <p class="feature-card__text"><?= e($feature['text']) ?></p>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </section>

    <!-- ===== 6. Testimonials ===== -->
    <section class="section section--alt" aria-labelledby="reviews-title">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Testimonials</span>
                    <h2 class="section-title" id="reviews-title">What Our Travellers Say</h2>
                </div>
            </div>

            <div class="testimonial-grid">
                <?php foreach ($testimonials as $review): ?>
                    <figure class="testimonial-card">
                        <div class="testimonial-card__stars" role="img" aria-label="5 out of 5 stars">
                            <?= str_repeat(icon('star'), 5) ?>
                        </div>
                        <blockquote class="testimonial-card__quote">“<?= e($review['quote']) ?>”</blockquote>
                        <figcaption class="testimonial-card__author">
                            <span class="avatar" aria-hidden="true"><?= e($review['initials']) ?></span>
                            <span>
                                <strong><?= e($review['name']) ?></strong>
                                <small><?= e($review['trip']) ?></small>
                            </span>
                        </figcaption>
                    </figure>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ===== 7. Call to action ===== -->
    <section class="section" aria-labelledby="cta-title">
        <div class="container">
            <div class="cta">
                <div class="cta__content">
                    <h2 class="cta__title" id="cta-title">Ready for your next adventure?</h2>
                    <p class="cta__text">Create a free account to save itineraries, track bookings and get exclusive offers.</p>
                    <div class="cta__actions">
                        <a class="btn btn--white" href="<?= e(url('pages/packages.php')) ?>">Explore Packages</a>
                        <a class="btn btn--primary" href="<?= e(url('pages/register.php')) ?>">Create Free Account</a>
                    </div>
                </div>
                <img class="cta__image" src="<?= e(asset('images/destinations/mustang.jpg')) ?>"
                     alt="Red cliffs and a village in Upper Mustang" width="480" height="320" loading="lazy">
            </div>
        </div>
    </section>

</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
