/**
 * Book Easy – forgot-password.js (forgot password page only)
 * Checks the email before the reset request is sent.
 * Needs validation.js to be loaded first.
 */
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('forgot-form');
    if (!form) return;

    const email = document.getElementById('email');
    const formMessage = document.getElementById('forgot-message');

    const { validateAll } = setUpValidation([
        {
            input: email,
            check: (value) => {
                if (isBlank(value)) return 'Please enter your email address.';
                if (!isValidEmail(value)) return 'Enter a valid email, e.g. name@example.com.';
                return '';
            },
        },
    ]);

    form.addEventListener('submit', (event) => {
        // Always stopped for now: sending the reset email is backend work.
        // We do NOT pretend an email was sent.
        event.preventDefault();

        if (!validateAll()) {
            showFormMessage(formMessage, 'error', 'Please fix the highlighted field.');
            email.focus();
            return;
        }

        showFormMessage(
            formMessage,
            'info',
            'Password reset by email is not available yet: it needs an email server, which this local site does not have. Please contact us and we will help you.'
        );

        // LATER (needs an email server): remove event.preventDefault() for valid
        // forms so PHP can email a one-time reset link. PHP will always reply
        // "If an account exists for this email, we've sent a reset link."
    });

    email.addEventListener('input', () => {
        if (formMessage.classList.contains('form-message--success')) hideFormMessage(formMessage);
    });
});
