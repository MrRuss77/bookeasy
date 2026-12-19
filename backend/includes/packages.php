<?php
/**
 * Book Easy – tour package logic (BACKEND)
 *
 * Everything about finding, filtering and sorting packages lives here, so the
 * pages only display results. Packages come from MySQL (tour_packages and the
 * tables linked to it). Every query uses a prepared statement (see db.php).
 */
require_once __DIR__ . '/db.php';

const PACKAGES_PER_PAGE = 6;
const MAX_TRAVELLERS    = 20;
const MAX_PRICE_FILTER  = 10000000; // Rs 1 crore – anything above is not a real search

// Duration filter options: value in the URL => label and day range
const DURATION_FILTERS = [
    '1-3' => ['label' => '1–3 days', 'min' => 1, 'max' => 3],
    '4-7' => ['label' => '4–7 days', 'min' => 4, 'max' => 7],
    '8+'  => ['label' => '8+ days',  'min' => 8, 'max' => 255],
];

// Sort options: value in the URL => label in the dropdown
const SORT_OPTIONS = [
    'recommended'  => 'Recommended',
    'price_asc'    => 'Price: Low to High',
    'price_desc'   => 'Price: High to Low',
    'duration_asc' => 'Duration: Shortest first',
    'rating_desc'  => 'Top rated',
];

// The ORDER BY for each sort option. Column names cannot be sent as ? values,
// so the SQL is only ever picked from this fixed list, never built from the URL.
const SORT_SQL = [
    'recommended'  => 'is_featured DESC, package_id',
    'price_asc'    => 'price ASC, package_id',
    'price_desc'   => 'price DESC, package_id',
    'duration_asc' => 'duration_days ASC, package_id',
    'rating_desc'  => 'rating DESC, package_id',
];

// The columns every package query returns, renamed to the keys the pages use
const PACKAGE_COLUMNS = 'package_id AS id, title, destination, description, overview, duration_days,
                         price, max_people, image, rating, is_featured AS featured, status';

/* ---------- Reading packages ---------- */

/** Turn a database row into the array the pages use (numbers as numbers). */
function packageFromRow(array $row): array
{
    $row['id']            = (int) $row['id'];
    $row['duration_days'] = (int) $row['duration_days'];
    $row['max_people']    = (int) $row['max_people'];
    $row['price']         = (float) $row['price'];
    $row['rating']        = (float) $row['rating'];
    $row['featured']      = (bool) $row['featured'];
    return $row;
}

/** All packages customers may see (status = 'active'). */
function getActivePackages(): array
{
    $rows = dbQuery('SELECT ' . PACKAGE_COLUMNS . " FROM tour_packages WHERE status = 'active' ORDER BY package_id")->fetchAll();
    return array_map('packageFromRow', $rows);
}

/** How many active packages there are (homepage). */
function countActivePackages(): int
{
    return (int) dbQuery("SELECT COUNT(*) FROM tour_packages WHERE status = 'active'")->fetchColumn();
}

/**
 * One active package by its id, or null if there is no such (active) package.
 * The id is sent as a ? value, so it can never change the SQL.
 */
function getPackageById(int $id): ?array
{
    static $cache = [];
    if (!array_key_exists($id, $cache)) {
        $row = dbQuery('SELECT ' . PACKAGE_COLUMNS . " FROM tour_packages WHERE package_id = ? AND status = 'active'", [$id])->fetch();
        $cache[$id] = $row ? packageFromRow($row) : null;
    }
    return $cache[$id];
}

/**
 * A package with everything the details page needs:
 * overview, gallery, included / not included and the day-by-day itinerary.
 * Returns null when the package does not exist or is inactive.
 */
function getPackageDetails(int $id): ?array
{
    static $cache = [];
    if (array_key_exists($id, $cache)) {
        return $cache[$id];
    }

    $package = getPackageById($id);
    if ($package === null) {
        return $cache[$id] = null;
    }

    $gallery = dbQuery(
        'SELECT file_name AS file, alt_text AS alt FROM package_images WHERE package_id = ? ORDER BY sort_order',
        [$id]
    )->fetchAll();

    $included = $notIncluded = [];
    $items = dbQuery('SELECT item, is_included FROM package_inclusions WHERE package_id = ? ORDER BY sort_order', [$id]);
    foreach ($items as $item) {
        if ($item['is_included']) {
            $included[] = $item['item'];
        } else {
            $notIncluded[] = $item['item'];
        }
    }

    // TIME_FORMAT gives "07:30" instead of "07:30:00", which the itinerary rules compare as text
    $days = [];
    $dayRows = dbQuery(
        "SELECT day_id, day_number, title, description, base,
                TIME_FORMAT(free_from, '%H:%i') AS free_from, TIME_FORMAT(free_until, '%H:%i') AS free_until
         FROM itinerary_days WHERE package_id = ? ORDER BY day_number",
        [$id]
    )->fetchAll();
    foreach ($dayRows as $day) {
        $day['day_number'] = (int) $day['day_number'];
        $day['activities'] = [];
        $days[$day['day_id']] = $day;
    }

    $activityRows = dbQuery(
        "SELECT a.activity_id AS id, a.day_id, a.name, a.description, a.location, a.is_fixed,
                TIME_FORMAT(a.start_time, '%H:%i') AS start_time
         FROM activities a
         JOIN itinerary_days d ON d.day_id = a.day_id
         WHERE d.package_id = ?
         ORDER BY d.day_number, a.sort_order, a.start_time",
        [$id]
    )->fetchAll();
    foreach ($activityRows as $activity) {
        $day = &$days[$activity['day_id']];
        $activity['id']           = (int) $activity['id'];
        $activity['fixed']        = (bool) $activity['is_fixed'];
        $activity['original_day'] = $day['day_number'];
        unset($activity['day_id'], $activity['is_fixed']);
        $day['activities'][] = $activity;
        unset($day);
    }

    return $cache[$id] = $package + [
        'overview'     => $package['overview'] ?: $package['description'],
        'gallery'      => $gallery,
        'included'     => $included,
        'not_included' => $notIncluded,
        'days'         => array_values($days),
    ];
}

