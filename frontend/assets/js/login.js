/**
 * Book Easy – login.js (login page only)
 * Checks the login form before it is sent.
 * Needs validation.js to be loaded first.
 *
 * Why the password is NOT checked for strength here:
 * the user is typing an existing password. Strength rules belong on the
 * register page; here we only make sure it is not empty. Whether it is
 * CORRECT can only be checked by PHP against the database.
 */
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('login-form');
    if (!form) return;

    const email = document.getElementById('email');
    const password = document.getElementById('password');
    const formMessage = document.getElementById('login-message');

    const { validateAll } = setUpValidation([
        {
            input: email,
            check: (value) => {
                if (isBlank(value)) return 'Please enter your email address.';
                if (!isValidEmail(value)) return 'Enter a valid email, e.g. name@example.com.';
                return '';
            },
        },
        {
            input: password,
            check: (value) => (value === '' ? 'Please enter your password.' : ''),
        },
    ]);

    form.addEventListener('submit', (event) => {
        if (!validateAll()) {
            event.preventDefault(); // stay here and show what to fix
            showFormMessage(formMessage, 'error', 'Please fix the highlighted fields.');
            form.querySelector('.is-invalid').focus();
            return;
        }
        // Valid: the browser posts the form to login.php, where PHP checks the
        // password against the database. Disable the button so a double click
        // does not send it twice.
        form.querySelector('[type="submit"]').disabled = true;
    });
});
