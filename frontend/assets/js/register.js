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

    // checkPhone() and updatePhoneHint() are shared helpers in validation.js
    function updatePhoneFormat() {
        updatePhoneHint(countryCode, phone, phoneHint);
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
        { input: fullName, check: checkFullName },
        { input: email, check: checkEmail },
        { input: phone, check: (value) => checkPhone(value, countryCode) },
        { input: password, check: checkNewPassword },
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
        if (!validateAll()) {
            event.preventDefault(); // stay here and show what to fix
            showFormMessage(formMessage, 'error', 'Please fix the highlighted fields.');
            form.querySelector('.is-invalid').focus(); // take the user to the first problem
            return;
        }
        // Valid: the browser posts the form to register.php, where PHP checks
        // everything again and creates the account. No double submits.
        form.querySelector('[type="submit"]').disabled = true;
    });

    // Once every highlighted field is fixed, remove the "Please fix…" message
    form.addEventListener('input', () => {
        if (!form.querySelector('.is-invalid')) hideFormMessage(formMessage);
    });

    updatePhoneFormat();
});
