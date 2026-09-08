# Fasoul — Complete Local Development Setup

Welcome to the Fasoul local development setup guide. This document serves as the single source of truth for setting up and running the entire Fasoul platform ecosystem locally.

## 1. Overview
Fasoul is a modern Laravel application running on PHP 8.2+. It utilizes **Filament v3** for its admin, teacher, and student panels, and relies on **Laravel Modules** (`nwidart/laravel-modules`) for a highly decoupled architecture. The frontend is powered by **Livewire v3**, **Alpine.js**, **Tailwind CSS**, and **Vite**. 

Real-time capabilities are provided via **Laravel Reverb**, and the application integrates with numerous external APIs including Telr, BigBlueButton, and AWS S3.

**Detected Architecture Stack:**
* **Backend:** Laravel 11/12
* **Frontend:** Vite, TailwindCSS, Livewire v3
* **Database:** MySQL
* **Queue:** Database (default)
* **WebSockets/Real-time:** Laravel Reverb
* **Modular Engine:** `nwidart/laravel-modules`

## 2. Prerequisites
Before cloning the repository, ensure your local development machine has the following installed:
- **PHP** `^8.2` (with PDO, OpenSSL, Mbstring, XML, Ctype, JSON, BCMath, Fileinfo, GD, ZIP, Intl extensions)
- **Composer** (v2+)
- **Node.js** (v18+ recommended) & **npm** (or `npx`)
- **MySQL** (v8.0+ recommended or MariaDB)
- **Git**

## 3. Clone the Repository
```bash
git clone <repository-url> fsoal-master
cd fsoal-master
```

## 4. Install Backend Dependencies
Install the required PHP packages via Composer:
```bash
composer install
```

## 5. Install Frontend Dependencies
Install the required Node packages via NPM:
```bash
npm install
```

## 6. Configure Environment
Create your environment configuration file:
```bash
# On macOS/Linux:
cp .env.example .env

# On Windows (CMD/PowerShell):
copy .env.example .env
```

### Key Environment Variables to Configure
Open `.env` and configure the following essential variables:

#### Application
* `APP_NAME="Fasoul"`
* `APP_ENV=local`
* `APP_DEBUG=true`
* `APP_URL=http://localhost:8000` (Update if using Laragon, Herd, or Valet)

#### Database
* `DB_CONNECTION=mysql`
* `DB_HOST=127.0.0.1`
* `DB_PORT=3306`
* `DB_DATABASE=fosol` (Ensure this database exists in your MySQL server)
* `DB_USERNAME=root`
* `DB_PASSWORD=`

#### Session, Queue & Broadcasting
* `SESSION_DRIVER=database`
* `QUEUE_CONNECTION=database` (Required for processing async jobs like video processing or emails)
* `BROADCAST_CONNECTION=reverb` (Required for real-time notifications to work)

#### Third-Party API Integrations (Optional for Boot, Required for Specific Features)
* **Telr (Payments):** `TELR_STORE_ID`, `TELR_AUTH_KEY`, `TELR_CURRENCY`, `TELR_TEST_MODE`
* **Google Auth:** `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, `GOOGLE_REDIRECT_URI`
* **Facebook Auth:** `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET`, `FACEBOOK_REDIRECT_URI`
* **BigBlueButton (Virtual Classes):** `BBB_SERVER_BASE_URL`, `BBB_SECURITY_SALT`
* **AWS S3:** `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_BUCKET`

## 7. Generate Application Key
Generate the Laravel encryption key:
```bash
php artisan key:generate
```

## 8. Configure Database
Create a new MySQL database named `fosol` (or whatever you set `DB_DATABASE` to).

## 9. Run Migrations & Seeders
This project uses complex database schema and pre-seeded dummy data for platforms, categories, stages, teachers, and subscription plans.

> **Warning**
> This will wipe out all existing data in the configured database and re-seed it.

```bash
php artisan migrate --seed
```
*Note: This automatically triggers `FullDummyDataSeeder`, generating essential testing accounts.*

## 10. Configure Storage
Link the public storage directory to enable uploads (profile pictures, lesson materials, etc.):
```bash
php artisan storage:link
```

## 11. Start All Services (The Easy Way)
The project comes with a built-in `composer dev` script that concurrently starts the **Laravel Server**, **Queue Listener**, **Pail Log Viewer**, and **Vite Server** using a single command.

Run this command in your terminal:
```bash
composer dev
```
*(This uses `npx concurrently` and works perfectly across Windows, macOS, and Linux).*

### Starting Services Manually (The Hard Way)
If you prefer running services in separate terminal tabs, or need to run WebSockets/Schedulers, you must run the following:

**Terminal 1: Laravel Server**
```bash
php artisan serve
```

**Terminal 2: Vite Frontend Server**
```bash
npm run dev
```

**Terminal 3: Queue Worker**
```bash
php artisan queue:listen --tries=1
```
*(Required for processing background emails, payment callbacks, and heavy operations).*

**Terminal 4: Laravel Reverb (WebSockets)**
```bash
php artisan reverb:start
```
*(Required if you are testing real-time chat, notifications, or BigBlueButton events).*

**Terminal 5: Scheduler**
```bash
php artisan schedule:work
```
*(Required to test `app:process-rewards-expiry` and other cron jobs).*

## 12. Application URLs & Domain Setup
Once the `php artisan serve` command is running, the application will be accessible at:
- **Main Platform:** `http://localhost:8000`
- **Admin Panel:** `http://localhost:8000/adminpanel`
- **Teacher Panel:** `http://localhost:8000/teacher`
- **Student Panel:** `http://localhost:8000/userprofile`

## 13. Verification Checklist
- [ ] Database connected successfully without errors.
- [ ] `php artisan migrate --seed` executed completely.
- [ ] You can access `http://localhost:8000` without 500 errors.
- [ ] Vite server is compiling assets correctly.
- [ ] Storage symlink exists (`public/storage`).
- [ ] Queue listener is running and picking up jobs.

## 14. Troubleshooting

### "Target class [Module\X\Y] does not exist" or "Component not found"
This project uses `nwidart/laravel-modules`. If classes cannot be found, ensure Composer has autoloaded them correctly:
```bash
composer dump-autoload
php artisan optimize:clear
```

### "No application encryption key has been specified."
You forgot to run `php artisan key:generate`.

### CSS/JS is not loading
Vite is not running. Ensure you are running `npm run dev` in a separate terminal or using `composer dev`.

### Real-time notifications are not appearing
1. Ensure `BROADCAST_CONNECTION=reverb` is in your `.env`.
2. Ensure you are running `php artisan reverb:start`.

## 15. Development Commands Cheat Sheet

| Purpose | Command |
| :--- | :--- |
| Start Everything (Server, Queue, Vite) | `composer dev` |
| Start WebSockets | `php artisan reverb:start` |
| Start Scheduler | `php artisan schedule:work` |
| Wipe Database & Re-seed | `php artisan migrate:fresh --seed` |
| Clear all caches | `php artisan optimize:clear` |
| Run Test Suite | `php artisan test` |
| Generate new Module | `php artisan module:make <ModuleName>` |
