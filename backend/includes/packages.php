<?php
/**
 * Book Easy – tour package logic (BACKEND)
 *
 * Everything about finding, filtering and sorting packages lives here, so the
 * pages only display results. Phase 8 will change getActivePackages() to read
 * from MySQL with PDO; the functions below and the pages can stay the same.
 */

const PACKAGES_PER_PAGE = 6;
const MAX_TRAVELLERS    = 20;
const MAX_PRICE_FILTER  = 10000000; // Rs 1 crore – anything above is not a real search

// Duration filter options: value in the URL => label and day range
const DURATION_FILTERS = [
    '1-3' => ['label' => '1–3 days', 'min' => 1, 'max' => 3],
    '4-7' => ['label' => '4–7 days', 'min' => 4, 'max' => 7],
    '8+'  => ['label' => '8+ days',  'min' => 8, 'max' => PHP_INT_MAX],
];

// Sort options: value in the URL => label in the dropdown
const SORT_OPTIONS = [
    'recommended'  => 'Recommended',
    'price_asc'    => 'Price: Low to High',
    'price_desc'   => 'Price: High to Low',
    'duration_asc' => 'Duration: Shortest first',
    'rating_desc'  => 'Top rated',
];

/* ---------- Reading packages ---------- */

/** All packages customers may see (status = 'active'). */
function getActivePackages(): array
{
    static $packages = null; // load once per page request

    if ($packages === null) {
        // PHASE 8: replace with
        //   SELECT * FROM tour_packages WHERE status = 'active'
        $allPackages = require __DIR__ . '/../data/sample-packages.php';
        $packages = array_values(array_filter(
            $allPackages,
            fn(array $package) => $package['status'] === 'active'
        ));
    }

    return $packages;
}

/**
 * One active package by its id, or null if there is no such (active) package.
 * PHASE 8: SELECT * FROM tour_packages WHERE package_id = ? AND status = 'active'
 *          (a prepared statement, so the id can never change the SQL)
 */
function getPackageById(int $id): ?array
{
    foreach (getActivePackages() as $package) {
        if ($package['id'] === $id) {
            return $package;
        }
    }
    return null;
}

/**
 * A package with everything the details page needs:
 * overview, gallery, included / not included and the day-by-day itinerary.
 * Returns null when the package does not exist or is inactive.
 */
function getPackageDetails(int $id): ?array
{
    $package = getPackageById($id);
    if ($package === null) {
        return null;
    }

    // PHASE 8: SELECT ... FROM itinerary_days WHERE package_id = ? ORDER BY day_number
    //          SELECT ... FROM activities WHERE day_id = ? ORDER BY sort_order, start_time
    $allDetails = require __DIR__ . '/../data/sample-package-details.php';
    $details = $allDetails[$id] ?? [];

    // Number the days (Day 1, Day 2 ...) in the order they are listed, and give
    // every activity an id. Sample ids are package id × 100 + a counter
    // (package 1 → 101, 102 ...). PHASE 8: these become activities.activity_id.
    $days = [];
    $counter = 0;
    foreach ($details['days'] ?? [] as $index => $day) {
        $day['day_number'] = $index + 1;
        $day['base']       = $day['base'] ?? $package['destination'];
        $day['free_from']  = $day['free_from'] ?? null;
        $day['free_until'] = $day['free_until'] ?? null;

        $activities = [];
        foreach ($day['activities'] ?? [] as $activity) {
            $counter++;
            $activity['id']           = $id * 100 + $counter;
            $activity['fixed']        = !empty($activity['fixed']);
            $activity['original_day'] = $day['day_number'];
            $activities[] = $activity;
        }
        $day['activities'] = $activities;
        $days[] = $day;
    }

    return $package + [
        'overview'     => $details['overview'] ?? $package['description'],
        'gallery'      => $details['gallery'] ?? [],
        'included'     => $details['included'] ?? [],
        'not_included' => $details['not_included'] ?? [],
        'days'         => $days,
    ];
}

/** Read a package id from the URL. Returns a positive whole number, or null. */
function readPackageId($value): ?int
{
    $id = readWholeNumber(is_string($value) ? $value : '', 1, PHP_INT_MAX);
    return is_int($id) ? $id : null;
}

/**
 * Read and check the booking card values (travel date and travellers) for one package.
 * Travellers must be from 1 to the package's maximum group size.
 * $isSubmitted is true when the user pressed "Book Now"; then the date is required.
 *
 * Returns ['travel_date' => ..., 'travellers' => ..., 'errors' => [field => message]].
 */
