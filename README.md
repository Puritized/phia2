# Port Harcourt International Academy - School Management Portal

A Pure PHP + MySQL school management portal with three role-based dashboards:
- **Admins**
- **Form Teachers**
- **Parents**

Core features:
- Student attendance tracking
- Student results entry and admin approval workflow
- Parent-facing approved result view
- School fees and other payments via **Paystack**

## Tech Stack
- PHP 8+
- MySQL 8+
- Pure PHP (no framework)
- Clean CSS + minimal JavaScript

## Setup
1. Create a MySQL database (example: `phia_portal`).
2. Import schema and seed data:
   ```bash
   mysql -u root -p phia_portal < init_db.sql
   ```
3. Copy environment template and update values:
   ```bash
   cp .env.example .env
   ```
4. Serve with PHP built-in server:
   ```bash
   php -S 0.0.0.0:8000
   ```
5. Open `http://localhost:8000`.

## Default Accounts
All seeded users use password: `password123`

- Admin: `admin@phia.edu.ng`
- Teacher: `teacher@phia.edu.ng`
- Parent: `parent@phia.edu.ng`

## Paystack Integration
Update the `.env` keys:
- `PAYSTACK_PUBLIC_KEY`
- `PAYSTACK_SECRET_KEY`

Payment flow:
1. Parent initializes payment in dashboard.
2. Redirects to Paystack checkout.
3. Paystack callback verifies transaction server-side.
4. Payment status is updated and visible in parent/admin dashboards.

## Notes
- This demo keeps architecture intentionally simple for readability.
- Move sensitive data out of `.env` and harden session/security settings in production.
