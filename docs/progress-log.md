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
| Homepage (Task 1) | ✅ Done | Navbar, hero + search, popular destinations, featured packages, how it works, why choose us, testimonials, call to action, footer |
| Registration page (Phase 2, Task 1) | ✅ Done (frontend) | `frontend/pages/register.php`, `assets/css/auth.css`, `assets/js/register.js` |
| Login page (Phase 2, Task 2) | ✅ Done (frontend) | `frontend/pages/login.php`, `assets/js/login.js` |
| Forgot password page (Phase 2, Task 3) | ✅ Done (frontend) | `frontend/pages/forgot-password.php`, `assets/js/forgot-password.js` |
| Tour packages listing (Phase 4) | 🟡 Built – awaiting my review | `frontend/pages/packages.php`, `backend/includes/packages.php`, `backend/data/sample-packages.php`, `assets/css/packages.css`, `assets/js/packages.js` |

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

### Registration page (Phase 2, Task 1)
**Built:** two-column page from the Figma design (photo panel + form; photo panel hidden on mobile). The navbar and footer can now be switched off per page (`$showSiteNav`, `$showSiteFooter`).

**Validation (JavaScript, `register.js` + shared `validation.js`):**
- Full name: required, at least 2 characters, letters/spaces/hyphens/apostrophes only (Nepali names in Devanagari also accepted)
- Email: required, valid format, max 150 characters (matches `users.email`)
- Phone: optional; if entered it must match the selected country's format (Nepal, India, UK, USA/Canada). The formats are defined once in `config/config.php` (`PHONE_FORMATS`) so PHP can reuse the same rules for server-side checks
- Password: required, 8+ characters with uppercase, lowercase, number and special character; a live checklist turns green as each rule is met
- Confirm password must match (re-checked if the password is changed afterwards)
- Terms checkbox must be ticked
- Errors under each field, red highlight, green border when valid, errors clear as they are fixed, focus moves to the first error, form-level error/success message
- Show/hide password buttons, usable with the keyboard, with `aria-pressed` for screen readers

**Testing:** empty submit, invalid name ("R2D2", "A"), bad email, wrong phone for Nepal and UK, letters in phone, weak password, mismatched confirm, unticked terms, and a fully valid form. Checked at 1440px and 375px.

**Problem found and fixed:** a Nepali name ("सीता शर्मा") was rejected because Devanagari vowel signs are Unicode *marks* (`\p{M}`), not letters (`\p{L}`). The name pattern now allows both.

**Honest limitation:** the account is **not saved yet**. A valid form shows "All details are valid. Account creation will be connected to the database in the backend phase." Backend work: PHP re-validation, duplicate-email check, `password_hash()`, INSERT into `users`, CSRF token.

### Login page (Phase 2, Task 2)
**Built:** `frontend/pages/login.php` from the Figma design: sunrise photo panel with a rating badge, email, password with show/hide, "Remember me", "Forgot password?" link, link to Register.

**Reuse instead of copying:** the left photo panel is now one shared template, `frontend/includes/auth-visual.php`, used by both login and register (and forgot-password next). Each page only sets its title, text and photo. The `.icon-box` style moved from `home.css` to `style.css` because the auth pages use it too.

**Validation (`login.js`):** email required and valid format; password required. Password *strength* is deliberately not checked on login. Strength rules belong on registration; whether the password is correct can only be checked by PHP against the database.

**Testing:** empty submit (both errors shown, focus moves to email), invalid email, errors clear once fixed, valid form shows the success message, show/hide password with the keyboard (Tab + Enter), Remember me ticks, links point to register and forgot-password. Register page and homepage rechecked after the shared-template change. Checked at 1440px and 375px.

**Planned for the backend phase:** `password_verify()`, one general error "Incorrect email or password" (so attackers cannot find out which emails are registered), `session_regenerate_id()` after login, and a secure remember-me token. The "Forgot password?" link now opens the forgot password page.

