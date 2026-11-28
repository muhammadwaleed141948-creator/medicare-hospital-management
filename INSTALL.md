# MediCare API - Installation & Database Setup

## 1. Requirements
- PHP 8.2+ (8.3 recommended) with extensions: mbstring, openssl, pdo_sqlite (or pdo_mysql), tokenizer, xml, ctype, fileinfo
- Composer 2.x
- Optional: MySQL/MariaDB (XAMPP, Laragon, ...). SQLite works with no setup.

Check: `php -v` and `composer -V`

## 2. Install
Unzip, open a terminal inside the `medicare-api` folder, then:
```bash
composer install
cp .env.example .env          # Windows CMD: copy .env.example .env
php artisan key:generate
```
`composer install` creates the `vendor/` folder (downloads Laravel + Sanctum). It needs internet.

## 3. Database

### Option A - SQLite (default, easiest)
`.env` already has `DB_CONNECTION=sqlite`. The empty file `database/database.sqlite` is included
(if missing: `touch database/database.sqlite`, Windows: `type nul > database\database.sqlite`).

### Option B - MySQL / MariaDB
1. Create an empty database:
   ```sql
   CREATE DATABASE medicare CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
   (phpMyAdmin: New -> name `medicare` -> collation `utf8mb4_unicode_ci`.)
2. In `.env` comment out `DB_CONNECTION=sqlite` and enable:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=medicare
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. If you edit `.env` later: `php artisan config:clear`

### Create tables + demo data
```bash
php artisan migrate:fresh --seed
```
Creates: users, patients, doctors, appointments, invoices, prescriptions, alerts (notifications),
activities, beds, chat_messages and Sanctum's personal_access_tokens, then fills demo data.
Demo users (password `password`): `ahmed@medicare.com` (doctor), `reception@medicare.com` (staff).

## 4. Run
```bash
php artisan serve --host=0.0.0.0 --port=8000
```
Test: open http://127.0.0.1:8000/api/ping -> `{"status":"ok",...}`, then:
```bash
curl -X POST http://127.0.0.1:8000/api/login -H "Accept: application/json" -H "Content-Type: application/json" -d '{"email":"ahmed@medicare.com","password":"password"}'
```
Optional automated tests: `php artisan test`

## 5. Connect the Flutter app
1. `lib/core/config.dart` -> set `static const bool useMock = false;`
2. Base URL (already automatic): Chrome/web `http://localhost:8000/api`, Android emulator `http://10.0.2.2:8000/api`.
   Real phone (same Wi-Fi): replace with `http://<PC-LAN-IP>:8000/api` (`ipconfig` / `ifconfig`) and allow port 8000 in the firewall.
3. Android uses plain HTTP, so in `android/app/src/main/AndroidManifest.xml` make sure you have
   `<uses-permission android:name="android.permission.INTERNET"/>` and `android:usesCleartextTraffic="true"` on `<application>`.
4. Fully restart the app (hot reload does not change `const`).

## 6. Endpoints (match LARAVEL_API.md)
Public: `GET /api/ping`, `POST /api/login`, `POST /api/register`
Bearer token: `POST /api/logout`, `GET /api/user`, `PUT /api/profile`, `GET /api/dashboard`,
`GET /api/appointments/{id}`, `GET /api/notifications`, `POST /api/notifications/read-all`,
`GET|POST /api/chat/messages`, `GET /api/patients|doctors|invoices|prescriptions`
Errors are JSON `{"message": "..."}` (validation errors also include `errors`).

## 7. Troubleshooting
- `vendor/autoload.php not found` -> run `composer install`.
- `No application encryption key` -> `php artisan key:generate`.
- `could not find driver` -> enable `pdo_sqlite` / `pdo_mysql` in php.ini.
- App says "Cannot reach server" -> server not running, wrong IP, firewall, or `useMock` still true / cleartext not allowed.
- 401 after restart -> token invalid after `migrate:fresh`; log in again.
- Times shown in Asia/Karachi; change `APP_TIMEZONE` in `.env`.
