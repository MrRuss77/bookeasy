<?php
/**
 * Book Easy – Tour package listing with search, filters, sorting and pages
 * URL: http://localhost/bookeasy/frontend/pages/packages.php
 *
 * How it works:
 *   1. The filter form uses method="get", so every choice goes into the URL
 *      (e.g. ?destination[]=Pokhara&duration=1-3). Results can be bookmarked or shared.
 *   2. PHP reads and CHECKS those values (backend/includes/packages.php),
 *      then ONE SQL query (with ? values) filters, sorts and picks the page.
 *   3. It works without JavaScript. packages.js only adds conveniences
 *      (sort changes apply at once, price check, mobile filter button).
 */
require_once __DIR__ . '/../../backend/config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../../backend/includes/packages.php';
require_once __DIR__ . '/../../backend/includes/auth.php';

// 1. Read and check the filters from the URL
['filters' => $filters, 'errors' => $filterErrors] = readPackageFilters($_GET);

// 2. Search the database: filters, sorting and the current page
$results           = searchPackages($filters);
$destinationCounts = getDestinationCounts();

$pageTitle   = 'Tour Packages – Book Easy';
$pageCss     = 'packages';
$activePage  = 'packages';
$pageScripts = ['validation', 'packages'];

require __DIR__ . '/../includes/header.php';

/**
 * Link to this page with some filters changed, e.g. a page number or a removed filter.
 * Any change of filter goes back to page 1.
 */
$packagesLink = function (array $changes = []) use ($filters): string {
    $query = packageFiltersToQuery(array_merge($filters, ['page' => 1], $changes));
    $queryString = http_build_query($query);
    // Make "destination[0]=…" look like the form's own "destination[]=…"
    $queryString = preg_replace('/%5B\d+%5D=/', '%5B%5D=', $queryString);
    return url('pages/packages.php') . ($queryString !== '' ? '?' . $queryString : '');
};

// 3. Active filter "chips" – each one has a link that removes just that filter
$chips = [];
if ($filters['q'] !== '') {
    $chips[] = ['label' => '“' . $filters['q'] . '”', 'remove' => $packagesLink(['q' => ''])];
}
foreach ($filters['destinations'] as $name) {
    $others = array_values(array_diff($filters['destinations'], [$name]));
    $chips[] = ['label' => $name, 'remove' => $packagesLink(['destinations' => $others])];
}
if ($filters['min_price'] !== null || $filters['max_price'] !== null) {
    if ($filters['min_price'] !== null && $filters['max_price'] !== null) {
        $priceLabel = formatPrice($filters['min_price']) . ' – ' . formatPrice($filters['max_price']);
    } elseif ($filters['min_price'] !== null) {
        $priceLabel = 'From ' . formatPrice($filters['min_price']);
    } else {
        $priceLabel = 'Up to ' . formatPrice($filters['max_price']);
    }
    $chips[] = ['label' => $priceLabel, 'remove' => $packagesLink(['min_price' => null, 'max_price' => null])];
}
if ($filters['duration'] !== '') {
    $chips[] = ['label' => DURATION_FILTERS[$filters['duration']]['label'], 'remove' => $packagesLink(['duration' => ''])];
}
if ($filters['travellers'] !== null) {
    $label = $filters['travellers'] . ' ' . ($filters['travellers'] === 1 ? 'traveller' : 'travellers');
    $chips[] = ['label' => $label, 'remove' => $packagesLink(['travellers' => null])];
}
if ($filters['travel_date'] !== '') {
    $label = 'Travel date: ' . date('j M Y', strtotime($filters['travel_date']));
    $chips[] = ['label' => $label, 'remove' => $packagesLink(['travel_date' => ''])];
}

$activeFilterCount = count($chips);

// The details links keep the travel date and travellers, so the booking card is pre-filled
$cardLinkQuery = array_filter([
    'travel_date' => $filters['travel_date'],
    'travellers'  => $filters['travellers'],
], fn($value) => $value !== '' && $value !== null);
?>

