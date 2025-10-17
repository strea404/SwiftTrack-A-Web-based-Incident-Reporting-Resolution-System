`
# WARP.md

This file provides guidance to WARP (warp.dev) when working with code in this repository.
``

## Common commands

- Run locally (PHP built-in server)
```bash path=null start=null
php -S 127.0.0.1:8000
```
Then open http://127.0.0.1:8000

- Database: create schema and tables (imports schema.sql into MySQL)
```bash path=null start=null
mysql -u root -p < schema.sql
```
If your local MySQL credentials differ, update them in `db.php`.

- PHP syntax check (single file)
```bash path=null start=null
php -l index.php
```

- PHP syntax check (all PHP files)
```bash path=null start=null
# bash
for f in $(git ls-files "*.php"); do php -l "$f"; done
```
```powershell path=null start=null
# PowerShell
Get-ChildItem -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }
```

- Tests
  - No test suite is present in this repo.

## Architecture overview

- Runtime model
  - Flat, page-oriented PHP app with session-based auth. Each page invokes helpers in `auth.php`/`db.php` and renders HTML directly with Tailwind via CDN.

- Shared modules
  - `db.php`: central MySQL connection via `mysqli` (singleton `db()`), UTF-8 configuration, and `e()` for HTML escaping.
  - `auth.php`: session bootstrap plus helpers: `current_user()`, `require_login()`, `require_admin()`.

- Pages and flow
  - `index.php`: login; redirects to `admin.php` for admins, `report.php` for users.
  - `register.php`: registration; first ever user (by row count) is assigned role `admin`.
  - `report.php`: authenticated users submit incidents and view their own submissions.
  - `admin.php`: admin-only review table; approve/reject transitions update `incidents.status`.
  - `logout.php`: clears session and returns to login.

- Data model (from `schema.sql`)
  - Database `incident_db` with tables `users` and `incidents`.
  - `users`: id, name, email (unique), password_hash, role enum(`user`,`admin`).
  - `incidents`: id, user_id (FK -> users.id, cascade), title, description, status enum(`pending`,`approved`,`rejected`), timestamps.

- Notable behaviors
  - Prepared statements are used for queries; output is escaped via `e()`.
  - Styling is via Tailwind CDN; no asset pipeline/build step.

## Notes from README

- Quick start: start Apache/MySQL (e.g., XAMPP), import `schema.sql`, and adjust DB credentials in `db.php` if needed.
- Alternative dev server: run `php -S 127.0.0.1:8000` from the repo root.
- First registered user becomes admin; admin reviews incidents in `admin.php`.
