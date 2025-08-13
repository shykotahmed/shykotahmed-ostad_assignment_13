# Laravel Login–Registration–Dashboard (Cookie-based Auth)

This bundle includes only the files you need to add cookie-based auth (no Laravel session guard) on top of a fresh Laravel app.

## Quick Start

1) Create a new Laravel app (Laravel 10/11 works):
```bash
composer create-project laravel/laravel laravel-login-cookie
cd laravel-login-cookie
cp .env.example .env
php artisan key:generate
```

2) Copy the contents of this bundle into your project root, preserving paths (it will create/replace these files):
- `app/Http/Controllers/AuthController.php`
- `app/Http/Controllers/DashboardController.php`
- `routes/web.php` (replaces existing routes)
- `resources/views/*.blade.php`
- `database/migrations/2025_08_13_000000_create_users_table.php`

3) Configure DB in `.env`, then run migrations:
```bash
php artisan migrate
```

4) Serve and test:
```bash
php artisan serve
# Visit: http://127.0.0.1:8000/register
```

## How it works

- Registration inserts a user with `username` and `password` (hashed).
- Login verifies password and sets an HMAC-signed cookie: `username|signature` where signature = HMAC-SHA256(username, APP_KEY).
- Dashboard verifies the cookie and shows the page if valid.
- Logout clears the `auth_user` cookie.
- Logged-in users will be redirected away from `/login` and `/register` by controller logic.

## Notes

- Uses `APP_KEY` from `.env` as the HMAC secret. Make sure you run `php artisan key:generate`.
- Cookie flags: HttpOnly + SameSite=Strict; `secure` turns on automatically when your request is HTTPS.
- For production, serve over HTTPS.
