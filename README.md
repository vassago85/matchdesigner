# Match Designer

Mobile-first PWA for designing precision rifle matches at the Pretoria Precision Rifle Club. The app captures ranges, props, targets, matches, stages and engagements, then exports a Python data block that drops straight into `matchbook_generator.py` to produce the printed match book. PDF rendering stays with the Python generator; this app plans and ships the data.

Current state: scaffold only. Catalog, match, stage and engagement editors arrive in later workers. See the plan doc the team keeps in its shared store for scope.

## Stack

| Layer | Pin |
| --- | --- |
| PHP | ^8.3 (prod runs on 8.3; dev/CI runs on 8.4 because Pest 5 requires 8.4) |
| Laravel framework | ^13.17 |
| Livewire | ^4.4 |
| Filament | ^5.8 (default admin panel published) |
| Spatie Media Library | ^11.14 (migration published) |
| Spatie Permission | ^7.2 (installed, no roles wired) |
| Laravel Sanctum | ^4.3 (installed, no API routes) |
| Tailwind CSS | ^4.0 |
| Vite | ^8.0 |
| `vite-plugin-pwa` | ^1.3 (Vite 8-compatible line; see `vite.config.js`) |
| PostgreSQL | 16.x |
| Pest | ^5.1 |
| Laravel Pint | ^1.27 |
| Larastan | ^3.0 (phpstan level 5) |
| Node | 22 LTS |

Deployment target is Forge-managed Ubuntu 24.04 LTS with Nginx, PHP-FPM 8.3 and PostgreSQL 16. `composer install --no-dev` keeps Pest and friends off production, so prod stays on PHP 8.3 while dev and CI run on 8.4.

## Local setup

Prereqs installed on the host:

- PHP 8.4 with `bcmath`, `curl`, `dom`, `gd`, `intl`, `mbstring`, `pgsql`, `tokenizer`, `xml`, `zip`.
- Composer 2.x.
- Node 22.x and npm.
- PostgreSQL 16.x with a role and database for the app.

Steps:

```sh
git clone https://github.com/vassago85/matchdesigner.git
cd matchdesigner

composer install
cp .env.example .env
php artisan key:generate

createdb match_designer                  # or psql CREATE DATABASE match_designer;
# edit .env with the matching DB_USERNAME / DB_PASSWORD

php artisan migrate

npm ci
npm run build

php artisan serve
```

The scaffold runs the Spatie Media Library, Spatie Permission and Sanctum migrations published into `database/migrations/`. No app-specific migrations exist yet; the data-model worker owns those.

Filament's default admin panel is published at `/admin`. Register a user through `php artisan tinker` (`\App\Models\User::factory()->create([...])`) until the data-model worker wires registration.

## Testing

```sh
php artisan test                    # Pest (one feature test: GET / returns 200)
vendor/bin/pint --test              # style check
vendor/bin/pint                     # auto-fix
vendor/bin/phpstan analyse          # Larastan, level 5
```

The PHP test suite uses in-memory array drivers (session, cache, queue) via `phpunit.xml`, so tests do not hit PostgreSQL today. The data-model worker should switch Feature tests to `RefreshDatabase` and point CI at a PostgreSQL service when migrations stop being trivial.

## PWA

Vite emits the service worker and `manifest.webmanifest` during `npm run build`:

```sh
npm ci
npm run build
```

Build output lands in `public/build/`. The welcome view links `/build/manifest.webmanifest` and `resources/js/app.js` registers the service worker through `virtual:pwa-register`. Icon placeholders live in `public/icons/` (`icon-192.png`, `icon-256.png`, `icon-384.png`, `icon-512.png`, `maskable-512.png`). Real PPRC artwork drops in once Paul has it.

The service worker precaches the compiled shell only. API fetches use network-first behaviour; `/admin`, `/livewire`, `/api` and `/up` are excluded from the PWA navigation fallback.

## Repository layout

Standard Laravel 13 skeleton. Notable additions beyond the vanilla scaffold:

- `app/Providers/Filament/AdminPanelProvider.php` — default Filament panel.
- `database/migrations/*` — includes the published Spatie Media Library, Spatie Permission and Sanctum migrations.
- `public/icons/` — placeholder PWA icons.
- `pint.json`, `phpstan.neon`, `.github/workflows/ci.yml` — tooling.

## CI

GitHub Actions runs on push and pull requests targeting `main`:

- Pint `--test` (style)
- Pest (feature tests)
- Larastan analyse (phpstan level 5)

See `.github/workflows/ci.yml`.
