/**
 * Book Easy – validation.js
 * Reusable helpers for checking forms in the browser.
 * Used by the homepage search now, and by register/login forms in Phase 2.
 *
 * REMEMBER: this only improves the user experience. Anyone can switch off
 * JavaScript, so PHP must check every value again on the server.
 *
 * HTML each field needs:
 *   <input id="email" aria-describedby="email-error">
 *   <p class="field-error" id="email-error" aria-live="polite"></p>
 */

/** Show an error under a field and mark the field as invalid. */
function showFieldError(input, message) {
    const errorElement = document.getElementById(input.id + '-error');
    input.classList.add('is-invalid');
    input.setAttribute('aria-invalid', 'true'); // screen readers announce "invalid"
    if (errorElement) errorElement.textContent = message;
}

/** Remove the error from a field once it is correct. */
function clearFieldError(input) {
    const errorElement = document.getElementById(input.id + '-error');
    input.classList.remove('is-invalid');
    input.removeAttribute('aria-invalid');
    if (errorElement) errorElement.textContent = '';
}

/**
 * Show a message for the whole form.
 * type is 'success' or 'error'.
 */
function showFormMessage(element, type, message) {
    if (!element) return;
    element.className = 'form-message form-message--' + type;
    element.textContent = message;
    element.hidden = false;
}

function hideFormMessage(element) {
    if (element) element.hidden = true;
}

/** True when the value is empty or only spaces. */
function isBlank(value) {
    return value.trim() === '';
}

/** True when the value is a whole number between min and max (inclusive). */
function isWholeNumberBetween(value, min, max) {
    if (!/^\d+$/.test(value.trim())) return false; // digits only: no "2.5", "-1" or "e"
    const number = Number(value);
    return number >= min && number <= max;
}

/** Today's date as "YYYY-MM-DD", the format used by <input type="date">. */
function todayAsInputValue() {
    const today = new Date();
    const month = String(today.getMonth() + 1).padStart(2, '0');
    const day = String(today.getDate()).padStart(2, '0');
    return `${today.getFullYear()}-${month}-${day}`;
}

/** True when a "YYYY-MM-DD" date is a real date and is today or later. */
function isTodayOrLater(value) {
    if (!/^\d{4}-\d{2}-\d{2}$/.test(value)) return false;
    // Comparing "YYYY-MM-DD" strings works because they sort like dates
    return value >= todayAsInputValue();
}

/**
 * Attach validation to a form.
 *   rules: [{ input: element, check: (value) => 'error message' or '' }, ...]
 * Errors show on submit, and disappear as soon as the user fixes the field.
 * Returns a function that checks every field and returns true if all are valid.
 */
function setUpValidation(rules) {
    function validateRule(rule) {
        const message = rule.check(rule.input.value);
        if (message) {
            showFieldError(rule.input, message);
            return false;
        }
        clearFieldError(rule.input);
        return true;
    }

    rules.forEach((rule) => {
        // "change" for dropdowns and dates, "input" for typing
        const eventName = rule.input.tagName === 'SELECT' || rule.input.type === 'date' ? 'change' : 'input';
        rule.input.addEventListener(eventName, () => {
            // Only re-check fields that already show an error,
            // so we don't shout at the user while they are still typing.
            if (rule.input.classList.contains('is-invalid')) validateRule(rule);
        });
    });

    return function validateAll() {
        // map() runs EVERY rule, so all errors show at once (not just the first)
        const results = rules.map(validateRule);
        return results.every(Boolean);
    };
}
