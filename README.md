# Inventory Management System (Laravel)

Full-stack inventory manager: Blade frontend + REST API, role-based auth
(admin / staff / customer), session login for the web UI and Sanctum tokens
for the API, and stock that can only ever change through a stock movement
(never by editing a product directly).

## Setup

```bash
composer create-project laravel/laravel inventory-management
cd inventory-management
# copy in the files from this project, overwriting where they overlap

cp .env.example .env
php artisan key:generate
composer require laravel/sanctum

# create the MySQL database `inventory_management`, then:
php artisan migrate --seed
php artisan serve
```

Visit `http://127.0.0.1:8000` for the web app (redirects to `/login`).

Seeded accounts:
| Email | Password | Role |
|---|---|---|
| admin@example.com | Admin@1234 | admin |
| staff@example.com | Staff@1234 | staff |
| customer@example.com | Customer@1234 | customer |

See `SETUP_NOTES.md` for middleware/provider registration steps.

## Roles

| Role | Web access |
|---|---|
| **admin** | Everything: create/edit/delete products & categories, manage users, view all stock movements, low-stock report |
| **staff** | Browse products/categories, record stock movements (in/out) — cannot edit products, manage users, or see the low-stock report |
| **customer** | Browse products/categories only (read-only) |

New self-registrations are always created as **customer**. Admin and staff
accounts are created by an admin from *Manage users*.

## Password policy

Enforced on both registration forms (web + API) and admin-created accounts,
via `App\Rules\PasswordPolicy`:
- minimum 8 characters
- at least one uppercase and one lowercase letter
- at least one number
- at least one symbol

Passwords are always stored hashed (bcrypt, via Laravel's `Hash::make`) —
never in plain text.

## Stock rule

Product create/update forms and endpoints never accept a `quantity` field.
Every product starts at 0 stock. The only way to change a product's quantity
is a stock movement (`in` adds, `out` removes, and `out` is rejected if it
would go negative) — this is enforced in the controllers, not just the UI.

## Web routes

| Route | Access |
|---|---|
| `/login`, `/register` | guest only |
| `/dashboard` | any logged-in role (renders a different view per role) |
| `/products`, `/products/{id}` | any logged-in role |
| `/categories` | any logged-in role |
| `/products/{id}/movements/create` | admin, staff |
| `/movements` | admin, staff |
| `/products/create`, `/products/{id}/edit`, delete | admin |
| `/categories/create`, `/categories/{id}/edit`, delete | admin |
| `/reports/low-stock` | admin |
| `/users` (index/create/edit/delete) | admin |

## API Endpoints

Base URL: `/api`

### Auth (public)
| Method | Endpoint | Description |
|---|---|---|
| POST | `/register` | Create a new user |
| POST | `/login` | Get a Sanctum token |

### Authenticated (`/api/v1`, header `Authorization: Bearer {token}`)
| Method | Endpoint | Description | Role |
|---|---|---|---|
| POST | `/logout` | Revoke current token | any |
| GET | `/me` | Current user info | any |
| GET | `/categories` | List categories | any |
| POST | `/categories` | Create category | admin |
| GET | `/categories/{id}` | View category | any |
| PUT/PATCH | `/categories/{id}` | Update category | admin |
| DELETE | `/categories/{id}` | Delete category | admin |
| GET | `/products` | List products (`?category_id=`, `?low_stock=1`) | any |
| POST | `/products` | Create product | admin |
| GET | `/products/{id}` | View product | any |
| PUT/PATCH | `/products/{id}` | Update product | admin |
| DELETE | `/products/{id}` | Delete product | admin |
| GET | `/products/{id}/movements` | Movement history for a product | any |
| POST | `/products/{id}/movements` | Record stock in/out | admin, staff |
| GET | `/movements` | All stock movements | any |
| GET | `/reports/low-stock` | Products at/below threshold | any |
| GET | `/reports/movements` | Full movement log | any |

### Example: record stock in
```
POST /api/v1/products/3/movements
Authorization: Bearer {token}

{
  "type": "in",
  "quantity": 20,
  "reason": "New supplier delivery"
}
```

## Status codes used
- `200` success / `201` created / `204` deleted, no content
- `401` unauthenticated (no/invalid token)
- `403` authenticated but not authorized (wrong role/policy)
- `422` validation failure or business-rule failure (e.g. removing more stock than exists)

## Known limitations
- No pagination cursor, uses simple `page` based pagination.
- No automated tests included yet.
- Tailwind is loaded via CDN in the Blade layout for zero-build simplicity; swap for a proper Vite+Tailwind build before shipping to production.
