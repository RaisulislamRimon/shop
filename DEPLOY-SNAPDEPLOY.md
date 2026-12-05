# Deploy for free without a credit card (SnapDeploy + Neon)

Render sometimes asks new accounts to add a card for identity verification. If you do not have a
card, use this path instead. **Neither service asks for a card.**

- **[SnapDeploy](https://snapdeploy.dev)** — free Docker container for the Laravel app.
- **[Neon](https://neon.tech)** — free PostgreSQL database.

The repository's `Dockerfile` and `docker/entrypoint.sh` are used as-is. No code changes are needed.

> **Demo limits.** The free SnapDeploy container sleeps after 15 idle minutes, gets 100 running
> hours per month, keeps no persistent disk, and has no custom domain. Uploaded product images are
> lost when it restarts. The database (users, orders, products) lives on Neon and survives restarts.
> Email is written to the logs until you add Postmark or Resend.

---

## What you get

| | Free tier |
| --- | --- |
| Public URL | `https://<name>-xxxxx.containers.snapdeploy.app` with HTTPS |
| App server | SnapDeploy Small: 512 MB RAM, 0.25 vCPU |
| Running time | 100 container-hours per month; sleeping time does not count |
| Sleep | Sleeps after about 15 minutes without traffic; first visit wakes it in 60–90 seconds |
| Database | Neon free PostgreSQL: 1 GB storage, 100 compute hours/month, scales to zero after 5 minutes |
| Uploaded images | Lost on restart/redeploy (no persistent disk) |
| Custom domain | Not available on the free tier |
| Email | Written to logs; add Postmark/Resend for real delivery |
| Payments | Cash on delivery only |

---

## Step 1 — Create the free database (Neon)

1. Go to <https://neon.tech> and sign up with GitHub, Google or email. No card is needed.
2. Create a **project**. Choose the region closest to your visitors. For Bangladesh/Asia, choose
   **Singapore (`ap-southeast-1`)**.
3. On the project dashboard, click **Connect**.
4. Copy the **connection string**. It looks like:

   ```text
   postgresql://neondb_owner:AbC123...@ep-cool-name-123456.ap-southeast-1.aws.neon.tech/neondb?sslmode=require
   ```

   Keep it private. The app creates its tables automatically on the first deploy.

---

## Step 2 — Deploy the app (SnapDeploy)

1. Go to <https://snapdeploy.dev> and click **Get Started Free**. Sign up with GitHub (no card).
2. In the dashboard, click **+ Deploy** and choose **GitHub repository**.
3. Select the **`RaisulislamRimon/shop`** repository and the **`main`** branch.
4. SnapDeploy scans the repo and shows an **Environment Variables** screen. Add the values below.
   You can paste the Neon connection string into `DB_URL`.
5. Click **Deploy** and wait for the build. The first build usually takes **5–10 minutes** because it
   installs PHP extensions and Composer packages.
6. When it is live, copy the URL from the container page. It looks like:

   ```text
   https://shop-1a2b3.containers.snapdeploy.app
   ```

7. Open **Container Settings → Environment Variables**, add `APP_URL` with that exact URL, and save.
   SnapDeploy restarts the container with the new value. This makes invoice and email links correct.

### Environment variables

| Key | Value |
| --- | --- |
| `APP_NAME` | `Shop` |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_KEY_SEED` | a long random string (see below) |
| `APP_URL` | your `https://...containers.snapdeploy.app` URL (set after the first deploy) |
| `LOG_CHANNEL` | `stderr` |
| `LOG_LEVEL` | `warning` |
| `DB_CONNECTION` | `pgsql` |
| `DB_URL` | the full Neon connection string, including `?sslmode=require` |
| `SESSION_DRIVER` | `database` |
| `CACHE_STORE` | `database` |
| `QUEUE_CONNECTION` | `database` |
| `FILESYSTEM_DISK` | `public` |
| `MAIL_MAILER` | `log` |
| `MAIL_FROM_ADDRESS` | `shop@example.com` |
| `MAIL_FROM_NAME` | `Shop` |
| `SHOP_CURRENCY` | `$` |
| `SHOP_COMPANY_NAME` | `Shop` |
| `SHOP_SHIPPING_FLAT_RATE` | `5` |
| `SHOP_SHIPPING_FREE_OVER` | `50` |
| `SHOP_TAX_RATE` | `0` |
| `SHOP_TAX_INCLUDED` | `false` |
| `SHOP_TAX_APPLY_TO_SHIPPING` | `false` |
| `SHOP_LEGAL_UPDATED` | `5 December 2026` |
| `SHOP_RETURNS_DAYS` | `14` |
| `SEED_DEMO_CATALOG` | `true` |
| `ADMIN_NAME` | `Store Admin` |
| `ADMIN_EMAIL` | your email address |
| `ADMIN_PASSWORD` | a strong password (do not use `password`) |

`APP_KEY_SEED` can be any long random string. Generate one with a password manager, or run this in a
terminal and paste the result:

```sh
php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"
```

Do not change `APP_KEY_SEED` later. Changing it logs everyone out and invalidates encrypted data.

### If SnapDeploy cannot detect the port

SnapDeploy may label the app **NODEJS** and warn about a port mismatch. That is because the
repository still contains a `package.json` for Vite, even though this shop uses plain CSS and does
not need a Node build. SnapDeploy uses the `Dockerfile` when one exists, so the warning is harmless:
the entrypoint reads `PORT`, and Apache listens on whatever port SnapDeploy passes.

- **Leave the port at `3000`** and deploy, or set it to `80` to match the Dockerfile. Both work.
- Do **not** change `EXPOSE 80` in the Dockerfile.
- In the build log, confirm you see Docker steps such as `apt-get update`,
  `docker-php-ext-install` and `composer install`. If you only see `npm install` or
  `npm run build`, SnapDeploy built it as Node by mistake; stop and ask for the fix.

---

## Step 3 — Check that it works

Open the public URL and try:

- [ ] The home page and product catalogue load.
- [ ] Search and category filters work.
- [ ] Register a new customer and log in. The verification link is written to the SnapDeploy logs.
- [ ] Add a product to the cart and place a cash-on-delivery order.
- [ ] Download the PDF invoice from **My orders**.
- [ ] Log in as the admin and open **Admin**.
- [ ] Change an order's status.
- [ ] Open **Contact** and submit the form.

To read verification and password-reset links while `MAIL_MAILER=log`, open the container's
**Logs** and search for `http`.

---

## Limits and behaviour

| Limit | What it means |
| --- | --- |
| 100 container-hours/month | The app only uses hours while awake. A demo that gets a few visits a day usually stays well under. |
| 5 deploys per 12 hours | Every push counts. Failed builds also count. |
| Sleep after 15 minutes | The first visitor sees a wake page for 60–90 seconds. |
| No persistent disk | Product images uploaded in the admin disappear on restart. The seeded catalogue is fine. |
| No custom domain | Share the `*.containers.snapdeploy.app` URL. |
| 512 MB RAM | Enough for this shop, but do not add heavy background jobs. |
| No free database add-on | Use Neon, as described above. SnapDeploy can reach Neon on port 5432. |

---

## Troubleshooting

| Problem | Fix |
| --- | --- |
| Build fails | Open the deployment log. The most common causes are a typo in `DB_URL` and a missing environment variable. |
| `could not find driver` or database error | Set `DB_CONNECTION=pgsql` and paste the complete Neon string, including `?sslmode=require`. |
| 500 error | Check that `APP_KEY_SEED` is set and `APP_DEBUG=false`. Read the container logs; `LOG_CHANNEL=stderr` sends Laravel errors there. |
| Health check never passes | Set the container port to `80` and redeploy. Check that the build finished. |
| Wrong links or missing CSS | Set `APP_URL` to the exact public URL and restart the container. |
| Logged out after a restart | `APP_KEY_SEED` changed or was removed. Keep it stable. |
| Emails do not arrive | `MAIL_MAILER=log` only writes to the logs. Configure Postmark or Resend as shown in [DEPLOY.md](DEPLOY.md). |
| Free hours run out | Wait for the monthly refresh, or buy the $1 24-hour Sprint Pack. |
| App is asleep | Open the URL in a browser; it wakes in about a minute. |

---

## If SnapDeploy is not available

**[HelioHost](https://heliohost.org)** is a long-running non-profit free host with PHP 8,
PostgreSQL, SSH and 1 GB of storage. It does not ask for a card, but the free `Johnny` signups open
in short windows and fill quickly, and the setup is manual (Plesk + SSH + Composer). Use it as a
backup if SnapDeploy's build fails or the free tier does not fit.

---

## Real email (optional)

Free SnapDeploy, like free Render, cannot use ordinary SMTP. Use an HTTPS email API:

- **Postmark** — 100 emails/month free, verify a sender address, no domain needed.
- **Resend** — 3,000 emails/month free, but you must verify a domain you own.

Set `MAIL_MAILER=postmark` and `POSTMARK_API_KEY=...` (or `MAIL_MAILER=resend` and
`RESEND_API_KEY=...`) in the SnapDeploy environment variables, then redeploy. See the "Real email"
section of [DEPLOY.md](DEPLOY.md) for the exact values.