/** Read a package id from the URL. Returns a positive whole number, or null. */
function readPackageId($value): ?int
{
    $id = readWholeNumber(is_string($value) ? $value : '', 1, 4294967295);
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
        if ($isSubmitted) {
            $errors['travellers'] = 'Enter the number of travellers.';
        }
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
    $rows = dbQuery(
        'SELECT ' . PACKAGE_COLUMNS . " FROM tour_packages
         WHERE status = 'active' AND is_featured = 1
         ORDER BY package_id LIMIT " . max(1, $limit)   // $limit is an int, never user text
    )->fetchAll();
    return array_map('packageFromRow', $rows);
}

/** ['Pokhara' => 3, 'Chitwan' => 2, ...] – how many active packages each destination has. */
function getDestinationCounts(): array
{
    static $counts = null;
    if ($counts === null) {
        $rows = dbQuery(
            "SELECT destination, COUNT(*) AS total FROM tour_packages
             WHERE status = 'active' GROUP BY destination ORDER BY MIN(package_id)"
        )->fetchAll();
        $counts = array_map('intval', array_column($rows, 'total', 'destination'));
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
    if (!preg_match('/^\d{1,10}$/', trim($value))) {
        return false;
    }
    $number = (int) $value;
    return ($number >= $min && $number <= $max) ? $number : false;
}

/**
 * Check a travel date in the "YYYY-MM-DD" format.
 * Returns an error message, or '' when the date is fine.
 * Used by the listing filters, the booking card and checkout.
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

/* ---------- Searching (filters, sorting and pages in one SQL query) ---------- */

/**
 * Find the active packages that match every filter, sorted, one page at a time.
 * The WHERE clause is built from fixed pieces of SQL; every value the user
 * chose is sent separately as a ? value.
 *
 * Returns the packages for this page plus the numbers needed for "Showing 1–6 of 12".
 */
function searchPackages(array $filters): array
{
    $where  = ["status = 'active'"];
    $values = [];

    if ($filters['q'] !== '') {
        // \, % and _ have special meanings in LIKE, so they are escaped first
        $like = '%' . addcslashes($filters['q'], '\\%_') . '%';
        $where[] = '(title LIKE ? OR destination LIKE ? OR description LIKE ?)';
        array_push($values, $like, $like, $like);
    }
    if ($filters['destinations']) {
        // One ? per chosen destination: IN (?, ?)
        $where[] = 'destination IN (' . implode(', ', array_fill(0, count($filters['destinations']), '?')) . ')';
        array_push($values, ...$filters['destinations']);
    }
    if ($filters['min_price'] !== null) {
        $where[]  = 'price >= ?';
        $values[] = $filters['min_price'];
    }
    if ($filters['max_price'] !== null) {
        $where[]  = 'price <= ?';
        $values[] = $filters['max_price'];
    }
    if ($filters['duration'] !== '') {
        $range = DURATION_FILTERS[$filters['duration']];
        $where[] = 'duration_days BETWEEN ? AND ?';
        array_push($values, $range['min'], $range['max']);
    }
    if ($filters['travellers'] !== null) {
        $where[]  = 'max_people >= ?';   // the group must be big enough
        $values[] = $filters['travellers'];
    }
    $whereSql = implode(' AND ', $where);

    $total      = (int) dbQuery("SELECT COUNT(*) FROM tour_packages WHERE $whereSql", $values)->fetchColumn();
    $totalPages = max(1, (int) ceil($total / PACKAGES_PER_PAGE));
    $page       = min($filters['page'], $totalPages); // page 99 of 2 becomes page 2
    $offset     = ($page - 1) * PACKAGES_PER_PAGE;

    $orderBy = SORT_SQL[$filters['sort']] ?? SORT_SQL['recommended'];
    $rows = dbQuery(
        'SELECT ' . PACKAGE_COLUMNS . " FROM tour_packages WHERE $whereSql
         ORDER BY $orderBy LIMIT " . PACKAGES_PER_PAGE . ' OFFSET ' . (int) $offset,
        $values
    )->fetchAll();

    return [
        'items'      => array_map('packageFromRow', $rows),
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
