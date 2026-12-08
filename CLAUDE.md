# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What this is

Admin panel (Laravel 13, PHP 8.3+, Blade + AlpineJS + Tailwind 4, built on the LaravelDaily starter kit) for managing the content of a public "Sam Digital" website: business profile, slider, gallery, "what we do", videos and reviews. The admin side is server-rendered Blade; the public site consumes a read-only JSON API from `routes/api.php`.

## Commands

```bash
composer dev                 # serve + queue:listen + vite, concurrently
composer test                # config:clear then artisan test (Pest)
./vendor/bin/pest            # what CI runs
./vendor/bin/pest tests/Feature/API/BusinessProfileTest.php   # single file
./vendor/bin/pest --filter "name of test"                     # single test
vendor/bin/pint              # PHP formatter; CI runs `pint --test`
npx prettier --write .       # Blade/JS/Markdown formatter (blade + tailwind plugins); CI runs `prettier --check .`
vendor/bin/phpstan analyse --memory-limit=1G   # Larastan, level 7, app/ only; CI fails on any error
npm run build                # Vite build; feature tests that render pages 500 without public/build/manifest.json
php artisan migrate --seed   # needs ADMIN_EMAIL/ADMIN_PASSWORD in .env; creates Super Admin + roles, then PermissionSeeder
php artisan db:seed --class=PermissionSeeder   # re-sync permissions after editing the config
```

Tests run on in-memory SQLite (`phpunit.xml`), so PHP needs `pdo_sqlite` (plus `fileinfo` and `gd` for uploads).

CI (`.github/workflows`, PHP 8.4, on pushes/PRs to `main` and `develop`) has two jobs, and both must pass:

- `tests.yml`: `npm run build`, then Pest.
- `lint.yml`: `pint --test`, `prettier --check .`, then PHPStan. These only check; nothing is auto-fixed. Before pushing, run Pint, Prettier and PHPStan locally. The Blade Prettier plugin sometimes needs a second `--write` pass before `--check` is clean.

Fix PHPStan errors at the cause (types, dead code). Don't use `@phpstan-ignore`, a baseline, or casts to silence them.

## Architecture

**Two route surfaces sharing models/services:**

- `routes/web.php` → `app/Http/Controllers/*` — authenticated admin CRUD. Every route is guarded by `->middleware('can:<permission>')`.
- `routes/api.php` → `app/Http/Controllers/API/*` — public, unauthenticated, mostly `index`/`show` only (reviews also accept `store` from the public site). CORS is prepended to the api group in `bootstrap/app.php`.

**Modules (one install per website):** `config/custom/modules.php` switches content modules on/off per install (`MODULE_VIDEOS=false` etc.). Module keys equal the route prefix and `Str::slug()` of the permission group name. A disabled module's routes (web + api) are not registered, its permission group is removed from `config('custom.permissions')` at boot, and `Gate::before` denies its permissions even for Super Admin, so `@can`-guarded menus/dashboard hide it. Use `module_enabled()` (`app/Helpers/helpers.php`). After toggling, re-run `PermissionSeeder` and `route:cache` if cached. `committee`, `programmes` and `donations` (bank fields on the business profile, no permission group) are RedeemedToRedeem modules and default to off.

**Permissions (spatie/laravel-permission):**

- Permission names live in `config/custom/permissions.php` (grouped by section, read as `config('custom.permissions')`). `PermissionSeeder` syncs the DB to this list and **deletes** permissions no longer in it.
- Adding a feature = add its permissions to that config, guard routes with `can:` middleware, re-run `PermissionSeeder`.
- spatie's own gate hook is disabled (`register_permission_check_method => false`); `AppServiceProvider`'s `Gate::before` does the module deny, then Super Admin = allow, then `checkPermissionTo()`. `RoleController` refuses to edit/delete the Super Admin role.

**Albums are shared by Gallery and What We Do:** both use the `Album`/`AlbumImage` models, distinguished by the `type` column (`Album::ofType('gallery')` etc.), and both go through `AlbumService`. Slider uses `SliderService`; videos use `Video` directly.

**Image handling:** all uploads go through `MediaService::processAndSave()`, which converts to WebP (Intervention Image) and writes to the `public` disk. Services own file cleanup on update/delete — reuse them rather than touching `Storage` from controllers. Requires `php artisan storage:link` (`/run-storage-link` and `/clear-cache` exist too: Super Admin only, blocked in production).

**Conventions:**

- AJAX/JSON responses from admin controllers use the `Response::jsonResponse($success, $message, $data, $status)` macro registered in `AppServiceProvider` (shape: `{success, message, data}`).
- Public API: `?lang=<code>` returns one language; `?lang=all` (used by the RedeemedToRedeem site) returns every translatable field as its `{code: text}` map. Image URLs come from `Storage::disk('public')->url()`. Allowed website origins: `CORS_ALLOWED_ORIGINS`.
- `$businessProfile` is added to every view by a view composer in `AppServiceProvider` (not in `boot()` directly, so artisan works without a DB).
- Activate/deactivate is a common pattern (status field + `PATCH /{id}/activate|deactivate` routes) across reviews, gallery, what-we-do, slider and videos.
- Layout and sidebar Blade components live in `resources/views/components/layouts/`.
