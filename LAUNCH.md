# Launch & sell checklist

This file is for **you**, not the customer. Work through it top to bottom before you charge money
for this project, and before you hand it over.

---

## 1. Do not ship the demo as-is

The current app is a solid MVP, not a finished commercial store. Before a real launch:

- Remove the demo users (`admin@shop.test`, `customer@shop.test`) and the sample products.
- Create the real admin account with a strong password.
- Never copy the development `.env` to the server. Generate a fresh `APP_KEY` there.
- Do not expose `APP_DEBUG=true`, stack traces, or `storage/logs` to the public.
- Do not sell it as "complete e-commerce" until payments work.

---

## 2. Production blockers (must have)

> For a **free public demo**, see [DEPLOY.md](DEPLOY.md). That setup uses Render's free Docker service
> and a free Neon database. It is fine for showing the shop to people, but it is not a production
> setup: the service sleeps after 15 idle minutes, uploaded images are temporary, and email is written
> to the logs.

| Area | What is missing | Why it matters |
| --- | --- | --- |
| Payments | Only cash on delivery | Most customers expect card/wallet payment. Add Stripe, PayPal, or a local gateway (bKash, SSLCommerz, Razorpay...) with webhooks and refunds. |
| Email delivery | Development uses `MAIL_MAILER=log`; no bounce handling | Configure real SMTP and test verification, reset, order and contact emails before launch. A transactional provider (Postmark, Resend, SES) is more reliable than shared hosting mail. |
| Money rules | Defaults are zero; the client's real policy is not configured | The order total must match what the customer actually pays. Set `SHOP_SHIPPING_*` and `SHOP_TAX_*`, then verify the invoice. |
| Production env | `APP_ENV=local`, `APP_DEBUG=true`, SQLite, HTTP URL | Leaks debug data and is not a real deployment. |
| Security | No HTTPS enforcement or security headers | Account takeover and data exposure risks. Login, registration, reset and contact endpoints are already throttled. |
| Backups | None | One bad deploy and the shop's data is gone. |
| Legal | Templates are included, but the copy is generic | Terms, privacy and returns must match the client's real policy, jurisdiction and business details. Replace the placeholder company address/email and have the wording reviewed. |
| QA | Not tested on real phones, slow networks, or with payment failures | A broken checkout at launch damages trust. |

### Minimum production configuration

```dotenv
APP_NAME="Client Store"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://shop.clientdomain.com

APP_KEY=            # generate on the server: php artisan key:generate

LOG_LEVEL=warning
LOG_CHANNEL=daily

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=client_shop
DB_USERNAME=client_shop
DB_PASSWORD=strong-random-password

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
QUEUE_CONNECTION=database
CACHE_STORE=database

MAIL_MAILER=smtp
MAIL_HOST=mail.clientdomain.com
MAIL_PORT=587
MAIL_USERNAME=shop@clientdomain.com
MAIL_PASSWORD=...
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=shop@clientdomain.com
```

SQLite is fine for a tiny shop on one server, but MySQL is the safer default for a paid project:
better concurrency, easier backups, and every host supports it.

### Deploy commands

The included `Dockerfile` / `docker/entrypoint.sh` runs these automatically on Render. On a VPS or
shared host, run them yourself after each deploy:

```sh
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Then run two background workers with Supervisor (or the host's process manager):

```sh
php artisan queue:work --sleep=3 --tries=3
```

And add the scheduler to cron:

```sh
* * * * * cd /path/to/app && php artisan schedule:run >> /dev/null 2>&1
```

Simple hosting options: Laravel Forge or Ploi on a small VPS (easiest), Cloudways, or a
Laravel-friendly shared host. Avoid cheap shared hosts that cannot run queue workers and cron.

### Backups & monitoring

- Daily database dump **and** `storage/app/public` backup, stored off the server (S3, Backblaze, Google Drive).
- Test a restore once. An untested backup is not a backup.
- Uptime monitor (UptimeRobot, Better Stack) on the home page and checkout.
- Error tracking (Sentry or Flare) so you hear about 500 errors before the customer does.
- Keep `composer audit` clean; schedule monthly dependency updates.

---

## 3. What to add to charge more

Pick these in order of what the customer actually asks for:

1. **Product images (multiple)** and image resizing/compression.
2. **Variants** — size, colour, weight; each with its own stock and price.
3. **Shipping zones** — different flat rates or free-shipping thresholds per city or country (the current rules are global).
4. **Coupons / discounts.**
5. **Reviews and ratings** (moderated).
6. **Wishlist.**
7. **Better catalogue** — sort by price/newest, price range filter, "related products" (already there).
8. **SEO** — per-product meta title/description, Open Graph image, `sitemap.xml`, product structured data, canonical URLs.
9. **Admin quality of life** — sales chart, low-stock alerts by email, audit log, soft deletes, CSV export.
10. **Performance** — image CDN, cache headers, database indexes for `products(is_active, stock)`, `orders(status, created_at)`.
11. **Security headers** — CSP, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`.

