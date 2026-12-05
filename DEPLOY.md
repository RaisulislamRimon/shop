# Deploy the shop for free

This guide puts the shop online on a public `https://...onrender.com` URL for **$0**, using:

- **[Render](https://render.com)** — free Docker web service for the Laravel app.
- **[Neon](https://neon.tech)** — free, permanent PostgreSQL database.

You need two free accounts. I cannot create them or accept the providers' terms for you, but the
project is already prepared: `Dockerfile`, `docker/entrypoint.sh` and `render.yaml` do the work.

> **Render asked you for a card?** That is an identity check, not a charge, but you cannot continue
> without one. Use **[DEPLOY-SNAPDEPLOY.md](DEPLOY-SNAPDEPLOY.md)** instead. SnapDeploy runs the same
> `Dockerfile` for free, with no card, and uses the same Neon database.

> **This is a demo deployment, not a production shop.** The free Render service sleeps after 15 idle
> minutes, uploaded images are lost when it restarts, and email is written to the logs instead of
> being delivered. The database (users, orders, products) is stored on Neon and survives restarts.

---

## What you get

| | Free tier |
| --- | --- |
| Public URL | `https://<your-service>.onrender.com` with HTTPS |
| App server | Render free web service: 512 MB RAM, 0.1 CPU, 750 instance hours/month |
| Sleep | Spins down after 15 minutes without traffic; first visit takes about a minute |
| Database | Neon free PostgreSQL: 1 GB storage, 100 compute hours/month, scales to zero after 5 minutes |
| Uploaded images | Lost on restart/redeploy (Render's filesystem is temporary) |
| Email | Written to Render logs. Real delivery needs an HTTPS email API (Postmark/Resend); free Render blocks SMTP ports 25, 465 and 587. |
| Payments | Cash on delivery only |

One free Render service is enough for the 750-hour monthly allowance. Do not create several free
services on the same account or you may run out of hours.

---

## Step 1 — Create the free database (Neon)

1. Go to <https://neon.tech> and sign up (GitHub login is easiest). No credit card is needed.
2. Create a **project**. Choose the region closest to your visitors. For Bangladesh/Asia, choose
   **Singapore (`ap-southeast-1`)**.
3. On the project dashboard, click **Connect**.
4. Copy the **connection string**. It looks like:

   ```text
   postgresql://neondb_owner:AbC123...@ep-cool-name-123456.ap-southeast-1.aws.neon.tech/neondb?sslmode=require
   ```

   Keep it private. It contains the database password.

That is all you need from Neon. The app creates its tables automatically on the first deploy.

---

## Step 2 — Deploy the app (Render)

1. Go to <https://render.com> and sign up with GitHub.
2. In the Render dashboard, click **New → Blueprint**.
3. Connect your GitHub account and choose the **`RaisulislamRimon/shop`** repository.
   - If the repository is private, Render will ask for access to it.
4. Render reads `render.yaml` and shows a form. Fill in:

   | Field | What to enter |
   | --- | --- |
   | **Service name** | `shop`, or any name you like. The public URL is based on it. |
   | **DB_URL** | Paste the **Neon connection string** from Step 1. |
   | **ADMIN_EMAIL** | Your email address (optional, but recommended). |
   | **ADMIN_PASSWORD** | A strong password for the admin account (optional). Do not use `password`. |

   Leave the other values as they are. Render generates `APP_KEY_SEED` for you.
5. Click **Apply** / **Create Web Service**.
6. Wait for the first build. It usually takes **5–10 minutes** because it installs PHP and Composer
   dependencies.
7. When the status is **Live**, open the URL shown at the top of the service page.

The first request may take up to a minute while the free service wakes up.

---

## Step 3 — Check that it works

Open the public URL and try:

- [ ] The home page and product catalogue load.
- [ ] Search and category filters work.
- [ ] Register a new customer, verify the email (the link is in the Render logs for now), and log in.
- [ ] Add a product to the cart and place a cash-on-delivery order.
- [ ] Download the PDF invoice from **My orders**.
- [ ] Log in as the admin and open **Admin**.
- [ ] Change an order's status.
- [ ] Open **Contact** and submit the form.

To read the email links while `MAIL_MAILER=log`, open the Render service → **Logs** and search for
`http`. Verification and password-reset links are written there.

---

## Step 4 — Share it

Your public URL is on the Render service page, for example:

```text
https://shop-abc1.onrender.com
```

Send that link to anyone. They do not need an account to browse or place a demo order.

### Optional: a custom domain

Render supports custom domains on the free plan:

1. Buy a domain (Namecheap, Cloudflare, Porkbun, etc.).
2. In Render, open the service → **Settings → Custom Domains** and add the domain.
3. Create the DNS records Render shows you at your domain registrar.
4. Wait for Render to issue the free HTTPS certificate.

After adding a domain, set `APP_URL` to the new URL in Render's **Environment** tab and redeploy so
invoice links and product image URLs use the right host.

---

## Admin access

If you entered `ADMIN_EMAIL` and `ADMIN_PASSWORD` in Step 2, the app creates that admin account on
every boot. Log in at `/login`, then open `/admin`.

- The password is reset to the `ADMIN_PASSWORD` value whenever the service restarts. That is useful
  for a demo, but do not leave a password you use elsewhere.
- To stop resetting it, delete `ADMIN_PASSWORD` from Render's environment variables after the first
  deploy. The account stays in the database.
- If you did not set an admin, you can add one later: set `ADMIN_EMAIL` and `ADMIN_PASSWORD` in
  Render → **Environment**, then trigger a redeploy (**Manual Deploy → Deploy latest commit**).

The demo users `admin@shop.test` and `customer@shop.test` are **not** created in this deployment.
Only the product catalogue is seeded.

---

## Updating the site

Render deploys automatically when you push to the connected branch:

```sh
git add .
git commit -m "Update the shop"
git push
```

The entrypoint runs `php artisan migrate --force` on every boot, so new migrations are applied
automatically. If a migration fails, the deploy fails and the old version keeps running.

To change settings, edit the environment variables in Render → **Environment**. Render redeploys
automatically. Useful variables:

```dotenv
APP_NAME="Your Shop"
SHOP_CURRENCY="$"
SHOP_COMPANY_NAME="Your Shop"
SHOP_COMPANY_ADDRESS="Your address"
SHOP_COMPANY_PHONE="+880..."
SHOP_COMPANY_EMAIL="you@example.com"
SHOP_SHIPPING_FLAT_RATE=5
SHOP_SHIPPING_FREE_OVER=50
SHOP_TAX_RATE=0
SHOP_TAX_INCLUDED=false
SHOP_TAX_APPLY_TO_SHIPPING=false
```

---

## Real email (optional)

The free deployment uses `MAIL_MAILER=log`. To send real order, verification, password-reset and
contact emails, use an **HTTPS email API**. Render's free web services block outbound traffic on the
standard SMTP ports (25, 465 and 587), so ordinary SMTP settings will time out.

### Postmark (easiest, no domain needed)

[Postmark](https://postmarkapp.com) has a permanent free Developer plan with **100 emails/month**.
It uses an HTTPS API, so it works on Render's free plan.

1. Create a Postmark account and verify your **sender email address** (Sender Signatures).
2. Create a server and copy its **Server API token**.
3. In Render → **Environment**, set:

   ```dotenv
   MAIL_MAILER=postmark
   POSTMARK_API_KEY=your-postmark-server-token
   MAIL_FROM_ADDRESS=your-verified-sender@example.com
   MAIL_FROM_NAME="Your Shop"
   SHOP_COMPANY_EMAIL=your-verified-sender@example.com
   ```

4. Redeploy, place a test order, and check that the confirmation email and PDF invoice arrive.

### Resend (more free emails, needs a domain)

[Resend](https://resend.com) gives **3,000 emails/month** free, but you must verify a domain you own
before you can send to arbitrary addresses.

```dotenv
MAIL_MAILER=resend
RESEND_API_KEY=your-resend-api-key
MAIL_FROM_ADDRESS=orders@yourdomain.com
MAIL_FROM_NAME="Your Shop"
SHOP_COMPANY_EMAIL=orders@yourdomain.com
```

If you later upgrade the Render service to a paid instance, SMTP on ports 465/587 starts working and
you can use Brevo, Mailgun, Gmail, or any other SMTP provider instead.

---

## Permanent product images (optional)

Uploaded images are stored in `storage/app/public`, which is temporary on Render's free plan. The
seeded catalogue uses placeholders, so the shop looks fine without uploads. If you need permanent
images:

- Use an S3-compatible bucket such as **Cloudflare R2** (free tier) and change the admin upload code
  to use that disk, or
- Upgrade the Render service to a paid plan with a persistent disk, or
- Keep images in the repository and reference them directly.

This is a code change, not just a setting. Ask if you want it added.

---

## Troubleshooting

| Problem | Fix |
| --- | --- |
| Build fails | Open Render → **Logs** → build logs. The most common cause is a typo in `DB_URL` or a provider outage. |
| `APP_KEY (or APP_KEY_SEED) is not set` | Set `APP_KEY_SEED` (or a valid `APP_KEY`) in Render → **Environment**. Do not delete `APP_KEY_SEED` after the first deploy. |
| `could not find driver` / database error | Make sure `DB_CONNECTION=pgsql` and `DB_URL` is the complete Neon string, including `?sslmode=require`. |
| 500 error | Set `APP_DEBUG=false` (never enable it publicly) and read the Render logs. `LOG_CHANNEL=stderr` sends Laravel errors there. |
| First visit is slow | The free service was asleep. It wakes in about a minute. |
| Logged out after a restart | `APP_KEY_SEED` changed or was removed. Keep it stable. |
| Uploaded images disappeared | Expected on the free plan; see "Permanent product images" above. |
| Emails do not arrive | `MAIL_MAILER=log` only writes to the logs. Configure Postmark or Resend as shown above. Free Render blocks SMTP ports, so SMTP settings will time out. |
| "Too many requests" | Login, registration, password reset and contact form are rate-limited to protect the demo. Wait a minute and try again. |

---

## When you outgrow the free demo

The free tier is for showing the shop to people, not for running a real business. Before taking real
orders:

1. Upgrade Render to a paid web service (from $7/month) so it does not sleep and can use a persistent
   disk, or move to a small VPS with Laravel Forge/Ploi.
2. Use a paid Neon plan or a managed PostgreSQL/MySQL database with backups.
3. Add a payment gateway (Stripe, PayPal, bKash, SSLCommerz, Razorpay...) with webhooks and refunds.
4. Configure real email through an HTTPS API (Postmark or Resend); SMTP needs a paid Render instance.
5. Replace the demo catalogue, company details and legal pages.
6. Add uptime monitoring and error tracking.

See `LAUNCH.md` for the full production checklist.
