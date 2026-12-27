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
| Tour packages listing (Phase 4) | ✅ Done | `frontend/pages/packages.php`, `backend/includes/packages.php`, `backend/data/sample-packages.php`, `assets/css/packages.css`, `assets/js/packages.js` |
| Package details (Phase 5) | ✅ Done | `frontend/pages/package-details.php`, `backend/data/sample-package-details.php`, `assets/css/package-details.css`, `assets/js/package-details.js` |
| Itinerary customisation (Phase 6) | ✅ Done | `frontend/pages/customise-itinerary.php`, `backend/includes/itinerary.php`, `backend/includes/session.php`, `backend/handlers/itinerary.php`, `assets/css/customise-itinerary.css`, `assets/js/customise-itinerary.js` |
| User dashboard (Phase 7) | ✅ Done | `frontend/pages/dashboard.php`, `bookings.php`, `booking.php`, `profile.php`, `includes/account-layout-*.php`, `bookings-table.php`, `payments-table.php`, `backend/includes/account.php`, `backend/handlers/profile.php`, `assets/css/account.css`, `assets/js/profile.js` |
| PHP/MySQL integration, login, booking and payment (Phase 8) | ✅ Done | `backend/includes/db.php`, `auth.php`, `validation.php`, `bookings.php`; `backend/handlers/auth.php`, `booking.php`; `backend/database/seed.sql`; `frontend/pages/checkout.php`, `payment.php`, `logout.php`; `assets/js/account.js` |
| Admin panel 1: admin login and dashboard | 🟡 Built – awaiting my review | `frontend/admin/dashboard.php`, `frontend/includes/admin-layout-start.php`, `access-denied.php`, `assets/css/admin.css`, `backend/includes/admin.php`, `backend/database/create-admin.php`, `backend/config/admin.example.php` |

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

### Package details (Phase 5)
**Built:** `frontend/pages/package-details.php?id=N` from the Figma design: breadcrumb, photo gallery (click a thumbnail to change the big photo), title with destination, "3 Days / 2 Nights", group size and rating, section links, overview, day-by-day itinerary, what's included / not included, and a booking card with travel date, − / + travellers and a live total price.

**Itinerary:** every day is a `<details>` box (opens and closes without JavaScript, Day 1 starts open) with each activity's start time, name, description and location on a timeline. "Expand all / Collapse all" is added by JavaScript. All 12 packages have a full plan whose number of days matches the package length (checked by a script: 3/3, 12/12, 10/10 …).

**Data:** `backend/data/sample-package-details.php` uses the same fields as the `itinerary_days` and `activities` tables (title, description, start_time, location; day_number and sort_order come from the order). In Phase 8, `getPackageDetails()` will read these with prepared statements.

