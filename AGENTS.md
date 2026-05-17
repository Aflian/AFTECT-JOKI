# AGENTS.md — aftectjoki

## Stack

- **PHP 8.3+** / **Laravel 13.x** / **Pest 4.x** (not plain PHPUnit)
- **Vite** + **Tailwind CSS 4** + `@tailwindcss/vite` plugin
- **Filament 5.x** admin panel (`composer require filament/filament`)
- **SQLite** in-memory for tests; **MySQL** in dev (`DB_CONNECTION=mysql` default)
- Queue, cache, session all backed by **database** driver (migrations exist)

## Commands

| Command | What |
|---|---|
| `composer test` | Runs `config:clear` then `php artisan test` (Pest). Single test: `php artisan test tests/Feature/XTest.php` |
| `composer setup` | Full bootstrap — `composer install`, `.env`, `key:generate`, `migrate`, `npm install --ignore-scripts`, `npm run build` |
| `composer dev` | Concurrently runs `artisan serve`, `queue:listen`, `pail`, `vite` (dev hot-reload) |
| `npm run build` | Vite production build |
| `npm run dev` | Vite dev server only |
| `./vendor/bin/pint` | Laravel Pint (PSR-12 linter) |
| `php artisan filament:upgrade` | Run after composer install/update (auto-run in post-autoload-dump) |

## Testing quirks

- Tests use **Pest syntax** (`test()`, `it()`, `expect()`), not PHPUnit class methods.
- `phpunit.xml` sets `DB_CONNECTION=sqlite` + `:memory:` — **no external DB needed** for tests.
- `RefreshDatabase` trait is **commented out** in `tests/Pest.php:18` — tests use the real DB unless you uncomment it.
- Test case base: `Tests\TestCase` (Laravel test case), bound in `Pest.php`.

## Style / framework conventions

- Uses **PHP 8 attributes** instead of traditional arrays: `#[Fillable([...])]` / `#[Hidden([...])]` rather than `$fillable` / `$hidden` properties.
- `.editorconfig`: 4-space indent, LF line endings.
- `.npmrc` sets `ignore-scripts=true` — build scripts must be run explicitly via `npm run build`.

## Project state

- **Filament admin panel** installed — provider at `app/Providers/Filament/AdminPanelProvider.php`
- Admin available at `/admin` (requires auth)
- Models: `User` (default)
- No custom Filament resources/pages yet (`app/Filament/` not created)

## Architecture layout

```
app/         → App\Http\Controllers, App\Models, App\Providers
config/      → 10 default Laravel config files
database/    → migrations (users, cache, jobs tables), factories, seeders
routes/      → web.php, console.php
resources/   → views, css (Tailwind), js
tests/       → Feature/, Unit/ (Pest)
```