function readBookingSelection(array $query, array $package, bool $isSubmitted): array
{
    $errors = [];

    $travelDate = is_string($query['travel_date'] ?? null) ? trim($query['travel_date']) : '';
    if ($travelDate === '') {
        if ($isSubmitted) {
            $errors['travel_date'] = 'Choose your travel date.';
        }
    } else {
        $dateError = checkTravelDate($travelDate);
        if ($dateError !== '') {
            $errors['travel_date'] = $dateError;
            $travelDate = '';
        }
    }

    $maxPeople     = (int) $package['max_people'];
    $travellersRaw = is_string($query['travellers'] ?? null) ? mb_substr(trim($query['travellers']), 0, 10) : '';
    $travellers    = readWholeNumber($travellersRaw, 1, $maxPeople);

    if ($travellers === false) {
        // Keep what the user typed in the box so they can see and fix it.
        // 'travellers' is null, so no total price is shown until it is fixed.
        $errors['travellers'] = 'Travellers must be a whole number from 1 to ' . $maxPeople . '.';
        $travellers = null;
    } elseif ($travellers === null) {
        $travellers    = min(2, $maxPeople); // sensible starting value, as in the design
        $travellersRaw = (string) $travellers;
    }

    return [
        'travel_date'     => $travelDate,
        'travellers'      => $travellers,      // a valid number, or null
        'travellers_text' => $travellersRaw,   // what goes back into the input box
        'errors'          => $errors,
    ];
}

/** "3 Days / 2 Nights", or "1 Day" for a day trip. */
function formatDuration(int $days): string
{
    if ($days === 1) {
        return '1 Day';
    }
    $nights = $days - 1;
    return $days . ' Days / ' . $nights . ' ' . ($nights === 1 ? 'Night' : 'Nights');
}

/** Packages marked as featured, for the homepage. */
function getFeaturedPackages(int $limit = 3): array
{
    $featured = array_filter(getActivePackages(), fn(array $package) => !empty($package['featured']));
    return array_slice(array_values($featured), 0, $limit);
}

/** ['Pokhara' => 3, 'Chitwan' => 2, ...] – how many active packages each destination has. */
function getDestinationCounts(): array
{
    $counts = [];
    foreach (getActivePackages() as $package) {
        $name = $package['destination'];
        $counts[$name] = ($counts[$name] ?? 0) + 1;
    }
    return $counts;
}

/* ---------- Reading and checking the filters from the URL ---------- */

/**
 * Turn a value from the URL into a whole number.
 * Returns null when empty, false when invalid, otherwise the number.
 */
function readWholeNumber($value, int $min, int $max)
{
    if (!is_string($value) || trim($value) === '') {
        return null;
    }
    if (!preg_match('/^\d+$/', trim($value))) {
        return false;
    }
    $number = (int) $value;
    return ($number >= $min && $number <= $max) ? $number : false;
}

/**
 * Check a travel date in the "YYYY-MM-DD" format.
 * Returns an error message, or '' when the date is fine.
 * Used by the listing filters and the booking card on the details page.
 */
function checkTravelDate(string $value): string
{
    $date = DateTime::createFromFormat('!Y-m-d', $value);
    // format() must give back the same text, so "2027-02-30" (which PHP
    // would quietly turn into 2 March) is rejected
    if (!$date || $date->format('Y-m-d') !== $value) {
        return 'Travel date is not a valid date.';
    }
    if ($value < date('Y-m-d')) {
        return 'Travel date cannot be in the past.';
    }
    if ($value > date('Y-m-d', strtotime('+1 year'))) {
        return 'Tours can be booked up to one year ahead.';
    }
    return '';
}

/**
 * Read the search and filter values from $_GET and check every one.
 * NEVER trust values from the URL: anyone can type anything there.
 * Unknown values are ignored; values that look like a mistake produce a message.
 *
 * Returns ['filters' => [...], 'errors' => [...]].
 */
