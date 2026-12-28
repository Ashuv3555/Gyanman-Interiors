# Gyanman Interiors — Hostinger Deployment Guide

A complete, database-driven Laravel 12 application for **Gyanman Interiors**, built for **Hostinger shared hosting** (MySQL + phpMyAdmin). **No Node.js** is used at runtime, build, or deployment — the site ships pre-compiled pure CSS + Vanilla JS.

---

## ✅ What's Inside

| Layer | Technology |
|---|---|
| Backend | PHP 8.2+, Laravel 12 (Blade, Eloquent, Form Requests, Policies/Gates, CSRF) |
| Database | MySQL (Hostinger) — migrations + seeders + ready-to-import `database/mysql-dump.sql` |
| Frontend | Blade templates + pure CSS (`public/assets/css/style.css`) + Vanilla JS (`public/assets/js/main.js`) |
| Admin | `/admin` — full CRUD for services, projects, categories, phases, packages, FAQs, testimonials, leads, theme, WhatsApp, navigation, footer |
| Deployment | GitHub Actions (SSH/rsync) **or** secured webhook (`deploy/git-pull.php`) |
| Caching | DB-backed settings cached with Laravel Cache, auto-invalidated on every admin save |

---

## 📋 Requirements (Hostinger)

- **PHP 8.2+** (hPanel → Website → PHP Configuration → set to 8.2 or 8.3)
- **MySQL database** (hPanel → Databases → MySQL Databases)
- **Composer** (available via Hostinger SSH, or run migrations locally / via GitHub Actions)
- **SSH access** (optional, for the Actions workflow — Hostinger Business/Cloud plans)

---

## 🚀 Method A — Standard Deployment (Recommended)

### Step 1 — Upload the code
Upload the entire project to your Hostinger account. Two common layouts:

**Layout 1 (best): document root = `public/`**
- If hPanel lets you set the document root, point it to `/public`.
- Skip to **Step 2**.

**Layout 2: document root = `public_html/` (project root)**
- Upload everything into `public_html/`.
- The included root `.htaccess` automatically rewrites all traffic into `/public`, so the app works without changing the document root.
- Sensitive files (`.env`, `app/`, `config/`, etc.) are blocked by the root `.htaccess`.

### Step 2 — Create the MySQL database
1. hPanel → **Databases** → **MySQL Databases**.
2. Create a database (e.g. `u123456789_gyanman`), a DB user, and a strong password.
3. Note these credentials — you'll need them for `.env`.

### Step 3 — Configure `.env`
1. Copy `.env.example` → `.env`.
2. Edit `.env`:

```env
APP_NAME="Gyanman Interiors"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=u123456789_gyanman
DB_USERNAME=u123456789_gyanman
DB_PASSWORD=your_db_password

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
FILESYSTEM_DISK=public
```

3. Generate the app key (via SSH or GitHub Actions):
```bash
php artisan key:generate
```

### Step 4 — Set up the database (choose ONE)

**Option 4A — Import the SQL dump via phpMyAdmin (no SSH needed)**
1. hPanel → **Databases** → **phpMyAdmin**.
2. Select your database in the left sidebar.
3. Click **Import** → choose `database/mysql-dump.sql` → **Go**.
4. This creates all tables **and** inserts all seed data (6 services, 12 projects, 8 phases, 3 packages, 6 FAQs, 3 testimonials, settings, navigation, and the admin user).

**Option 4B — Run migrations + seeders (needs SSH / terminal)**
```bash
php artisan migrate --seed --force
```

> **Admin login (default):**
> Email: `admin@gyanmaninteriors.com`
> Password: `Admin@12345`
> ⚠️ **Change this immediately** after first login (there is no profile editor yet — update via phpMyAdmin `users` table or re-seed).

### Step 5 — Storage link & caches
```bash
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Step 6 — Permissions
```bash
chmod -R 775 storage bootstrap/cache
```

### Step 7 — Visit your site
Open `https://yourdomain.com` — the live site. Open `https://yourdomain.com/admin` — the admin panel.

---

## 🔁 Method B — GitHub Auto-Deploy (push to `main`)

### B1 — GitHub Actions (SSH + rsync)
1. Push this project to a GitHub repository.
2. In GitHub → **Settings → Secrets and variables → Actions**, add:

| Secret | Value |
|---|---|
| `HOST` | Hostinger SSH host (e.g. `ssh.hostinger.com` or your server IP) |
| `HOST_USERNAME` | SSH username |
| `HOST_DEPLOY_PATH` | Absolute path on server (e.g. `/home/u123456789/domains/yourdomain.com/public_html`) |
| `SSH_PRIVATE_KEY` | Full contents of your private SSH key |

3. Add the **public** half of that key to Hostinger → **Advanced → SSH Access**.
4. Push to `main`. The workflow (`.github/workflows/deploy.yml`) rsyncs the code (excluding `vendor/`, `.env`, `storage/`) and runs `composer install`, `migrate`, `storage:link`, and cache rebuilds over SSH.

