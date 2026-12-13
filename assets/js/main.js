/**
 * Book Easy – main.js (runs on every page)
 *  1. Mobile menu: open/close with the hamburger button
 *  2. Navbar shadow when the page is scrolled
 */
document.addEventListener('DOMContentLoaded', () => {
    setUpMobileMenu();
    setUpHeaderShadow();
});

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