function readPackageFilters(array $query): array
{
    $errors = [];

    // Search text: at most 100 characters
    $search = is_string($query['q'] ?? null) ? trim($query['q']) : '';
    $search = mb_substr($search, 0, 100);

    // Destinations: one name from the homepage search, or several from the checkboxes.
    // Only names that really exist are kept.
    $chosen = $query['destination'] ?? [];
    if (!is_array($chosen)) {
        $chosen = [$chosen];
    }
    $chosen = array_filter($chosen, 'is_string');
    $destinations = array_values(array_intersect(array_keys(getDestinationCounts()), $chosen));

    // Price range
    $minPrice = readWholeNumber($query['min_price'] ?? '', 0, MAX_PRICE_FILTER);
    $maxPrice = readWholeNumber($query['max_price'] ?? '', 0, MAX_PRICE_FILTER);
    if ($minPrice === false) {
        $errors[] = 'Minimum price must be a whole number of rupees.';
        $minPrice = null;
    }
    if ($maxPrice === false) {
        $errors[] = 'Maximum price must be a whole number of rupees.';
        $maxPrice = null;
    }
    if ($minPrice !== null && $maxPrice !== null && $minPrice > $maxPrice) {
        $errors[] = 'Minimum price cannot be more than the maximum price.';
        $minPrice = $maxPrice = null;
    }

    // Duration: must be one of the known options
    $duration = $query['duration'] ?? '';
    $duration = (is_string($duration) && isset(DURATION_FILTERS[$duration])) ? $duration : '';

    // Travellers (from the homepage search)
    $travellers = readWholeNumber($query['travellers'] ?? '', 1, MAX_TRAVELLERS);
    if ($travellers === false) {
        $errors[] = 'Travellers must be a whole number from 1 to ' . MAX_TRAVELLERS . '.';
        $travellers = null;
    }

    // Travel date (from the homepage search): a real date, today or later
    $travelDate = is_string($query['travel_date'] ?? null) ? $query['travel_date'] : '';
    if ($travelDate !== '') {
        $dateError = checkTravelDate($travelDate);
        if ($dateError !== '') {
            $errors[] = $dateError;
            $travelDate = '';
        }
    }

    // Sort order and page number
    $sort = $query['sort'] ?? 'recommended';
    $sort = (is_string($sort) && isset(SORT_OPTIONS[$sort])) ? $sort : 'recommended';

    $page = readWholeNumber($query['page'] ?? '', 1, 1000);
    $page = is_int($page) ? $page : 1;

    return [
        'filters' => [
            'q'            => $search,
            'destinations' => $destinations,
            'min_price'    => $minPrice,
            'max_price'    => $maxPrice,
            'duration'     => $duration,
            'travellers'   => $travellers,
            'travel_date'  => $travelDate,
            'sort'         => $sort,
            'page'         => $page,
        ],
        'errors' => $errors,
    ];
}

/* ---------- Filtering, sorting and pages ---------- */

/** Keep only the packages that match every filter. */
function filterPackages(array $packages, array $filters): array
{
    return array_values(array_filter($packages, function (array $package) use ($filters) {
        if ($filters['q'] !== '') {
            $haystack = $package['title'] . ' ' . $package['destination'] . ' ' . $package['description'];
            if (mb_stripos($haystack, $filters['q']) === false) {
                return false;
            }
        }
        if ($filters['destinations'] && !in_array($package['destination'], $filters['destinations'], true)) {
            return false;
        }
        if ($filters['min_price'] !== null && $package['price'] < $filters['min_price']) {
            return false;
        }
        if ($filters['max_price'] !== null && $package['price'] > $filters['max_price']) {
            return false;
        }
        if ($filters['duration'] !== '') {
            $range = DURATION_FILTERS[$filters['duration']];
            if ($package['duration_days'] < $range['min'] || $package['duration_days'] > $range['max']) {
                return false;
            }
        }
        if ($filters['travellers'] !== null && $package['max_people'] < $filters['travellers']) {
            return false; // group too small for this many travellers
        }
        return true;
    }));
}

/** Put packages in the chosen order. 'recommended' keeps the original order. */
function sortPackages(array $packages, string $sort): array
{
    $compare = [
        'price_asc'    => fn($a, $b) => $a['price'] <=> $b['price'],
        'price_desc'   => fn($a, $b) => $b['price'] <=> $a['price'],
        'duration_asc' => fn($a, $b) => $a['duration_days'] <=> $b['duration_days'],
        'rating_desc'  => fn($a, $b) => $b['rating'] <=> $a['rating'],
    ];

    if (isset($compare[$sort])) {
        usort($packages, $compare[$sort]);
    }
    return $packages;
}

/**
 * Cut the list into pages.
 * Returns the packages for this page plus the numbers needed for "Showing 1–6 of 12".
 */
function paginatePackages(array $packages, int $page): array
{
    $total      = count($packages);
    $totalPages = max(1, (int) ceil($total / PACKAGES_PER_PAGE));
    $page       = min($page, $totalPages); // page 99 of 2 becomes page 2
    $offset     = ($page - 1) * PACKAGES_PER_PAGE;

    return [
        'items'      => array_slice($packages, $offset, PACKAGES_PER_PAGE),
        'total'      => $total,
        'page'       => $page,
        'totalPages' => $totalPages,
        'from'       => $total ? $offset + 1 : 0,
        'to'         => min($offset + PACKAGES_PER_PAGE, $total),
    ];
}

/**
 * The filters as URL values, leaving out empty ones, e.g.
 * ['destination' => ['Pokhara'], 'duration' => '1-3'].
 * Used to build links for pages, removable filter chips and "Clear".
 */
function packageFiltersToQuery(array $filters): array
{
    $query = [
        'q'           => $filters['q'],
        'destination' => $filters['destinations'],
        'min_price'   => $filters['min_price'],
        'max_price'   => $filters['max_price'],
        'duration'    => $filters['duration'],
        'travellers'  => $filters['travellers'],
        'travel_date' => $filters['travel_date'],
        'sort'        => $filters['sort'] === 'recommended' ? '' : $filters['sort'],
        'page'        => $filters['page'] > 1 ? $filters['page'] : '',
    ];

    return array_filter($query, fn($value) => $value !== '' && $value !== null && $value !== []);
}
