/**
 * Book Easy – profile.js (profile page only)
 * Checks the details form and the password form before they are sent.
 * PHP checks everything again. Needs validation.js to be loaded first.
 */
document.addEventListener('DOMContentLoaded', () => {
    /**
     * Connect one form: check on submit, show the message box, and hide the
     * box again once every highlighted field has been fixed.
     */
    function connectForm(form, messageBox, rules) {
        const { validateAll, validateField } = setUpValidation(rules);

        form.addEventListener('submit', (event) => {
            if (!validateAll()) {
                event.preventDefault(); // stay on the page and show what to fix
                showFormMessage(messageBox, 'error', 'Please fix the highlighted fields.');
                form.querySelector('.is-invalid').focus();
                return;
            }
            // Valid: the browser posts the form; no double submits
            form.querySelector('[type="submit"]').disabled = true;
        });

        form.addEventListener('input', () => {
            if (!form.querySelector('.is-invalid')) hideFormMessage(messageBox);
        });

        return validateField;
    }

    /* ---------- Personal details ---------- */
    const detailsForm = document.getElementById('profile-form');
    if (detailsForm) {
        const countryCode = document.getElementById('country-code');
        const phone = document.getElementById('phone');
        const phoneHint = document.getElementById('phone-hint');

        // Same checks as the register form (shared helpers in validation.js)
        const validateField = connectForm(detailsForm, document.getElementById('profile-message'), [
            { input: document.getElementById('full-name'), check: checkFullName },
            { input: document.getElementById('email'), check: checkEmail },
            { input: phone, check: (value) => checkPhone(value, countryCode) },
        ]);

        countryCode.addEventListener('change', () => {
            updatePhoneHint(countryCode, phone, phoneHint);
            if (!isBlank(phone.value)) validateField(phone); // re-check for the new country
        });
    }

    /* ---------- Change password ---------- */
    const passwordForm = document.getElementById('password-form');
    if (passwordForm) {
        const newPassword = document.getElementById('new-password');
        const confirmPassword = document.getElementById('confirm-new-password');

        const validateField = connectForm(passwordForm, document.getElementById('password-message'), [
            {
                input: document.getElementById('current-password'),
                check: (value) => (value === '' ? 'Please enter your current password.' : ''),
            },
            { input: newPassword, check: checkNewPassword },
            {
                input: confirmPassword,
                check: (value) => {
                    if (value === '') return 'Please confirm your password.';
                    if (value !== newPassword.value) return 'Passwords do not match.';
                    return '';
                },
            },
        ]);

        newPassword.addEventListener('input', () => {
            if (confirmPassword.value !== '') validateField(confirmPassword);
        });
    }
});
