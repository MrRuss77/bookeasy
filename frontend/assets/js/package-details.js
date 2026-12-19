/**
 * Book Easy – package-details.js (package details page only)
 * The page works without JavaScript; this file adds:
 *   1. Photo gallery: click a thumbnail to show it as the big photo
 *   2. "Expand all / Collapse all" for the day-by-day itinerary
 *   3. Booking card: − / + buttons, live total price, and checks before sending
 * Needs validation.js to be loaded first.
 * PHP checks the booking values again (readBookingSelection in packages.php).
 */
document.addEventListener('DOMContentLoaded', () => {
    setUpGallery();
    setUpExpandAll();
    setUpBookingCard();
});

/* ---------- 1. Photo gallery ---------- */
function setUpGallery() {
    const mainPhoto = document.getElementById('gallery-main');
    const thumbs = document.querySelectorAll('.gallery__thumb');

    thumbs.forEach((thumb) => {
        thumb.addEventListener('click', () => {
            mainPhoto.src = thumb.dataset.src;
            mainPhoto.alt = thumb.dataset.alt;
            thumbs.forEach((other) => other.setAttribute('aria-pressed', String(other === thumb)));
        });
    });
}

/* ---------- 2. Expand / collapse all days ---------- */
function setUpExpandAll() {
    const button = document.getElementById('toggle-days');
    if (!button) return;

    const days = Array.from(document.querySelectorAll('.day'));
    button.hidden = false; // only useful with JavaScript, so it starts hidden

    // The label follows the days, also when the user opens or closes one by hand
    function updateLabel() {
        const allOpen = days.every((day) => day.open);
        button.textContent = allOpen ? 'Collapse all' : 'Expand all';
    }

    button.addEventListener('click', () => {
        const openAll = !days.every((day) => day.open);
        days.forEach((day) => { day.open = openAll; });
        updateLabel();
    });

    days.forEach((day) => day.addEventListener('toggle', updateLabel));
    updateLabel();
}

/* ---------- 3. Booking card ---------- */
function setUpBookingCard() {
    const form = document.getElementById('booking-form');
    if (!form) return;

    const price = Number(form.dataset.price);
    const maxPeople = Number(form.dataset.maxPeople);
    const dateInput = document.getElementById('travel-date');
    const travellersInput = document.getElementById('travellers');
    const stepButtons = form.querySelectorAll('.stepper__button');
    const message = document.getElementById('booking-message');

    const priceLine = document.getElementById('price-line');
    const subtotal = document.getElementById('price-subtotal');
    const total = document.getElementById('price-total');

    // "Rs 15,000", the same format as formatPrice() in PHP
    const formatPrice = (amount) => 'Rs ' + amount.toLocaleString('en-US');

    function oneYearFromToday() {
        const date = new Date();
        date.setFullYear(date.getFullYear() + 1);
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        return `${date.getFullYear()}-${month}-${day}`;
    }

    const { validateAll } = setUpValidation([
        {
            input: dateInput,
            check: (value) => {
                if (isBlank(value)) return 'Choose your travel date.';
                if (!isTodayOrLater(value)) return 'Travel date cannot be in the past.';
                if (value > oneYearFromToday()) return 'Tours can be booked up to one year ahead.';
                return '';
            },
        },
        {
            input: travellersInput,
            check: (value) => (isWholeNumberBetween(value, 1, maxPeople)
                ? ''
                : `Travellers must be a whole number from 1 to ${maxPeople}.`),
        },
    ]);

    // Update the price summary and the − / + buttons
    function updateSummary() {
        const value = travellersInput.value;
        const count = isWholeNumberBetween(value, 1, maxPeople) ? Number(value) : null;

        if (count !== null) {
            priceLine.textContent = `${formatPrice(price)} × ${count} ${count === 1 ? 'traveller' : 'travellers'}`;
            subtotal.textContent = formatPrice(price * count);
            total.textContent = formatPrice(price * count);
        } else {
            subtotal.textContent = '–';
            total.textContent = '–';
        }

        stepButtons.forEach((button) => {
            const step = Number(button.dataset.step);
            button.disabled = count === null || count + step < 1 || count + step > maxPeople;
        });
    }

    // The − / + buttons only work with JavaScript, so they start hidden in the HTML
    stepButtons.forEach((button) => {
        button.hidden = false;
        button.addEventListener('click', () => {
            const next = Number(travellersInput.value) + Number(button.dataset.step);
            if (next >= 1 && next <= maxPeople) {
                travellersInput.value = String(next);
                travellersInput.dispatchEvent(new Event('input'));
            }
        });
    });

    travellersInput.addEventListener('input', () => {
        updateSummary();
        hideFormMessage(message); // the old message no longer matches the form
    });
    dateInput.addEventListener('change', () => hideFormMessage(message));

    form.addEventListener('submit', (event) => {
        if (!validateAll()) {
            event.preventDefault();
            showFormMessage(message, 'error', 'Please fix the highlighted fields.');
            form.querySelector('.is-invalid').focus();
        }
        // If valid, the form is sent to PHP, which checks everything again.
        // PHASE 8: this will create a real booking and go on to payment.
    });

    updateSummary();
}
