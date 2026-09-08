# Create Local Development Setup Documentation

This plan outlines the creation of the `LOCAL_DEVELOPMENT_SETUP.md` documentation, serving as the single source of truth for setting up the Fasoul platform locally.

## Open Questions
- Since the project heavily relies on `nwidart/laravel-modules` and `Filament`, should I include instructions for generating/managing modules using Artisan commands in the cheat sheet?
- The `.env` defaults `BROADCAST_CONNECTION=log`. Should I explicitly document setting it to `reverb` for local WebSocket testing?
- BigBlueButton integration exists. Should I note that a test BBB server URL is required for testing virtual classes locally?

## Proposed Content Structure

The documentation will be based on the following concrete discoveries from the repository:

### 1. Discovered Architecture
- **Backend Framework:** Laravel (PHP 8.2+)
- **Frontend Framework:** Blade + Livewire v3 + Alpine.js + Tailwind CSS + Vite
- **Admin/Teacher/Student Panels:** Filament v3
- **Modular Architecture:** `nwidart/laravel-modules`
- **Database:** MySQL (tested and verified)
- **Real-time/WebSockets:** Laravel Reverb + Echo + Pusher JS
- **Authentication:** Laravel Passport + Socialite (Google/Facebook)
- **External Services:** AWS S3, Telr (Payments), BigBlueButton (Virtual Classes), Google/Facebook Auth

### 2. Required Running Processes
The project natively supports running multiple processes easily via `composer dev`, which uses `concurrently` to run:
1. Laravel PHP Server (`php artisan serve`)
2. Queue Listener (`php artisan queue:listen --tries=1`)
3. Vite Frontend Server (`npm run dev`)
4. Pail Log Viewer (`php artisan pail`)

**Additionally required for full functionality:**
5. Scheduler (`php artisan schedule:work`) - Discovered in `routes/console.php` for `app:process-rewards-expiry`.
6. WebSocket Server (`php artisan reverb:start`) - Discovered via `laravel/reverb` dependency.

### 3. Environment Variables
I will document key environment variables including:
- `DB_CONNECTION=mysql`
- `BROADCAST_CONNECTION=reverb` (to enable real-time)
- `QUEUE_CONNECTION=database`
- API Keys: `TELR_*`, `GOOGLE_*`, `FACEBOOK_*`, `AWS_*`

### 4. Verification Checklist
A customized checklist covering:
- Migrations & Seeders execution (`php artisan migrate --seed`)
- Filament Panels access (`/adminpanel`, `/userprofile`, etc.)
- Vite Asset Compilation
- Queue Job Processing

## Execution Steps
1. Generate `LOCAL_DEVELOPMENT_SETUP.md` with detailed, step-by-step instructions.
2. Validate every shell command (e.g., Composer scripts, Artisan commands) against the existing config files.
3. Review for cross-platform compatibility (e.g., noting that `npx concurrently` works on Windows and Mac/Linux).
4. Provide a command cheat sheet.
