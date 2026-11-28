# MediCare API (Laravel 11/12 + Sanctum)

Complete, ready-to-run backend for the MediCare Flutter app.
Full steps: see **INSTALL.md**.

Quick start:
```bash
composer install
cp .env.example .env        # Windows: copy .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve --host=0.0.0.0 --port=8000
```
Demo login: `ahmed@medicare.com` / `password`
