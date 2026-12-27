# Book Easy – Tour Package Booking and Travel Management System

Final-year project. A web application for browsing and booking tour packages, managing day-by-day itineraries, and administering packages and bookings.

## Technology
- Frontend: HTML, CSS, JavaScript
- Backend: PHP
- Database: MySQL
- Local server: XAMPP

## Design
- Figma (UI design and clickable prototype): https://www.figma.com/design/LFqkYeTNWJnOk9sW5zqJeu/Untitled
- Screen exports: [`docs/design/`](docs/design/)
- Database design and ER diagram: [`docs/database-design.md`](docs/database-design.md)

![Homepage](docs/design/01-homepage.png)

## Running locally
1. Copy the project into `C:\xampp\htdocs\bookeasy`.
2. Start Apache and MySQL in the XAMPP Control Panel.
3. Create the database: in phpMyAdmin import `backend/database/bookeasy.sql` (tables), then `backend/database/seed.sql` (the 13 tour packages with their itineraries).
4. Create a database user for the website with only the rights it needs (phpMyAdmin → SQL tab, choose your own password):
   ```sql
   CREATE USER 'bookeasy_app'@'localhost' IDENTIFIED BY 'choose-a-strong-password';
   GRANT SELECT, INSERT, UPDATE, DELETE ON bookeasy.* TO 'bookeasy_app'@'localhost';
   ```
5. Copy `backend/config/database.example.php` to `backend/config/database.php` and put that password in it. `database.php` is in `.gitignore`, so the password never goes to GitHub.
6. Open `http://localhost/bookeasy` in a browser (it redirects to `frontend/index.php`) and register an account.
7. Create the admin account: copy `backend/config/admin.example.php` to `backend/config/admin.php`, choose a password in it, and run `C:\xampp\php\php.exe backend\database\create-admin.php`. Then log in on the normal login page; admins are sent to `frontend/admin/dashboard.php`.

**Payments are in test mode:** no payment provider is connected, so paying records a test payment (`is_test = 1`, transaction id `TEST-…`) and no money is taken. The payment page says this clearly.

## Folder structure
The project is split into **frontend** (what the user sees in the browser) and **backend** (server-side logic and data).

```
bookeasy/
├── index.php              → redirects to frontend/index.php
├── frontend/              FRONTEND – pages, templates, CSS, JS, images
│   ├── index.php          homepage
│   ├── pages/             user pages (register, login, packages, booking…)
│   ├── admin/             admin dashboard pages
│   ├── includes/          page templates: header, footer, package card, view helpers
│   └── assets/            css/, js/, images/
├── backend/               BACKEND – blocked from the browser by .htaccess
│   ├── config/            site settings (config.php); database.php is kept out of Git
│   ├── includes/          shared logic: db.php (PDO), auth.php (login), validation.php, packages.php,
│   │                      itinerary.php, account.php, bookings.php, session.php (CSRF, flash messages)
│   ├── handlers/          form processing: auth.php, booking.php, itinerary.php, profile.php
│   ├── api/               Weather and Flight API integration (to be built)
│   └── database/          bookeasy.sql schema, seed.sql package data, constraint tests
├── uploads/               package images uploaded by admins
└── docs/                  progress log, design notes, Figma exports
```

| Folder | Side | Purpose |
|---|---|---|
| `frontend/pages/`, `frontend/admin/` | Frontend | The pages users and admins open |
| `frontend/includes/` | Frontend | Reusable page parts (header, footer, cards) and output helpers like `e()` |
| `frontend/assets/` | Frontend | CSS, JavaScript (validation, menus) and images |
| `backend/config/` | Backend | Settings and database connection (`database.example.php` shows the format) |
| `backend/includes/` | Backend | Shared logic used by several pages: every SQL query, with prepared statements |
| `backend/handlers/` | Backend | PHP that checks form data again (CSRF + validation) and saves it to MySQL |
| `backend/api/` | Backend | Calls to the external Weather and Flight APIs |
| `backend/database/` | Backend | SQL schema, seed data and constraint tests |
| `uploads/` | Shared | Files uploaded through the admin panel |
| `docs/` | – | Documentation |

**How the two sides connect:** a page in `frontend/pages/` shows the form; when it is submitted, the same page `require`s the matching file in `backend/handlers/`, which validates the data and talks to MySQL. The browser can never open `backend/` files directly (they return 403 Forbidden).
