# Book Easy – Weekly Progress Log

## Week 1 (Sprint 1)
**Sprint goal:** Set up project foundations (structure, database, UI design)

| Task | Status | Notes |
|---|---|---|
| Project file structure | ✅ Done | Folders created, XAMPP tested, pushed to GitHub (MrRuss77/bookeasy) |
| Database design | ✅ Done | 7 tables, 8 foreign keys, ER diagram in `docs/database-design.md`; 7 constraint tests passing (`database/test_constraints.sql`) |
| Figma UI/UX design | ✅ Done | [Figma file](https://www.figma.com/design/LFqkYeTNWJnOk9sW5zqJeu/Untitled): design system (12 colour styles, 10 text styles, 2 shadow styles), 9 reusable components, 8 desktop screens + 2 error states, clickable prototype. PNG exports in `docs/design/` |

**Screens designed:** Homepage · Login (+ error state) · Register (+ error state) · Tour Package Listing · Package Details · Itinerary Customisation (drag and drop) · User Dashboard · Admin Dashboard

**AI use declaration:** The Figma screens were generated with AI assistance (Claude, via the Figma connector, following `docs/figma-ai-prompts.md`). Destination photos were generated with Figma AI. I reviewed every screen against the database design and requirements, and will make my own design edits before submission.

**Problems faced:**
- XAMPP's MySQL crashed (assertion error) on the first insert after an earlier unclean shutdown. Restarting let InnoDB finish crash recovery and the problem did not return. Lesson: always stop MySQL from the XAMPP Control Panel before shutting down the PC.
- The design needs a `Completed` booking status badge and "locked" activities. Both match the database: `bookings.status` already has `completed`; locked activities will need an `is_movable` column on `activities` (planned for the drag-and-drop sprint).

**Next steps:**
- Show the Figma prototype to the supervisor and collect feedback
- Plan Week 2 (Sprint 2): user registration, login and authentication

---

## Week 2 (Sprint 2) – Frontend, Phase 1: Basic structure
**Sprint goal:** Build the responsive homepage from the Figma design (HTML, CSS, vanilla JavaScript, PHP includes; no frameworks)

| Task | Status | Notes |
|---|---|---|
| Homepage (Task 1) | 🟡 Built – awaiting my review | Navbar, hero + search, popular destinations, featured packages, how it works, why choose us, testimonials, call to action, footer |

**What was built:**
- Shared layout: `includes/header.php` (navbar) and `includes/footer.php`, so every page has the same menu and footer
- `includes/functions.php`: `e()` escapes output against XSS, `url()`/`asset()` build links, `icon()` gives inline SVG icons
- `includes/package-card.php`: a reusable package card, also to be used on the listing page
- CSS split into `style.css` (global: colour variables, buttons, navbar, cards, forms, footer) and `home.css` (homepage only)
- JavaScript: `main.js` (mobile menu, header shadow), `validation.js` (reusable validation helpers for all forms), `home.js` (search form)
- Search form validation: destination required, date required and not in the past, travellers a whole number 1–20. Errors appear under each field, fields are highlighted, errors clear as the user fixes them, and submission is blocked until valid
- Accessibility: skip link, labels on every field, `aria-invalid`/`aria-live` error messages, `aria-expanded` menu button, Escape closes the menu, visible keyboard focus, reduced-motion support
- Destination photos exported from Figma as compressed JPGs (`assets/images/destinations/`)

**Testing:** checked at 1440px (desktop), 768px (tablet) and 375px (mobile): no horizontal scrolling, menu collapses to a hamburger below 900px. Validation tested with empty, past-date, 0, 2.5 and 25 values. A valid search sends `destination`, `travel_date` and `travellers` to `pages/packages.php`.

**Known limitations (planned):**
- Package and destination data is sample data in `index.php`; it will be loaded from MySQL in the backend phase
- `pages/packages.php`, `login.php` and `register.php` are not built yet, so those links show 404 until Phases 2–3
- The search will also be validated in PHP on the server when the listing page is built