Do not build all of these speculatively. Sell them as add-ons or include them in a higher package.

---

## 4. How to package and price it

### Offers

| Package | Contents | Notes |
| --- | --- | --- |
| **Starter** | Catalogue, cart, COD checkout, accounts, admin, deployment | What you have now, finished and cleaned. |
| **Standard** | Starter + payment gateway | The realistic "online store" offer. Shipping/tax, order numbers, PDF invoices, order emails, legal pages and contact form are already included. |
| **Care plan** | Hosting, backups, updates, small content changes, uptime monitoring | Monthly recurring revenue. |

### Price formula

```
price = (estimated hours × your hourly rate) + domain/hosting + payment fees + 25% buffer
```

- Estimate honestly: this project is ~40–80 hours to finish properly, depending on payments and content.
- Ask for **40–50% deposit** before starting, the rest on launch. Never do the whole build on trust.
- Charge separately for content entry (products, descriptions, photos). It is usually more work than clients expect.
- A care plan at 10–20% of the build price per month is normal, and it is where repeat income comes from.

### Contract essentials

Put these in writing, even for a friend:

- Scope: exact pages, features, number of products, languages, integrations.
- What is **not** included (copywriting, photography, logo, payment gateway KYC, SEO rankings).
- Number of revision rounds (e.g. two), and hourly rate for extra changes.
- Timeline and what you need from the client (content, access, feedback deadlines).
- Payment schedule and late-payment terms.
- Ownership: code and design transfer to the client **after final payment**.
- Warranty: 14–30 days of free bug fixes after launch; new features are paid.
- Support: response times, monthly retainer, what counts as an emergency.
- Client responsibilities: domain, hosting account, payment account, legal pages, product data.
- Liability: you are not responsible for lost sales, gateway downtime, or the client's business results.
- Data: who owns customer data, how it is backed up, and how it is deleted at the end of the contract.

---

## 5. How to actually sell it

1. **Finish a public demo first.** Deploy it on a domain you own, with your own branding and a product
   catalogue that looks real. Record a 60–90 second screen video: browse → add to cart → checkout →
   admin panel. That video closes more deals than a long proposal.
2. **Pick a niche.** Clothing boutiques, electronics shops, pharmacies, restaurants with online orders,
   or agencies that need a subcontractor. A niche lets you reuse the same build and talk credibly.
3. **Find businesses already selling.** Look for Facebook/Instagram pages with "DM to order", price
   lists in comments, or a broken/old website. They already have demand; they need a better funnel.
4. **Open with their problem, not your code.** Example: "I saw you take orders in DMs. I build shops
   that show stock, take orders automatically and give you an admin panel. Can I show you a 5-minute
   demo?" Do not lead with Laravel or PHP.
5. **Run a simple process:** audit → discovery call → written proposal → deposit → staging link for
   feedback → launch → training → handover → care plan.
6. **Handover properly:** repository access, `.env.example`, setup docs, admin training video,
   credentials shared through a password manager, a 30-day bug warranty, and a written "how to add a
   product" guide.
7. **Protect yourself:** the domain and hosting account should be in the **client's** name, get content
   approvals in writing, and keep a staging copy of the site. Never promise sales numbers or Google rankings.

### Your honest positioning

- If you sell **today**: "custom store MVP, cash on delivery, admin panel, deployment and training" —
  price it accordingly and put payments/emails in phase two.
- If you wait until payments are done: you can sell a proper small online store at a materially higher price.

The second path is usually worth the extra 1–2 weeks.

---

## 6. Handover checklist

- [ ] Real admin account, demo accounts deleted
- [ ] Fresh production `.env` and `APP_KEY`, `APP_DEBUG=false`
- [ ] HTTPS working, `APP_URL` correct, secure cookies on
- [ ] Payment gateway live keys + webhook secret configured and tested
- [ ] Real SMTP delivery tested for verification and password-reset emails
- [ ] Order confirmation, admin alert and shipped emails tested
- [ ] Legal pages customized and reviewed (terms, privacy, returns, contact)
- [ ] Shipping/tax rules and invoice company details match the client's real policy
- [ ] A real order and its PDF invoice checked end to end
- [ ] Backups scheduled and a restore tested
- [ ] Queue worker and scheduler running
- [ ] Uptime and error monitoring active
- [ ] Client trained and given credentials + documentation
- [ ] Free demo deployment (optional) checked against [DEPLOY.md](DEPLOY.md)
- [ ] Final payment received, code ownership transferred
