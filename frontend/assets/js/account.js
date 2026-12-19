/**
 * Book Easy – account.js (booking, checkout and payment pages)
 *
 * 1. Forms with data-confirm="question" ask before they are sent
 *    (e.g. "Cancel booking BE-2026-00003?").
 * 2. Once a form is sent, its buttons are disabled, so a double click cannot
 *    send it twice. (The server also refuses duplicates; this just helps.)
 */
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('form[method="post"]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const question = form.dataset.confirm;
            if (question && !window.confirm(question)) {
                event.preventDefault();
                return;
            }
            // Disable after the browser has read which button was pressed
            setTimeout(() => {
                form.querySelectorAll('button[type="submit"]').forEach((button) => {
                    button.disabled = true;
                });
            }, 0);
        });
    });
});