<main id="main">

    <!-- ===== Page header: breadcrumb, title, search ===== -->
    <section class="page-header">
        <div class="container page-header__inner">
            <div>
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <ol>
                        <li><a href="<?= e(url('index.php')) ?>">Home</a></li>
                        <li aria-current="page">Tour Packages</li>
                    </ol>
                </nav>
                <h1 class="page-header__title">Tour Packages</h1>
                <p class="page-header__subtitle">
                    <?= $results['total'] ?> <?= $results['total'] === 1 ? 'package' : 'packages' ?> found across Nepal
                </p>
            </div>

            <!-- These two belong to the filter form below (form="filters-form"),
                 so searching keeps the filters you already chose. -->
            <div class="header-search" role="search">
                <?= icon('search') ?>
                <label class="visually-hidden" for="search-text">Search packages or destinations</label>
                <input type="search" id="search-text" name="q" form="filters-form"
                       value="<?= e($filters['q']) ?>" maxlength="100"
                       placeholder="Search packages or destinations">
                <button class="btn btn--primary btn--sm" type="submit" form="filters-form">Search</button>
            </div>
        </div>
    </section>

    <section class="section section--alt listing">
        <div class="container listing__layout">

            <!-- ===== Filters sidebar ===== -->
            <aside class="filters" id="filters-panel" aria-label="Filter packages">
                <form id="filters-form" action="<?= e(url('pages/packages.php')) ?>" method="get" novalidate>
                    <div class="filters__head">
                        <h2 class="filters__title"><?= icon('sliders') ?> Filters</h2>
                        <a class="filters__clear" href="<?= e(url('pages/packages.php')) ?>">Clear all</a>
                    </div>

                    <!-- Values from the homepage search are kept while filtering -->
                    <?php if ($filters['travellers'] !== null): ?>
                        <input type="hidden" name="travellers" value="<?= (int) $filters['travellers'] ?>">
                    <?php endif; ?>
                    <?php if ($filters['travel_date'] !== ''): ?>
                        <input type="hidden" name="travel_date" value="<?= e($filters['travel_date']) ?>">
                    <?php endif; ?>

                    <fieldset class="filter-group">
                        <legend class="filter-group__title">Destination</legend>
                        <?php foreach ($destinationCounts as $name => $count): ?>
                            <label class="filter-option">
                                <input type="checkbox" name="destination[]" value="<?= e($name) ?>"
                                    <?= in_array($name, $filters['destinations'], true) ? 'checked' : '' ?>>
                                <span class="filter-option__label"><?= e($name) ?></span>
                                <span class="filter-option__count" aria-label="<?= $count ?> packages"><?= $count ?></span>
                            </label>
                        <?php endforeach; ?>
                    </fieldset>

                    <fieldset class="filter-group">
                        <legend class="filter-group__title">Price per person (Rs)</legend>
                        <div class="price-inputs">
                            <div>
                                <label class="filter-label" for="min-price">Min</label>
                                <input class="form-control" type="number" id="min-price" name="min_price"
                                       min="0" step="500" inputmode="numeric" placeholder="0"
                                       value="<?= e($filters['min_price'] ?? '') ?>" aria-describedby="min-price-error">
                            </div>
                            <div>
                                <label class="filter-label" for="max-price">Max</label>
                                <input class="form-control" type="number" id="max-price" name="max_price"
                                       min="0" step="500" inputmode="numeric" placeholder="Any"
                                       value="<?= e($filters['max_price'] ?? '') ?>" aria-describedby="max-price-error">
                            </div>
                        </div>
                        <p class="field-error" id="min-price-error" aria-live="polite"></p>
                        <p class="field-error" id="max-price-error" aria-live="polite"></p>
                    </fieldset>

                    <fieldset class="filter-group">
                        <legend class="filter-group__title">Duration</legend>
                        <label class="filter-option">
                            <input type="radio" name="duration" value="" <?= $filters['duration'] === '' ? 'checked' : '' ?>>
                            <span class="filter-option__label">Any length</span>
                        </label>
                        <?php foreach (DURATION_FILTERS as $value => $option): ?>
                            <label class="filter-option">
                                <input type="radio" name="duration" value="<?= e($value) ?>"
                                    <?= $filters['duration'] === $value ? 'checked' : '' ?>>
                                <span class="filter-option__label"><?= e($option['label']) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </fieldset>

                    <button class="btn btn--primary btn--block" type="submit">Apply Filters</button>
                </form>
            </aside>

            <!-- ===== Results ===== -->
            <div class="listing__results">
                <div class="results-toolbar">
                    <button class="btn btn--outline btn--sm filters-toggle" type="button"
                            aria-controls="filters-panel" aria-expanded="false">
                        <?= icon('sliders') ?> Filters<?= $activeFilterCount ? ' (' . $activeFilterCount . ')' : '' ?>
                    </button>

                    <p class="results-toolbar__count" aria-live="polite">
                        <?php if ($results['total']): ?>
                            Showing <?= $results['from'] ?>–<?= $results['to'] ?> of <?= $results['total'] ?>
                        <?php else: ?>
                            No packages found
                        <?php endif; ?>
                    </p>

                    <?php if ($chips): ?>
                        <ul class="chips" aria-label="Active filters">
                            <?php foreach ($chips as $chip): ?>
                                <li class="chip">
                                    <?= e($chip['label']) ?>
                                    <a class="chip__remove" href="<?= e($chip['remove']) ?>"
                                       aria-label="Remove filter: <?= e($chip['label']) ?>"><?= icon('close') ?></a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>

                    <div class="sort">
                        <label for="sort">Sort by:</label>
                        <select class="sort__select" id="sort" name="sort" form="filters-form">
                            <?php foreach (SORT_OPTIONS as $value => $label): ?>
                                <option value="<?= e($value) ?>" <?= $filters['sort'] === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <!-- Without JavaScript the sort is applied with this button -->
                        <noscript><button class="btn btn--outline btn--sm" type="submit" form="filters-form">Sort</button></noscript>
                    </div>
                </div>

                <?php if ($filterErrors): ?>
                    <div class="form-message form-message--error listing__errors" role="alert">
                        <?= icon('alert-circle') ?>
                        <div>
                            Some filters were ignored:
                            <ul>
                                <?php foreach ($filterErrors as $error): ?>
                                    <li><?= e($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($filters['travel_date'] !== ''): ?>
                    <p class="listing__note"><?= icon('calendar') ?>
                        Availability for your travel date is confirmed when you book.
                    </p>
                <?php endif; ?>

                <?php if ($results['items']): ?>
                    <div class="package-grid listing__grid">
                        <?php foreach ($results['items'] as $package): ?>
                            <?php include __DIR__ . '/../includes/package-card.php'; ?>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <span class="icon-box"><?= icon('search') ?></span>
                        <h2 class="empty-state__title">No packages match your search</h2>
                        <p>Try removing a filter, widening the price range or searching for a different place.</p>
                        <a class="btn btn--primary" href="<?= e(url('pages/packages.php')) ?>">Show all packages</a>
                    </div>
                <?php endif; ?>

                <?php if ($results['totalPages'] > 1): ?>
                    <nav class="pagination" aria-label="Pages">
                        <?php if ($results['page'] > 1): ?>
                            <a class="pagination__link" href="<?= e($packagesLink(['page' => $results['page'] - 1])) ?>"
                               aria-label="Previous page"><?= icon('arrow-left') ?></a>
                        <?php endif; ?>

                        <?php for ($number = 1; $number <= $results['totalPages']; $number++): ?>
                            <?php if ($number === $results['page']): ?>
                                <span class="pagination__link is-current" aria-current="page"><?= $number ?></span>
                            <?php else: ?>
                                <a class="pagination__link" href="<?= e($packagesLink(['page' => $number])) ?>"
                                   aria-label="Page <?= $number ?>"><?= $number ?></a>
                            <?php endif; ?>
                        <?php endfor; ?>

                        <?php if ($results['page'] < $results['totalPages']): ?>
                            <a class="pagination__link" href="<?= e($packagesLink(['page' => $results['page'] + 1])) ?>"
                               aria-label="Next page"><?= icon('arrow-right') ?></a>
                        <?php endif; ?>
                    </nav>
                <?php endif; ?>
            </div>
        </div>
    </section>

</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
