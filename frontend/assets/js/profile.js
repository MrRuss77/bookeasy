/**
 * Book Easy – profile.js (profile page only)
 * Checks the profile form before it is sent. PHP checks it all again.
 * Needs validation.js to be loaded first.
 */
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('profile-form');
    if (!form) return;

    const fullName = document.getElementById('full-name');
    const email = document.getElementById('email');
    const countryCode = document.getElementById('country-code');
    const phone = document.getElementById('phone');
    const phoneHint = document.getElementById('phone-hint');
    const formMessage = document.getElementById('profile-message');

    // Same checks as the register form (shared helpers in validation.js)
    const { validateAll, validateField } = setUpValidation([
        { input: fullName, check: checkFullName },
        { input: email, check: checkEmail },
        { input: phone, check: (value) => checkPhone(value, countryCode) },
    ]);

    countryCode.addEventListener('change', () => {
        updatePhoneHint(countryCode, phone, phoneHint);
        if (!isBlank(phone.value)) validateField(phone); // re-check for the new country
    });

    form.addEventListener('submit', (event) => {
        if (!validateAll()) {
            event.preventDefault(); // stay on the page and show what to fix
            showFormMessage(formMessage, 'error', 'Please fix the highlighted fields.');
            form.querySelector('.is-invalid').focus();
        }
        // Valid: the browser posts the form to profile.php, which checks it again in PHP
    });

    // Once every highlighted field is fixed, remove the "Please fix…" message
    form.addEventListener('input', () => {
        if (!form.querySelector('.is-invalid')) hideFormMessage(formMessage);
    });
});