### B2 — Secured webhook (alternative, no SSH)
Use `deploy/git-pull.php` if SSH/rsync is unavailable:
1. Edit `deploy/git-pull.php` → set `WEBHOOK_SECRET` to a long random string, and (optionally) restrict `ALLOWED_IPS`.
2. GitHub → Repo → **Settings → Webhooks → Add webhook**:
   - Payload URL: `https://yourdomain.com/deploy/git-pull.php`
   - Content type: `application/json`
   - Secret: same as `WEBHOOK_SECRET`
   - Events: **Just the push event**
3. Every push to `main` triggers a secured pull-deploy (HMAC-verified, IP-allowlisted, lockfile-protected, maintenance-mode-wrapped).

> **Security note:** `.env` and `storage/app/public` are **never** overwritten by either deploy method.

---

## 🖥️ Local Development (Windows/Mac/Linux)

```bash
composer install
cp .env.example .env        # then set DB_CONNECTION=sqlite (for quick local testing)
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve           # http://localhost:8000
```

> **Note:** Some Windows PHP builds (ZTS) cannot run the built-in `artisan serve`. If you see *"Failed to listen"*, use Laragon/XAMPP, or run `php -S localhost:8000 -t public` from a non-ZTS build. On Hostinger (PHP-FPM) this is never an issue.

Run the test suite:
```bash
php artisan test            # 10 admin + WhatsApp tests
php smoke-test.php          # renders all 6 frontend pages
```

Regenerate the MySQL dump after seeding:
```bash
php database/generate-mysql-dump.php   # writes database/mysql-dump.sql
```

---

## 🎨 Admin Panel Overview (`/admin`)

| Section | What you can control |
|---|---|
| **Dashboard** | Counts, quick actions, clear cache, view live site |
| **Services** | CRUD, duplicate, feature toggle, per-service WhatsApp template |
| **Projects** | CRUD, category, gallery URLs, materials, before/after, WhatsApp CTA |
| **Categories** | Project filter tabs |
| **Process Phases** | The 8-step timeline |
| **Packages** | Essential / Signature / Luxury Bespoke + custom tiers, "popular" highlight |
| **FAQs** | Accordion items |
| **Testimonials** | Client reviews + ratings |
| **Leads** | View / filter / update status / export CSV of contact-form leads |
| **Brand** | Name, tagline, copyright, Instagram |
| **Theme & Colors** | Live color pickers for all 14 tokens + font presets (applies site-wide) |
| **WhatsApp** | Number, display format, floating button (on/off, position, pulse, label), all message templates, lead logging toggle |
| **Navigation & Footer** | Header menu + 3 footer columns (add/reorder/remove), back-to-top, credit line |

Everything is cached and **auto-invalidated on save** — changes go live instantly.

---

## 🔒 Security Notes

- CSRF protection on all forms (web middleware).
- Admin routes guarded by `auth` + `editor`/`admin` middleware (role-based).
- Editor role **cannot** access Settings (brand/theme/WhatsApp/navigation).
- Root `.htaccess` blocks direct web access to `.env`, `app/`, `config/`, `storage/`, etc.
- Webhook deploy is HMAC-signed + IP-allowlisted + lockfile-protected.
- `APP_DEBUG=false` and `APP_ENV=production` in `.env.example`.

---

## 🛠️ Troubleshooting

| Problem | Fix |
|---|---|
| **White screen / 500** | Set `APP_DEBUG=true` temporarily, check `storage/logs/laravel.log`. Ensure `APP_KEY` is set. |
| **404 on all pages except /** | Enable `mod_rewrite` and ensure `public/.htaccess` (or root `.htaccess`) is present. On Hostinger, `Options +Indexes` is off by default — fine. |
| **CSS/JS not loading** | Run `php artisan storage:link`; confirm `public/assets/` was uploaded. |
| **"Failed to listen" (local)** | ZTS PHP build issue — use Laragon/XAMPP or non-ZTS PHP (see Local Dev note). |
| **Images not showing** | They fall back to Unsplash URLs automatically; uploaded media lives in `storage/app/public`. |
| **Admin 403** | You're logged in as `editor` — only `admin` role can open Settings. |
| **Leads not saving** | Enable "Log consultation leads" in Admin → WhatsApp settings. |

---

## 📁 Key Paths

```
public/                      ← document root (or routed via root .htaccess)
public/assets/css/style.css  ← frontend design system (pure CSS)
public/assets/js/main.js     ← frontend interactivity (Vanilla JS)
public/assets/css/admin.css  ← admin panel styles
public/assets/js/admin.js    ← admin interactivity
database/mysql-dump.sql      ← import via phpMyAdmin (schema + seed data)
database/generate-mysql-dump.php ← regenerate the dump
deploy/git-pull.php          ← secured webhook deploy script
.github/workflows/deploy.yml ← GitHub Actions auto-deploy
DEPLOY_HOSTINGER.md          ← this guide
```

---

**Brand:** Gyanman Interiors · **Tagline:** Key to your Heaven Place
**WhatsApp:** +91 96703 09308 · **Instagram:** @gyanman_interiors
**Copyright:** © 2026 Gyanman Interiors. All rights reserved.
