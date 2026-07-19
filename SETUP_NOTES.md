# Wiring notes (do this after copying files into a fresh Laravel install)

## 1. Register the `role` and `role.web` middleware aliases

`role` (JSON 403s) guards the API. `role.web` (redirects/aborts with a 403 page)
guards the Blade frontend. Both need registering.

**Laravel 11+** — in `bootstrap/app.php`:
```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'role' => \App\Http\Middleware\CheckRole::class,
        'role.web' => \App\Http\Middleware\EnsureRole::class,
    ]);
})
```

**Laravel 10 and earlier** — in `app/Http/Kernel.php`, add to `$middlewareAliases`:
```php
'role' => \App\Http\Middleware\CheckRole::class,
'role.web' => \App\Http\Middleware\EnsureRole::class,
```

## 2. Register the AuthServiceProvider (if not auto-discovered)

Laravel 11 uses policy auto-discovery by convention (`ProductPolicy` for `Product` model),
so `AuthServiceProvider.php` in this project is optional but included for explicitness /
in case you're on Laravel 10. If on Laravel 10, add it to `config/app.php` providers array
or `bootstrap/providers.php` on Laravel 11.

## 3. Install Sanctum

```bash
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
```

Add `HasApiTokens` is already applied to the `User` model in this project.

## 4. Make sure `routes/web.php` is loaded

A fresh Laravel install already wires `routes/web.php` up in
`bootstrap/app.php` (Laravel 11) or `RouteServiceProvider` (Laravel 10), so
copying this project's `routes/web.php` over the stock one is enough — no
extra registration needed.

## 5. Frontend - no build step required

The Blade views pull Tailwind from a CDN (`<script src="https://cdn.tailwindcss.com">`)
so there's no `npm install` / Vite step needed to see the UI. Swap this for a
proper Tailwind build later if you want PurgeCSS / production optimization.

## 6. First run

```bash
php artisan migrate --seed
php artisan serve
```
Visit `http://127.0.0.1:8000` — it redirects to `/login`. Seeded accounts are
listed in `README.md`.
