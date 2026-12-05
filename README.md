# Shop — a small e-commerce app built with Laravel

A beginner-friendly shop with the core features you need:

- Product catalogue with categories, search and pagination
- Session based shopping cart (add, update, remove, clear)
- Checkout with cash-on-delivery orders, configurable shipping and tax, automatic stock updates, and restocking when an order is cancelled
- Customer accounts with email verification, password reset and order history
- Human-readable order numbers (for example `SHP-20261128-A1B2C3`) and downloadable PDF invoices
- Order emails: customer confirmation with PDF invoice, admin new-order alert, and shipped/completed/cancelled updates
- Terms, privacy, returns and contact pages, with a working contact form
- Admin panel (dashboard, product CRUD with image upload, categories, order status, invoices)
- Plain CSS — no `npm` build step required

---

## 1. Install the pieces you need

You chose **Laragon**, which bundles PHP, Composer, MySQL and Node in one Windows installer.

1. Download Laragon **Full** from <https://laragon.org/download/> and install it (default options are fine).
2. Open Laragon and click **Start All**.
3. Click **Terminal** in Laragon. Use this terminal for the commands below — it already knows where PHP and Composer are.

Check that it works:

```sh
php -v
composer -V
```

You need **PHP 8.3 or newer**.

> This project uses **SQLite**, so you do not need MySQL or a database server. The database is the single file `database/database.sqlite`.

---

## 2. Install the project

Run these commands from the project folder (`F:\opencode\shop`):

```sh
composer install
php artisan migrate --seed
php artisan storage:link
```

What they do:

| Command | Purpose |
| --- | --- |
| `composer install` | Downloads Laravel and the libraries listed in `composer.json`. |
| `php artisan migrate --seed` | Creates the database tables and adds demo categories, products and users. |
| `php artisan storage:link` | Makes uploaded product images visible under `public/storage`. |

The `.env` file and application key are already set up for you. If you ever delete `.env`, recreate it with:

```sh
copy .env.example .env
php artisan key:generate
```

---

## 3. Run the shop

```sh
php artisan serve
```

Open <http://localhost:8000>.

### Demo accounts

| Role | Email | Password |
| --- | --- | --- |
| Admin | `admin@shop.test` | `password` |
| Customer | `customer@shop.test` | `password` |

- Admin panel: <http://localhost:8000/admin>
- Storefront: <http://localhost:8000>

Try the full flow: add a product to the cart → check out → open **My orders** → log in as the admin and change the order status.

---

## 4. Deploy it for free

The project includes a `Dockerfile` and `render.yaml`, so it can run on **Render's free plan** with a
free **Neon PostgreSQL** database:

