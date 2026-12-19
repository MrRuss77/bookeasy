/**
 * Book Easy – main.js (runs on every page)
 *  1. Mobile menu: open/close with the hamburger button
 *  2. Navbar shadow when the page is scrolled
 *  3. Show/hide password buttons (register, login, profile…)
 */

// Tell the CSS that JavaScript is running (used e.g. to collapse the
// filters on small screens only when the "Filters" button can open them)
document.documentElement.classList.add('js');

document.addEventListener('DOMContentLoaded', () => {
    setUpMobileMenu();
    setUpHeaderShadow();
    setUpPasswordToggles();
});

/**
 * Any button with data-toggle-password="input-id" switches that input
 * between type="password" (dots) and type="text" (readable).
 * The PHP helper passwordToggleButton() creates these buttons.
 */
function setUpPasswordToggles() {
    document.querySelectorAll('[data-toggle-password]').forEach((button) => {
        const input = document.getElementById(button.dataset.togglePassword);
        if (!input) return;

        button.addEventListener('click', () => {
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            button.setAttribute('aria-pressed', String(isHidden));
            button.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
        });
    });
}

function setUpMobileMenu() {
    const toggleButton = document.querySelector('.nav-toggle');
    const menu = document.getElementById('nav-menu');
    if (!toggleButton || !menu) return;

    // One function to open or close the menu, so every place stays in sync
    function setMenuOpen(isOpen) {
        menu.classList.toggle('is-open', isOpen);
        // aria-expanded tells screen readers whether the menu is open
        toggleButton.setAttribute('aria-expanded', String(isOpen));
        toggleButton.setAttribute('aria-label', isOpen ? 'Close menu' : 'Open menu');
    }

    toggleButton.addEventListener('click', () => {
        const isOpen = toggleButton.getAttribute('aria-expanded') === 'true';
        setMenuOpen(!isOpen);
    });

    // Close the menu after choosing a link (important for links like #destinations)
    menu.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => setMenuOpen(false));
    });

    // Keyboard users can press Escape to close it
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && menu.classList.contains('is-open')) {
            setMenuOpen(false);
            toggleButton.focus();
        }
    });

    // If the window is made wide again, reset the menu
    window.matchMedia('(min-width: 901px)').addEventListener('change', (event) => {
        if (event.matches) setMenuOpen(false);
    });
}

function setUpHeaderShadow() {
    const header = document.querySelector('.site-header');
    if (!header) return;

    const updateShadow = () => header.classList.toggle('is-scrolled', window.scrollY > 8);
    updateShadow();
    window.addEventListener('scroll', updateShadow, { passive: true });
}
