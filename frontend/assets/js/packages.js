/**
 * Book Easy – packages.js (tour package listing only)
 * The page already works without JavaScript; this file adds:
 *   1. a price check before the filters are applied,
 *   2. sorting as soon as a new order is chosen,
 *   3. shorter URLs (empty fields are not sent),
 *   4. the "Filters" button that opens the filters on small screens.
 * Needs validation.js to be loaded first.
 */
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('filters-form');
    if (!form) return;

    const minPrice = document.getElementById('min-price');
    const maxPrice = document.getElementById('max-price');
    const sortSelect = document.getElementById('sort');
    const filtersPanel = document.getElementById('filters-panel');
    const filtersToggle = document.querySelector('.filters-toggle');

    /* ---------- 1. Price check ---------- */

    function checkPrice(value) {
        if (isBlank(value)) return ''; // empty = no limit
        if (!isWholeNumberBetween(value, 0, 10000000)) return 'Enter a whole number of rupees.';
        return '';
    }

    const { validateAll, validateField } = setUpValidation([
        { input: minPrice, check: checkPrice },
        {
            input: maxPrice,
            check: (value) => {
                const message = checkPrice(value);
                if (message) return message;
                const bothFilled = !isBlank(value) && !isBlank(minPrice.value);
                if (bothFilled && Number(minPrice.value) > Number(value)) {
                    return 'Max must be at least the min price.';
                }
                return '';
            },
        },
    ]);

    // Changing the minimum can fix (or break) the maximum, so re-check it
    minPrice.addEventListener('input', () => {
        if (maxPrice.classList.contains('is-invalid')) validateField(maxPrice);
    });

    /* ---------- 3. Don't send empty fields ---------- */

    form.addEventListener('submit', (event) => {
        if (!validateAll()) {
            event.preventDefault();
            openFilters(); // make sure the error is visible on small screens
            form.querySelector('.is-invalid').focus();
            return;
        }

        // Fields that belong to this form, including the search box and sort
        // menu that sit outside it (form="filters-form")
        Array.from(form.elements).forEach((field) => {
            const isEmptyText = field.name && (field.type === 'search' || field.type === 'number') && isBlank(field.value);
            const isDefaultSort = field === sortSelect && field.value === 'recommended';
            const isAnyDuration = field.name === 'duration' && field.checked && field.value === '';
            // "disabled" fields are left out of the URL; the page reloads anyway
            if (isEmptyText || isDefaultSort || isAnyDuration) field.disabled = true;
        });
    });

    // If the user comes back with the browser's Back button, the page may be
    // restored from memory with those fields still disabled – switch them back on.
    window.addEventListener('pageshow', () => {
        Array.from(form.elements).forEach((field) => { field.disabled = false; });
    });

    /* ---------- 2. Sort straight away ---------- */

    sortSelect.addEventListener('change', () => form.requestSubmit());

    /* ---------- 4. Filters button on small screens ---------- */

    function openFilters() {
        if (!filtersPanel.classList.contains('is-open')) setFiltersOpen(true);
    }

    function setFiltersOpen(isOpen) {
        filtersPanel.classList.toggle('is-open', isOpen);
        filtersToggle.setAttribute('aria-expanded', String(isOpen));
    }

    filtersToggle.addEventListener('click', () => {
        const isOpen = filtersToggle.getAttribute('aria-expanded') === 'true';
        setFiltersOpen(!isOpen);
        if (!isOpen) filtersPanel.querySelector('input').focus();
    });
});