**Server-side checks (PHP):**
- The id must be a positive whole number of an *active* package; anything else (missing, 999, inactive, `abc`, `-1`, `1.5`, `1 OR 1=1`, arrays) shows a "Package not found" page with a real **404** status
- Book Now sends the form back to the page; PHP checks the date (real, not in the past, at most one year ahead) and travellers (1 to that package's maximum, e.g. 10 for paragliding) and works out the total itself, never trusting a price from the browser
- Everything shown is escaped (tested with a script tag in the date and travellers)

**Connected to Phase 4:** the listing's "View Details" links carry the travel date and travellers from the search, so the booking card arrives pre-filled. The travel-date rule now lives in one function, `checkTravelDate()`, used by both pages.

**Testing:** 20 URL tests (above), each package's day count, gallery buttons, expand/collapse, − / + limits (stops at 1 and at the maximum), live total, empty and invalid submits blocked in the browser, a valid submit checked again by PHP, hand-off from the listing, 404 page. Checked at 1280px and 375px (on mobile the booking card moves under the title), no sideways scrolling. Homepage, listing and login pages rechecked.

**Problem found and fixed:** when the travellers number was invalid (e.g. 30), the box was quietly reset to 2 while still marked as an error, which was confusing. Now it keeps what the user typed and shows "–" as the total until it is fixed.

**Honest limitations:** Book Now does not create a booking yet. A valid form shows "Your choices are valid … nothing has been booked yet"; real bookings and payment come in Phase 8. Not built yet from the design: the "Customise Itinerary" button (Phase 6), the weather and flights boxes (external APIs, later), reviews (no reviews table yet), and the logged-in navbar (Phase 7/8). The gallery shows only the real photos we have for each place, instead of the design's "+8 photos".
### Admin panel 1: admin login and dashboard
**No new tables:** the existing `users.role` column (`customer` / `admin`) decides who is an admin, and the existing login page, database connection and account page styles are reused.

- **Fixed admin account:** created by `backend/database/create-admin.php`, which only runs on the computer itself (not in a browser). The password is chosen in `backend/config/admin.php` (not on GitHub) and stored in MySQL as a hash. There is no "register as admin" page.
- **Login:** admins go to the admin dashboard, customers to their own pages.
- **Access:** every admin page calls `requireAdmin()` first. Visitors are sent to the login page; customers see "403 Access denied". The role is read from MySQL on every request, so removing it works at once.
- **Dashboard:** total users (customers), tour packages, bookings and payments, and the 5 newest bookings, all counted live in MySQL. Payments are labelled "test mode" because no real payment provider is connected.

**Testing:** 20 new HTTP tests passed (access rules, sending `role=admin` in the register and profile forms is ignored, totals compared with MySQL), and the 81 Phase 8 tests still pass. Checked in the browser at 1440px and 375px.

**Next:** tour packages, itineraries, activities, bookings, users and payments, one at a time. The chart and "popular packages" from the Figma design are not built, because they are not in the admin brief.
### PHP/MySQL integration (Phase 8)
**Database:** `bookeasy.sql` updated (itinerary columns from Phase 6, `saved_itineraries`, `login_attempts`, `payments.is_test`); `seed.sql` loads the 13 packages, 58 itinerary days and 121 activities that were sample PHP files (now deleted). The website connects as `bookeasy_app`, a MySQL user that can only SELECT/INSERT/UPDATE/DELETE in `bookeasy` (it cannot DROP tables). The password is in `database.php`, which is not on GitHub.

**Security:**
- PDO with prepared statements for every query (`?` placeholders); sorting uses a fixed list of allowed `ORDER BY` values; search escapes `%` and `_`.
- Passwords: `password_hash()` / `password_verify()`; the same "Incorrect email or password." message for unknown emails and wrong passwords (with a dummy hash so the timing is the same too).
- Login throttling: 5 failed attempts per email (or 20 per IP) lock login for 15 minutes.
- `session_regenerate_id()` on login and password change; 2-hour idle timeout; logout is a POST form with a CSRF token.
- CSRF token on every form that changes data; `?next=` after login only accepts pages of this site (no open redirect).
- Every account page calls `requireLogin()`; bookings are read with `WHERE booking_ref = ? AND user_id = ?`, so another user's booking shows "not found".
- Booking price is always calculated from the database, never from the form; a booking is saved in one transaction with its itinerary; the same tour on the same date cannot be booked twice.
- Security headers (`X-Frame-Options`, `nosniff`, `Referrer-Policy`) and `Cache-Control: no-store` on account pages.

**Flow:** Book Now → login/register (comes back to the trip) → checkout (review) → booking saved as *Pending* → payment page → *Confirmed*. Pending bookings can be cancelled. A booking's itinerary can be customised from the booking page (saved in `booking_activities`). Itineraries a visitor saved before logging in are moved into their account.

**Testing:** 81 automated HTTP tests passed (register, login, lockout, logout, open redirect, CSRF, access to another user's booking, tampered checkout values, duplicate booking, payment success/failure/twice, cancel rules, profile and password change, all public pages); 7 database constraint tests in `test_constraints.sql` updated and passing; checked in the browser at desktop and 375px. Test accounts were deleted afterwards.

**Honest limitations:**
- Payments are **test mode** only: no money is taken, and every payment is stored with `is_test = 1` and a `TEST-` transaction id. A real Khalti/eSewa connection needs merchant accounts.
- Forgot password does not send an email yet (needs an email server); the page says so.
- "Remember me" was removed rather than built unsafely.
- Registering with an email that already exists says so, which shows that the email has an account (common trade-off for usability).

### User dashboard (Phase 7)
**Built** from the Figma design, with a shared sidebar menu (Dashboard, My Bookings, Saved Itineraries, Payment History, Profile):
- **Dashboard** (`pages/dashboard.php`): welcome, profile card, numbers (upcoming trips, bookings, saved itineraries), next-trip banner with a countdown, upcoming trips (View Itinerary / Customise), recent bookings, payment history and saved itineraries.
- **My Bookings** (`pages/bookings.php`): every booking, filter tabs (All, Upcoming, Pending, Completed, Cancelled) with counts, and what each status means. Tabs are plain links, so they work without JavaScript and can be bookmarked.
- **Booking details** (`pages/booking.php?ref=BE-2026-00012`): trip dates, travellers, total, status explained, countdown, its payments. Customise is offered only for upcoming trips. Unknown or badly formatted references show "Booking not found" (404).
- **Profile** (`pages/profile.php`): edit name, email and phone. Checked in JavaScript and again in PHP (CSRF token, same rules as registration, phone format per country). Saved with Post/Redirect/Get.

**Honest about what is real:** login and bookings do not exist until Phase 8, so the account, bookings and payments were sample data, with a "Preview with sample data" notice (replaced by real data in Phase 8). **Real now:** the saved itineraries list (from Phase 6, with how long ago each was saved and how many changes) and profile edits (kept for the browser session). In Phase 8 the functions in `backend/includes/account.php` switch to prepared statements with `WHERE user_id = ?`, so a user only sees their own bookings; the pages do not change.

**Reusable parts:** `statusBadge()` (coloured status labels with a dot, so status never depends on colour alone; will be reused on admin pages), the bookings and payments tables, and the account layout. The register form's name, email and phone checks moved into `validation.js` so the register and profile forms share one copy.

**Testing:** all pages 200 with no PHP errors; filters and counts; booking 404s (unknown ref, `abc`, missing); 9 profile POST tests (no token, empty name, digits in name, script tag in name, bad email, wrong Nepal phone, letters in phone, fake country code, valid save); the saved profile shows on the dashboard and other visitors still see the original; browser tests of the JS checks (blocks submit, focuses the first problem, country change updates the hint); register form rechecked after the shared-check change; layout checked at 1440, 1280, 1024 and 375px; backend files return 403.

**Problems found and fixed:**
- The payment table was cut off beside Saved Itineraries at 1280px. The dashboard now leaves out the Transaction column (like the design) and stacks the two boxes on screens up to 1280px.
- The main area grew wider than the screen because a grid column sized itself to its widest content. Fixed with `minmax(0, 1fr)`.
- On phones the page was 891px wide. Two causes: the scrolling menu bar would not shrink (fixed with `min-width: 0`), and the hidden "Actions" table heading (screen-reader only, absolutely positioned) escaped its scrolling box (fixed with `position: relative` on the table wrapper).
- The "Please fix the highlighted fields" box stayed after the fields were fixed; it now disappears.
### Itinerary customisation (Phase 6)
**Built:** `frontend/pages/customise-itinerary.php?id=N` from the Figma design: one column per day (with dates when a travel date was chosen), activity cards with time, description and location, a lock on fixed activities, "Unsaved changes" badge, Reset to original / Cancel / Save Itinerary, and a summary bar (days, activities, fixed, changes). Opened from the "Customise Itinerary" button on the details page.

**Moving activities:** drag a card to another day, or use the "Day" menu on the card. The menu is the real form field; dragging just changes it. This means the page also works with the keyboard, on phones (where browser drag and drop does not work) and without JavaScript. Each day is always shown in time order.

**Rules for allowed moves** (in `backend/includes/itinerary.php`, repeated in JavaScript for instant feedback):
1. Fixed activities (transport, check-in, trek stages, departures) cannot move
2. An activity can only move to a day spent in the same place (e.g. Phewa Lake boating cannot go to a Chitwan day)
3. It must fit the free time that day (not before you arrive, not after you leave)
4. Two activities on one day cannot start at the same time
5. At most 5 activities per day
6. Every day keeps at least one activity

While dragging, allowed days are highlighted and blocked days fade; a blocked move explains why (e.g. "On Day 1 you are free from 15:00, but “Sarangkot sunrise” starts at 05:00."). Treks, the day trip and two short tours have no allowed moves, so their pages explain that the itinerary is fixed and the details page shows a lock note instead of the button.

**Saving (honest):** Save sends the plan to PHP (`backend/handlers/itinerary.php`), which checks a CSRF token and every rule again, then stores it in the PHP session and redirects (Post/Redirect/Get). The page says it is saved *for this browser session*; Phase 8 will store it in `booking_activities` with the user's booking. Other visitors never see your plan (tested with two sessions).

**Security:** new `backend/includes/session.php` starts sessions safely (HttpOnly and SameSite=Lax cookie, strict mode) and provides CSRF tokens compared with `hash_equals()`. Forms without a valid token are rejected. Tampered forms (unknown activity ids, missing activities, day 7 of a 3-day trip, "two" as a day) are rejected with a clear message.

**Data:** every activity now has an id, a `fixed` flag and every day a `base` place and optional free-time window (added with a small script, documented at the top of the data file). These will become columns in Phase 8 (e.g. `activities.is_movable`).

**Testing:** rule tests in PHP for every rule; every package's original plan passes the rules; 14 POST tests (no token, each rule, tampered values, valid save, reset, second session); browser tests of the menus, drag and drop (allowed/blocked highlighting, max 5 per day, time order, "Moved from Day 3" label), save, reload, reset and save again; checked at 1280px and 375px. Homepage, listing, details and login pages rechecked.

**Problems found and fixed:**
- A tampered day number was correctly refused, but the page then tried to draw that impossible day and showed a PHP warning. It now shows the last valid plan instead.
- The "Unsaved changes" badge showed on page load because a CSS `display` rule overrode the `hidden` attribute. Added a global `[hidden] { display: none !important; }` rule, which protects every page.
### Project restructure: frontend / backend
The project is now split into `frontend/` (pages, templates, CSS, JS, images) and `backend/` (config, form handlers, APIs, database SQL). Files were moved with `git mv` so their history is kept. The root `index.php` redirects to `frontend/index.php`, and `BASE_URL` is now `/bookeasy/frontend/`.

**Security improvement:** `backend/.htaccess` and `frontend/includes/.htaccess` block direct browser access (tested: `backend/database/bookeasy.sql` and `backend/config/config.php` return **403 Forbidden**). Before this, the SQL file could be downloaded by anyone who guessed its URL.

**Tested after the move:** homepage and register page load with all CSS and images, all links use the new paths, validation still works.

*(Paths in the Week 1 and earlier entries refer to the old layout, e.g. `database/` is now `backend/database/`.)*
