# Nexora OS

Nexora OS is a Laravel 13 and Filament 5 business workspace starter. The first release includes account management, a live business overview, and management for customers, projects, and invoices.

## Requirements

- PHP 8.3 or later with the extensions required by Laravel
- Composer
- MySQL/MariaDB (XAMPP is suitable for local development)

## Run locally

From the project directory:

```powershell
composer install
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Create the `nexora` database in XAMPP/phpMyAdmin, then set the real database username and password in `.env`. The example configuration uses MySQL on `127.0.0.1:3306`.

Open `http://127.0.0.1:8000/admin/register` to create the first account. The admin panel is at `/admin`. Password reset is configured for Gmail SMTP at `smtp.gmail.com:587`, but email delivery is not active until you enter a Gmail account in `MAIL_USERNAME` and its Google app password in `MAIL_PASSWORD` in `.env`. The sender address follows `MAIL_USERNAME`. Do not share or commit those credentials; no test email is sent during setup.

No fictional business records are seeded. The dashboard starts with real totals from your database and empty tables until you add customers, projects, and invoices. Avoid `php artisan migrate:fresh` on a database containing records, as it deletes all tables and data.

## Included in this foundation

- Filament authentication: registration, login, logout, password reset, and profile editing
- Dashboard metrics for customers, active projects, collected revenue, and outstanding invoice amounts
- Six-month revenue chart, upcoming project deadlines, recent activity, and quick links
- Searchable customer, project, and invoice management pages

Dashboard figures are calculated from application data. Currency display is currently set to Rs.; multi-company workspaces, roles and permissions, payment processing, and the broader modules in the product roadmap are not included yet.
