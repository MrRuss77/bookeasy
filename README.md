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
3. Open `http://localhost/bookeasy` in a browser (it redirects to `frontend/index.php`).
4. To create the database, import `backend/database/bookeasy.sql` in phpMyAdmin.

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
│   ├── includes/          shared logic: packages.php, itinerary.php (rules), account.php, session.php (CSRF)
│   ├── data/              sample package data used until MySQL is connected
│   ├── handlers/          form processing: itinerary.php, profile.php; register, login, booking (to be built)
│   ├── api/               Weather and Flight API integration (to be built)
│   └── database/          bookeasy.sql schema and constraint tests
├── uploads/               package images uploaded by admins
└── docs/                  progress log, design notes, Figma exports
```

| Folder | Side | Purpose |
|---|---|---|
| `frontend/pages/`, `frontend/admin/` | Frontend | The pages users and admins open |
| `frontend/includes/` | Frontend | Reusable page parts (header, footer, cards) and output helpers like `e()` |
| `frontend/assets/` | Frontend | CSS, JavaScript (validation, menus) and images |
| `backend/config/` | Backend | Settings and database connection |
| `backend/includes/` | Backend | Shared logic used by several pages (e.g. package search and filters) |
| `backend/data/` | Backend | Temporary sample data; replaced by MySQL queries in Phase 8 |
| `backend/handlers/` | Backend | PHP that checks form data again and saves it to MySQL |
| `backend/api/` | Backend | Calls to the external Weather and Flight APIs |
| `backend/database/` | Backend | SQL schema and tests |
| `uploads/` | Shared | Files uploaded through the admin panel |
| `docs/` | – | Documentation |

**How the two sides connect:** a page in `frontend/pages/` shows the form; when it is submitted, the same page `require`s the matching file in `backend/handlers/`, which validates the data and talks to MySQL. The browser can never open `backend/` files directly (they return 403 Forbidden).
