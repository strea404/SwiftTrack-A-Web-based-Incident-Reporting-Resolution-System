# Incident Report System (PHP + MySQL via XAMPP)

A beginner-friendly incident reporting web app. Users can sign up, log in, and submit incident reports. An admin reviews and approves/rejects reports.

## Features
- User registration and login (first registered user becomes admin)
- Submit incident reports
- Admin review: approve/reject
- Tailwind CSS via CDN
- MySQL (XAMPP) storage

## Quick Start (XAMPP)
1. Start Apache and MySQL in XAMPP.
2. Import `schema.sql` into MySQL (phpMyAdmin → Import).
3. If needed, update DB credentials in `db.php` to match your MySQL.
4. Option A (recommended for XAMPP): copy this folder to `C:\xampp\htdocs\incident-report-system` and open http://localhost/incident-report-system/
   - Or set an Alias/VirtualHost if preferred.
   - Alternatively, you can use PHP built-in server for quick testing: `php -S 127.0.0.1:8000` from this folder and visit http://127.0.0.1:8000

## Pages
- `index.php` – Login
- `register.php` – User registration (first user becomes admin)
- `report.php` – Create and view your reports (requires login)
- `admin.php` – Review/approve/reject reports (admin only)
- `logout.php` – Log out

## Database
- Database: `incident_db`
- Tables: `users`, `incidents`

## Notes
- This is a simple educational project; harden security for production (CSRF, stronger validation, rate limiting, etc.).
