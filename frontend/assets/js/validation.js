/**
 * Book Easy – validation.js
 * Reusable helpers for checking forms in the browser.
 * Used by the homepage search, the register form and (next) the login form.
 *
 * REMEMBER: this only improves the user experience. Anyone can switch off
 * JavaScript, so PHP must check every value again on the server.
 *
 * HTML each field needs:
 *   <input id="email" aria-describedby="email-error">
 *   <p class="field-error" id="email-error" aria-live="polite"></p>
 */

/* ---------- Showing and clearing messages ---------- */

/** Show an error under a field and mark the field as invalid. */
function showFieldError(input, message) {
    const errorElement = document.getElementById(input.id + '-error');
    input.classList.remove('is-valid');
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

/** Show a message for the whole form. type is 'success' or 'error'. */
function showFormMessage(element, type, message) {
    if (!element) return;
    element.className = 'form-message form-message--' + type;
    element.textContent = message;
    element.hidden = false;
}

function hideFormMessage(element) {
    if (element) element.hidden = true;
}

/* ---------- Checks (each returns true or false) ---------- */

/** True when the value is empty or only spaces. */
function isBlank(value) {
    return value.trim() === '';
}

/**
 * Names: letters (any language), spaces, apostrophes, hyphens and dots,
 * starting with a letter. "Sita Sharma", "O'Neil", "Jean-Luc" are fine; "R2D2" is not.
 * \p{L} means "any letter" and \p{M} means accent/vowel marks (needed for
 * Nepali names like "सीता", where ी is a mark). Both need the u flag.
 */
function isValidName(value) {
    return /^\p{L}[\p{L}\p{M} .'-]*$/u.test(value.trim());
}

/**
 * A practical email check: something@something.something, no spaces.
 * (No regex can catch every invalid email; the backend will send a
 * confirmation email or check for duplicates later.)
 */
function isValidEmail(value) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value.trim());
}

/** Which password rules are met. Used for the error message and the live checklist. */
function getPasswordChecks(password) {
    return {
        length: password.length >= 8,
        upper: /[A-Z]/.test(password),
        lower: /[a-z]/.test(password),
        number: /\d/.test(password),
        special: /[^A-Za-z0-9]/.test(password), // anything that is not a letter or digit
    };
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

/** True when a "YYYY-MM-DD" date is today or later. */
function isTodayOrLater(value) {
    if (!/^\d{4}-\d{2}-\d{2}$/.test(value)) return false;
    // Comparing "YYYY-MM-DD" strings works because they sort like dates
    return value >= todayAsInputValue();
}

/* ---------- Ready-made field checks (register and profile forms) ---------- */
/* Each returns an error message, or '' when the value is fine.
   The same rules are checked again in PHP (backend/includes/account.php). */

function checkFullName(value) {
    const name = value.trim();
    if (isBlank(name)) return 'Please enter your full name.';
    if (name.length < 2) return 'Name must be at least 2 characters.';
    if (!isValidName(name)) return 'Use letters, spaces, hyphens (-) or apostrophes (\') only.';
    return '';
}

function checkEmail(value) {
    if (isBlank(value)) return 'Please enter your email address.';
    if (!isValidEmail(value)) return 'Enter a valid email, e.g. name@example.com.';
    return '';
}

/** A new password must meet every rule (same rules as validation.php). */
function checkNewPassword(value) {
    if (value === '') return 'Please create a password.';
    const checks = getPasswordChecks(value);
    const missing = [];
    if (!checks.length) missing.push('at least 8 characters');
    if (!checks.upper) missing.push('an uppercase letter');
    if (!checks.lower) missing.push('a lowercase letter');
    if (!checks.number) missing.push('a number');
    if (!checks.special) missing.push('a special character');
    return missing.length ? 'Password needs ' + missing.join(', ') + '.' : '';
}

/**
 * Optional phone number, checked against the format of the selected country.
 * The <select> options carry data-pattern / data-rule (set by PHP from PHONE_FORMATS).
 * Spaces and dashes are ignored, so "98 1234-5678" counts as "9812345678".
 */
function checkPhone(value, countrySelect) {
    const digits = value.replace(/[\s-]/g, '');
    if (digits === '') return ''; // optional field
    const option = countrySelect.options[countrySelect.selectedIndex];
    if (!/^\d+$/.test(digits)) return 'Phone number can contain digits only.';
    if (!new RegExp(option.dataset.pattern).test(digits)) return `For ${countrySelect.value}: ${option.dataset.rule}.`;
    return '';
}

/** Show the selected country's example and rule next to the phone field. */
function updatePhoneHint(countrySelect, phoneInput, hintElement) {
    const option = countrySelect.options[countrySelect.selectedIndex];
    phoneInput.placeholder = option.dataset.example;
    hintElement.textContent = option.dataset.rule;
}

/* ---------- Connecting checks to a form ---------- */

/**
 * Attach validation to a form.
 *   rules: [{ input: element, check: (value) => 'error message' or '' }, ...]
 *   For checkboxes, value is true/false (ticked or not).
 *
 * When it runs:
 *   - on submit: every field (call the returned validateAll function)
 *   - when the user leaves a field they typed in (blur)
 *   - while typing, but only in a field that already shows an error,
 *     so the error disappears as soon as it is fixed
 *
 * Returns { validateAll, validateField }.
 */
function setUpValidation(rules) {
    function valueOf(input) {
        return input.type === 'checkbox' ? input.checked : input.value;
    }

    function validateRule(rule) {
        const value = valueOf(rule.input);
        const message = rule.check(value);
        if (message) {
            showFieldError(rule.input, message);
            return false;
        }
        clearFieldError(rule.input);
        // Green border as a "success" sign, but not on empty optional fields
        const hasValue = typeof value === 'string' ? !isBlank(value) : value;
        rule.input.classList.toggle('is-valid', Boolean(hasValue) && rule.input.type !== 'checkbox');
        return true;
    }

    rules.forEach((rule) => {
        const input = rule.input;
        const usesChange = input.tagName === 'SELECT' || input.type === 'date' || input.type === 'checkbox';

        input.addEventListener(usesChange ? 'change' : 'input', () => {
            if (usesChange || input.classList.contains('is-invalid')) validateRule(rule);
        });

        // Check a field when the user leaves it, if they typed something
        input.addEventListener('blur', () => {
            if (!usesChange && !isBlank(input.value)) validateRule(rule);
        });
    });

    function validateAll() {
        // map() runs EVERY rule, so all errors show at once (not just the first)
        return rules.map(validateRule).every(Boolean);
    }

    function validateField(input) {
        const rule = rules.find((r) => r.input === input);
        return rule ? validateRule(rule) : true;
    }

    return { validateAll, validateField };
}
