/**
 * Book Easy – register.js (registration page only)
 * Checks the registration form before it is sent.
 * Needs validation.js to be loaded first.
 */
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('register-form');
    if (!form) return;

    const fullName = document.getElementById('full-name');
    const email = document.getElementById('email');
    const countryCode = document.getElementById('country-code');
    const phone = document.getElementById('phone');
    const phoneHint = document.getElementById('phone-hint');
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirm-password');
    const terms = document.getElementById('terms');
    const formMessage = document.getElementById('register-message');
    const passwordRuleItems = document.querySelectorAll('#password-rules [data-rule]');

    /* ---------- Phone format follows the selected country ---------- */

    // The format comes from data- attributes on the selected <option> (set by PHP)
    function selectedPhoneFormat() {
        const option = countryCode.options[countryCode.selectedIndex];
        return {
            pattern: new RegExp(option.dataset.pattern),
            example: option.dataset.example,
            rule: option.dataset.rule,
        };
    }

    // Remove spaces and dashes so "98 1234-5678" is accepted as "9812345678"
    function phoneDigits() {
        return phone.value.replace(/[\s-]/g, '');
    }

    function updatePhoneFormat() {
        const format = selectedPhoneFormat();
        phone.placeholder = format.example;
        phoneHint.textContent = format.rule;
        if (!isBlank(phone.value)) validateField(phone); // re-check for the new country
    }

    /* ---------- Live password checklist ---------- */

    function updatePasswordChecklist() {
        const checks = getPasswordChecks(password.value);
        passwordRuleItems.forEach((item) => {
            item.classList.toggle('is-met', checks[item.dataset.rule]);
        });
    }

    /* ---------- The rules for each field ---------- */

    const { validateAll, validateField } = setUpValidation([
        {
            input: fullName,
            check: (value) => {
                const name = value.trim();
                if (isBlank(name)) return 'Please enter your full name.';
                if (name.length < 2) return 'Name must be at least 2 characters.';
                if (!isValidName(name)) return 'Use letters, spaces, hyphens (-) or apostrophes (\') only.';
                return '';
            },
        },
        {
            input: email,
            check: (value) => {
                if (isBlank(value)) return 'Please enter your email address.';
                if (!isValidEmail(value)) return 'Enter a valid email, e.g. name@example.com.';
                return '';
            },
        },
        {
            input: phone,
            check: (value) => {
                if (isBlank(value)) return ''; // optional field
                const format = selectedPhoneFormat();
                if (!/^\d+$/.test(phoneDigits())) return 'Phone number can contain digits only.';
                if (!format.pattern.test(phoneDigits())) return `For ${countryCode.value}: ${format.rule}.`;
                return '';
            },
        },
        {
            input: password,
            check: (value) => {
                if (value === '') return 'Please create a password.';
                const checks = getPasswordChecks(value);
                const missing = [];
                if (!checks.length) missing.push('at least 8 characters');
                if (!checks.upper) missing.push('an uppercase letter');
                if (!checks.lower) missing.push('a lowercase letter');
                if (!checks.number) missing.push('a number');
                if (!checks.special) missing.push('a special character');
                return missing.length ? 'Password needs ' + missing.join(', ') + '.' : '';
            },
        },
        {
            input: confirmPassword,
            check: (value) => {
                if (value === '') return 'Please confirm your password.';
                if (value !== password.value) return 'Passwords do not match.';
                return '';
            },
        },
        {
            input: terms,
            check: (isTicked) => (isTicked ? '' : 'Please accept the Terms & Conditions to continue.'),
        },
    ]);

    /* ---------- Events ---------- */

    countryCode.addEventListener('change', updatePhoneFormat);

    password.addEventListener('input', () => {
        updatePasswordChecklist();
        // If the user changes the password after confirming it, re-check the match
        if (confirmPassword.value !== '') validateField(confirmPassword);
    });

    form.addEventListener('submit', (event) => {
        // For now we ALWAYS stop the real submit: the PHP code that saves the
        // account is not written yet (backend phase). We do not pretend it saved.
        event.preventDefault();

        if (!validateAll()) {
            showFormMessage(formMessage, 'error', 'Please fix the highlighted fields.');
            form.querySelector('.is-invalid').focus(); // take the user to the first problem
            return;
        }

        showFormMessage(
            formMessage,
            'success',
            'All details are valid. Account creation will be connected to the database in the backend phase.'
        );
        formMessage.scrollIntoView({ behavior: 'smooth', block: 'center' });

        // BACKEND PHASE: delete event.preventDefault() above (for valid forms)
        // so the browser posts the form to register.php, which saves the user.
    });

    form.addEventListener('input', () => {
        if (!formMessage.hidden && formMessage.classList.contains('form-message--success')) {
            hideFormMessage(formMessage);
        }
    });

    updatePhoneFormat();
});
