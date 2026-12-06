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
3. Open `http://localhost/bookeasy` in a browser.

## Folder structure
| Folder | Purpose |
|---|---|
| `assets/` | CSS, JavaScript and fixed site images |
| `pages/` | User-facing pages (login, register, packages, booking) |
| `includes/` | Reusable header, footer and helper functions |
| `config/` | Database connection settings (kept out of Git) |
| `admin/` | Admin dashboard |
| `api/` | Weather and flight API integration |
| `database/` | SQL schema |
| `uploads/` | Package images uploaded by admins |
| `docs/` | Progress log and design notes |