[![Deploy to Render](https://render.com/images/deploy-to-render-button.svg)](https://render.com/deploy?repo=https://github.com/RaisulislamRimon/shop)

The short version:

1. Create a free Neon project and copy its PostgreSQL connection string.
2. On Render, choose **New → Blueprint**, connect this repository, and paste the connection string
   into `DB_URL`.
3. Wait for the build, then open the `https://...onrender.com` URL.

The detailed walkthrough, free-tier limits and troubleshooting are in **[DEPLOY.md](DEPLOY.md)**.
The free service sleeps after 15 idle minutes and uploaded images are temporary; the database and
orders are stored on Neon and survive restarts.

> **No credit card?** Render sometimes asks new accounts to add a card for identity verification.
> If you cannot add one, use **[DEPLOY-SNAPDEPLOY.md](DEPLOY-SNAPDEPLOY.md)** instead: SnapDeploy runs
> the same `Dockerfile` for free, also without a card, with Neon as the database.

---

## 5. How the code is organised

```
app/
  Http/Controllers/
    Shop/            storefront: home, products, cart, checkout
    Auth/            register, login, logout
    Account/         customer order history
    Admin/           dashboard, products, categories, orders
  Http/Middleware/
    EnsureUserIsAdmin.php   protects /admin routes
  Models/            Category, Product, Order, OrderItem, User
  Services/Cart.php  session based cart logic
  Services/OrderCalculator.php  shipping and tax rules
database/
  migrations/        table definitions
  seeders/           demo data
resources/views/
  layouts/           main and admin layouts
  shop/              storefront pages
  auth/              login and register pages
  account/           customer order pages
  admin/             admin pages
  invoices/          PDF invoice template
  legal/             terms, privacy and returns pages
  emails/            contact form email template
  partials/          reusable pieces (product card, pagination, status badge, totals)
public/css/app.css   the whole stylesheet
routes/web.php       every URL of the app
Dockerfile           production image (PHP 8.4 + Apache)
docker/entrypoint.sh migrations, seeding and caches at container start
render.yaml          free Render deployment blueprint
DEPLOY.md            step-by-step free deployment guide
DEPLOY-SNAPDEPLOY.md same deployment without a credit card (SnapDeploy + Neon)
```

### How a request flows

`routes/web.php` → controller → model/database → Blade view.

For example, `GET /products` runs `Shop\ProductController@index`, which loads products and returns `resources/views/shop/products/index.blade.php`.

### How the cart works

The cart lives in the session as `[product_id => quantity]`. `App\Services\Cart` turns that into products and a subtotal. `App\Services\OrderCalculator` applies the shipping and tax rules from `config/shop.php`. Nothing is saved to the database until the customer places an order. At checkout the stock is checked again inside a database transaction, then `orders` and `order_items` rows are created with the order number and the full totals breakdown. Customers can download the invoice as a PDF from the order page.

---

## 6. Common tasks

**Change the currency symbol** — edit `SHOP_CURRENCY` in `.env` (or `config/shop.php`).

**Configure shipping and tax** — set these in `.env`, then run `php artisan config:clear`:

```dotenv
SHOP_SHIPPING_FLAT_RATE=5
SHOP_SHIPPING_FREE_OVER=50      # optional: free shipping from this subtotal
SHOP_TAX_RATE=15                # percentage
SHOP_TAX_INCLUDED=false         # true when your product prices already include tax
SHOP_TAX_APPLY_TO_SHIPPING=false
```

The same rules are used on the cart, checkout, stored order and invoice.

**Change the company details on invoices** — set `SHOP_COMPANY_NAME`, `SHOP_COMPANY_ADDRESS`,
`SHOP_COMPANY_PHONE`, `SHOP_COMPANY_EMAIL` and `SHOP_COMPANY_TAX_ID` in `.env`.

**Use MySQL instead of SQLite** — set `DB_CONNECTION=mysql` and the `DB_*` values in `.env`, then run
`php artisan migrate --seed`.

**Edit the legal pages** — change the wording in `resources/views/legal/terms.blade.php`,
`privacy.blade.php` and `returns.blade.php`. The return window comes from `SHOP_RETURNS_DAYS` and the
"last updated" date from `SHOP_LEGAL_UPDATED`. Have the final wording reviewed for your country before
launch.

**Receive contact form messages** — set `SHOP_COMPANY_EMAIL` in `.env`. Messages are sent there, or to
`MAIL_FROM_ADDRESS` when it is empty. Reply-To is set to the customer's email address. The form is
throttled to 3 submissions per minute and includes a hidden honeypot field.

**Order emails** — customers get a confirmation with the PDF invoice attached, the store gets a new-order
alert at `SHOP_COMPANY_EMAIL`, and customers get an update when an order is shipped, completed or
cancelled. Emails are sent during the request; move the mailables to the queue if you expect high volume.

**Upload product images** — Admin → Products → New/Edit product. Files are stored in `storage/app/public/products`; `php artisan storage:link` must have been run once.

**Reset the database** (deletes all data and re-seeds):

```sh
php artisan migrate:fresh --seed
```

**Test emails locally** — the development `.env` uses `MAIL_MAILER=log`, so verification,
password-reset, order and contact emails are written to `storage/logs/laravel.log`. Open the log and
copy the link. For a real inbox view, use Mailpit (bundled with Laragon) or set up SMTP in `.env`.

New customers must verify their email before checkout. Accounts that existed before verification
was added are marked verified by the migration, so nobody is locked out.

**Make another user an admin** — open `php artisan tinker` and run:

```php
\App\Models\User::where('email', 'you@example.com')->first()->forceFill(['is_admin' => true])->save();
```

---

## 7. Tests

The core flows are covered by feature tests: catalogue and search, cart, checkout, stock checks,
shipping and tax rules, order numbers, PDF invoices (including access control), registration,
login, email verification, password reset, legal pages, the contact form, order ownership, and the
admin area.

```sh
php artisan test
```

## 8. Troubleshooting

| Problem | Fix |
| --- | --- |
| `php` is not recognised | Use the Laragon **Terminal**, or reboot after installing Laragon. |
| `could not find driver` (SQLite) | In Laragon, PHP → `php.ini`, make sure `extension=pdo_sqlite` and `extension=sqlite3` are not commented out. Restart Laragon. |
| Images do not show | Run `php artisan storage:link`. |
| Changes do not appear | `php artisan optimize:clear`. |
| 403 in `/admin` | The logged-in user is not an admin. Use `admin@shop.test`. |
| Blank page | Check `storage/logs/laravel.log` and set `APP_DEBUG=true` in `.env`. |

---

## 9. Where to go next

Once the core feels solid, add features one at a time:

1. **Real payments** — Stripe Checkout or PayPal (never store card numbers yourself).
2. **Product variants** (size/colour) and multiple images.
3. **Coupons and discounts.**
4. **Shipping zones** — different fees per city or country.
5. **Deployment** — the free Render + Neon setup in [DEPLOY.md](DEPLOY.md) for a demo, or a small VPS with Forge/Ploi for a real shop.

Keep `APP_DEBUG=false` and use a strong `APP_KEY` in production.
