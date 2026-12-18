# Park and Go

Park and Go is a Laravel parking-management app. Staff can record arriving vehicles, view the parked fleet, check vehicles out, print receipts, and review periodic and income reports. The dashboard and authentication screens use project-owned HTML/CSS/JavaScript; Blade renders the HTML and connects forms and data to Laravel.

## Tech stack

- PHP 8.1+ and Laravel 10 (authentication and server-rendered Blade pages)
- MariaDB or MySQL (users and vehicle records)
- HTML, CSS, JavaScript, Bootstrap, Chart.js, and jQuery/DataTables on the pages that use them
- Composer for PHP dependencies; Node.js/npm and Vite for frontend build tooling

## Download or clone

With Git installed:

```bash
git clone https://github.com/JeffAlden/parkandgo.git
cd parkandgo
```

To use the HTML frontend feature branch before it is merged, clone it with `git clone --branch feat/html-frontend-by-feature https://github.com/JeffAlden/parkandgo.git` instead.

Without Git, open [the repository on GitHub](https://github.com/JeffAlden/parkandgo), choose the desired branch, select **Code → Download ZIP**, extract it, and open the extracted project directory. The feature branch ZIP is also available at [this link](https://github.com/JeffAlden/parkandgo/archive/refs/heads/feat/html-frontend-by-feature.zip).

## Requirements

- PHP 8.1 or later with the extensions required by Laravel and `pdo_mysql` enabled
- Composer
- MariaDB or MySQL (XAMPP's MariaDB is suitable for local use)
- Node.js and npm if you want to run the frontend build

Run these commands in the project directory. If XAMPP's PHP is not on your PATH, use its PHP executable (for example, `C:\xampp\php\php.exe`) instead of `php` in the commands below.

## Install and configure

1. Start MariaDB/MySQL. Create an empty database using your SQL client or [phpMyAdmin](http://localhost/phpmyadmin/). If you already have Park and Go data, back it up and use its existing database instead; do not import a new schema over it.
2. Install PHP dependencies and create a private environment file:

   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   ```

   In PowerShell, use `Copy-Item .env.example .env` instead of `cp .env.example .env`.
3. Edit your local `.env` (never commit it). Set `APP_NAME="Park and Go"`, `APP_URL=http://127.0.0.1:8000`, and your own `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD`. The sample values in `.env.example` are placeholders, not guaranteed database credentials.
4. For a new, empty database, create the tables:

   ```bash
   php artisan migrate
   ```

   For an existing Park and Go database, check its schema and migration history before running migrations. Do not use `migrate:fresh` on a database with data.
5. If you need the Vite build tooling, install its locked dependencies and build:

   ```bash
   npm ci
   npm run build
   ```

   The active app pages load their project CSS/JavaScript from `public/assets`, so `npm run dev` is not required to view them.

## Run

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

Open [http://127.0.0.1:8000/login](http://127.0.0.1:8000/login) in your browser. Keep the terminal running while using the app; stop the server with Ctrl+C. If port 8000 is occupied, choose another port and update `APP_URL` accordingly. The web server must serve the Laravel `public/` directory, not the repository root.

## Use the app

- Sign in with an account from your database, or use `/register` to create one. Dashboard: `/dashboard`.
- Vehicle management and reports require an authenticated user whose **username is exactly `admin`**; this is enforced by the `admin-actions` gate. Use a strong, unique password for this account. The included database seeder creates a demonstration admin with a known password, so **do not run `php artisan db:seed` on a real or publicly accessible database**.
- **Parked Fleet Overview** (`/vehicles`): register, inspect, or remove parked vehicles; check one out to record its departure and fee.
- **Checked Out Vehicles** (`/checked-out-vehicles`): view completed departures and open/print a receipt.
- **Report Generator** (`/report/generator`): select a date range for a periodic report.
- **Income Generator** (`/income-report`): review parking income by date range and download CSV.
- Password-reset email requires a working mail configuration in your private `.env`; the example mail settings alone may not deliver mail.

## Verify and troubleshoot

```bash
php artisan test
npm run build
php artisan route:list
```

If the app cannot connect to MariaDB, check that the database service is running, the database exists, `pdo_mysql` is enabled, and your private `.env` matches its connection settings. After changing `.env`, run `php artisan config:clear`. An HTTP 403 on vehicle or report pages usually means the signed-in username is not `admin`.

Never commit `.env`, passwords, database exports, logs, generated caches, or dependency directories. `.gitignore` excludes local files, but it does not remove anything already tracked by Git.