### Forgot password page (Phase 2, Task 3)
**Built:** `frontend/pages/forgot-password.php`. There was no Figma screen for this page, so it follows the login design: shared photo panel (Phewa Lake photo), key icon, heading, one email field, "Send Reset Link" button and "Back to log in" link.

**Validation (`forgot-password.js`):** email required and valid format; errors shown under the field and cleared when fixed; focus returns to the field on error.

**Testing:** empty submit, "a b@c.com", "russ@example", valid email (success message), message hides when the email is edited, link from the login page works, "Back to log in" works. Checked at 1440px and 375px, no console errors.

**Honest limitation:** no email is sent yet. A valid form shows "Email looks valid. Sending reset links will be connected in the backend phase."

**Planned for the backend phase (security):**
- A `password_resets` table storing a *hashed* random token with a 30-minute expiry
- An email with a one-time reset link, and a new `reset-password.php` page to choose the new password
- The same reply for every email ("If an account exists for this email, we've sent a reset link") so the page cannot be used to discover who has an account
### Tour packages listing (Phase 4)
**Built:** `frontend/pages/packages.php` from the Figma listing design: breadcrumb, title with the number of packages found, search box, filters sidebar (destination with counts, price range, duration), active filter "chips" that can each be removed, sort menu, package cards (destination, photo, price, duration, rating, group size) with "View Details" links to `package-details.php?id=…`, and page numbers (6 per page).

**How it is organised (frontend / backend):**
- `backend/data/sample-packages.php`: 13 sample packages with the same keys as the `tour_packages` table (one is `inactive`, to test that hidden packages never appear)
- `backend/includes/packages.php`: all the logic (read and check the filters, filter, sort, split into pages). In Phase 8 only `getActivePackages()` changes to a PDO query.
- The homepage now uses the same functions, so its featured packages, destination counts and "tour packages" figure always match the listing page.

**Server-side checks (PHP), because anyone can type anything into a URL:**
- Destinations are kept only if they really exist; sort and duration must be one of the known options
- Prices and travellers must be whole numbers in range; minimum price cannot be more than maximum
- Travel date must be a real date (2027-02-30 is rejected) and not in the past
- Search text is limited to 100 characters and always escaped when shown (tested with a `<script>` tag)
- Invalid values are ignored and the page says which filters were ignored, instead of crashing or showing wrong results

**JavaScript (`packages.js`) only adds conveniences, the page works without it:** price check before submitting, sort applies immediately, empty fields are left out of the URL, and a "Filters" button opens the filters on phones.

**Also improved:** `asset()` now adds `?v=<file time>` to CSS/JS links, so browsers always load the latest version after a change (an old cached stylesheet hid a fix during testing).

**Testing:** 23 URL tests (each filter, combinations, page 2, page 99, fake destination, min > max, letters in price, 99 travellers, past and impossible dates, script tag, fake sort value, array tricks, inactive package); browser tests of the price check, sort, chip removal, pagination, and the homepage search hand-off (`destination`, `travel_date`, `travellers`); checked at 1440px and 375px with no sideways scrolling and no console errors. Homepage, register, login and forgot password rechecked.

**Honest limitations:** package data is sample data until Phase 8 (MySQL). "View Details" links point to the package details page, which is built in Phase 5. The bookmark icon in the Figma design was left out until saving is connected to the database, so it does not pretend to work.

### Project restructure: frontend / backend
The project is now split into `frontend/` (pages, templates, CSS, JS, images) and `backend/` (config, form handlers, APIs, database SQL). Files were moved with `git mv` so their history is kept. The root `index.php` redirects to `frontend/index.php`, and `BASE_URL` is now `/bookeasy/frontend/`.

**Security improvement:** `backend/.htaccess` and `frontend/includes/.htaccess` block direct browser access (tested: `backend/database/bookeasy.sql` and `backend/config/config.php` return **403 Forbidden**). Before this, the SQL file could be downloaded by anyone who guessed its URL.

**Tested after the move:** homepage and register page load with all CSS and images, all links use the new paths, validation still works.

*(Paths in the Week 1 and earlier entries refer to the old layout, e.g. `database/` is now `backend/database/`.)*
