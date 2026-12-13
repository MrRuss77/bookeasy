/**
 * Book Easy – home.js (homepage only)
 * Validates the "Search Packages" form before it is sent.
 * Needs validation.js to be loaded first.
 */
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('search-form');
    if (!form) return;

    const destination = document.getElementById('destination');
    const travelDate = document.getElementById('travel-date');
    const travellers = document.getElementById('travellers');
    const formMessage = document.getElementById('search-message');

    // Stop the date picker offering days in the past
    travelDate.min = todayAsInputValue();

    const { validateAll } = setUpValidation([
        {
            input: destination,
            check: (value) => (isBlank(value) ? 'Please choose a destination.' : ''),
        },
        {
            input: travelDate,
            check: (value) => {
                if (isBlank(value)) return 'Please choose a travel date.';
                if (!isTodayOrLater(value)) return 'Travel date cannot be in the past.';
                return '';
            },
        },
        {
            input: travellers,
            check: (value) => {
                if (isBlank(value)) return 'Enter the number of travellers.';
                if (!isWholeNumberBetween(value, 1, 20)) return 'Enter a whole number from 1 to 20.';
                return '';
            },
        },
    ]);

    form.addEventListener('submit', (event) => {
        if (!validateAll()) {
            event.preventDefault(); // stop the form being sent
            showFormMessage(formMessage, 'error', 'Please fix the highlighted fields.');
            form.querySelector('.is-invalid').focus(); // take the user to the first problem
            return;
        }

        // Valid: let the browser send the search to pages/packages.php
        showFormMessage(formMessage, 'success', 'Searching for packages…');
    });

    // Hide the form message as soon as the user changes anything
    form.addEventListener('input', () => hideFormMessage(formMessage));
    form.addEventListener('change', () => {
        if (!form.querySelector('.is-invalid')) hideFormMessage(formMessage);
    });
});
