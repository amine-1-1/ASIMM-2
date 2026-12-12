# ASIMM application

This Laravel application provides member accounts, the event calendar, and the protected event administration area. The public marketing pages and their vendor assets are in the parent directory.

## Requirements

- PHP 8.3 or newer with `pdo_sqlite`, `mbstring`, `openssl`, and `fileinfo`
- Composer
- Node.js and npm

## First-time setup

Run these commands from this directory:

```powershell
composer install
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
php artisan key:generate
New-Item -ItemType File -Force database/database.sqlite
```

Set `ADMIN_EMAIL` and `ADMIN_PASSWORD` in `.env` to the credentials you want for the administrator, then run:

```powershell
php artisan migrate --seed
npm ci
npm run build
php artisan serve
```

The application is available at `http://127.0.0.1:8000`. The administrator signs in at `/admin/login`; members use `/register` and `/login`. The calendar is available at `/calendrier.html`.

To run the public static pages and their PHP contact forms locally, open a second terminal at the project root (the parent directory) and run:

```powershell
php -S 127.0.0.1:5501
```

Keep both servers running: the public pages use port `5501`, while account and event routes use port `8000`.

For local frontend development, use `npm run dev` in place of `npm run build`.

## Tests

```powershell
php artisan test
```
