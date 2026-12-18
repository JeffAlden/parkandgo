# Park and Go

Park and Go is a Laravel parking-management app. Staff can record arriving vehicles, view the parked fleet, check vehicles out, print receipts, and review periodic and income reports. The dashboard and authentication screens use project-owned HTML/CSS/JavaScript; Blade renders the HTML and connects forms and data to Laravel.

## Tech stack

- PHP 8.1+ and Laravel 10 with Laravel Socialite (authentication and server-rendered Blade pages)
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

   For an existing Park and Go database, back up your data and run `php artisan migrate` to add the nullable `github_id` and `google_id` columns; check the schema and migration history first. Do not use `migrate:fresh` on a database with data.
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

## Google and GitHub sign-in setup (optional)

Email/password registration works without OAuth. The Google and GitHub buttons and icons are always visible on `/login` and `/register`; before you configure a provider, clicking its button returns to login with a setup message.

- **Google:** In Google Cloud Console, create or select a project, configure its OAuth consent screen, and create an OAuth client of type **Web application**. Add `http://127.0.0.1:8000/auth/google/callback` as an authorized redirect URI. Set `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, and `GOOGLE_REDIRECT_URI` in your **private** `.env`. If your OAuth consent screen is in testing mode, add test users or publish the app according to Google's requirements.
- **GitHub:** In GitHub **Settings → Developer settings → OAuth Apps**, create a **New OAuth App**. Set its homepage URL to `http://127.0.0.1:8000` and its authorization callback URL to `http://127.0.0.1:8000/auth/github/callback`. Set `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET`, and `GITHUB_REDIRECT_URI` in your **private** `.env`.

For both providers, use your actual host and HTTPS in production. Match `APP_URL`, the registered callback URI, and the URI in `.env` exactly (including the host and port); OAuth uses the browser session to verify state. Never put client secrets in frontend code or committed files. After updating `.env`, run `php artisan config:clear` and, after backing up an existing database, `php artisan migrate`.

New social accounts require a verified email and are regular users, not admins. An existing email/password account is **not** automatically linked to Google or GitHub, even if the emails match. Sign in using its existing method instead. The local test suite simulates provider callbacks; live OAuth still requires your provider credentials and a complete browser round trip.

## Use the app

- Sign in with an account from your database, use **Create an account** on `/login` to register with email/password, or use **Continue with Google** or **Continue with GitHub** after setup. Dashboard: `/dashboard`.
- All signed-in users can open the vehicle and report tabs, manage vehicles (including checkouts and deletions), and view/export income reports. These pages and actions are not available to guests. Only register accounts for people trusted with driver details and financial data; public self-registration currently allows anyone to create such an account. The reserved `admin` username remains unavailable through public registration. **Do not run `php artisan db:seed` on a real or publicly accessible database**: the included seeder creates a demonstration admin with a known password.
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

If the app cannot connect to MariaDB, check that the database service is running, the database exists, `pdo_mysql` is enabled, and your private `.env` matches its connection settings. After changing `.env`, run `php artisan config:clear`. A guest request to vehicle or report pages should redirect to `/login`; a signed-in user should see all sidebar tabs. If a signed-in user still gets HTTP 403, check the deployed commit and clear cached views/routes.

Never commit `.env`, passwords, database exports, logs, generated caches, or dependency directories. `.gitignore` excludes local files, but it does not remove anything already tracked by Git.
