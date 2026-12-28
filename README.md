# Gyanman Interiors — Laravel CMS Website

A complete, **database-driven, admin-controlled** website for **Gyanman Interiors** (*"Key to your Heaven Place"*), built with **Laravel 12 + PHP 8.2+ + MySQL**. Designed for **Hostinger shared hosting** with **zero Node.js** at runtime, build, or deployment — the site ships pre-compiled pure CSS + Vanilla JS.

> **Brand:** Gyanman Interiors · **Tagline:** Key to your Heaven Place
> **WhatsApp:** +91 96703 09308 · **Instagram:** @gyanman_interiors

---

## ✨ Highlights

- **6 fully dynamic pages** — Home, About, Services, Projects, Process & Packages, Contact — every headline, section, service, project, package, FAQ, and testimonial rendered from the database.
- **Full admin panel** (`/admin`) with role-based access (admin / editor): CRUD for services, projects, categories, process phases, packages, FAQs, testimonials, and consultation leads.
- **Visual theme editor** — live color pickers for all 14 brand tokens + font presets, applied site-wide via cached CSS variables.
- **WhatsApp conversion engine** — every touchpoint (floating button, header CTA, service cards, project modals, package tiers, contact form) redirects to `wa.me/919670309308` with admin-editable, variable-driven message templates.
- **Contact form → WhatsApp** — client-side validation, optional lead logging, 100% static redirect (no email backend).
- **Dynamic footer & navigation** — fully editable from the admin (header menu + 3 footer columns, back-to-top, credit line).
- **SEO** — per-page meta/OG editor, dynamic `sitemap.xml` and `robots.txt`.
- **Performance** — DB-backed settings cached with Laravel Cache, auto-invalidated on every admin save. Config/route/view caching ready.
- **Animated** — scroll-reveal, counters, hero parallax, before/after slider, FAQ accordion, filter tabs, floating WhatsApp pulse — all in Vanilla JS + CSS, with `prefers-reduced-motion` support.

---

## 🧱 Tech Stack

| Layer | Technology |
|---|---|
| Framework | Laravel 12 (Blade, Eloquent, Form Requests, Middleware, CSRF) |
| Language | PHP 8.2+ |
| Database | MySQL (Hostinger / phpMyAdmin) |
| Frontend | Blade + pure CSS (`public/assets/css/style.css`) + Vanilla JS (`public/assets/js/main.js`) |
| Admin UI | Pure CSS (`public/assets/css/admin.css`) + Vanilla JS (`public/assets/js/admin.js`) |
| Deployment | GitHub Actions (SSH/rsync) or secured webhook (`deploy/git-pull.php`) |

**No Node.js / npm / Vite is used anywhere in the runtime or production pipeline.**

---

## 🚀 Quick Start (Local)

```bash
composer install
cp .env.example .env                 # set DB_CONNECTION=sqlite for quick local testing
php artisan key:generate
touch database/database.sqlite       # Windows: type nul > database\database.sqlite
php artisan migrate --seed
php artisan storage:link
php artisan serve                    # http://localhost:8000
```

**Default admin login:** `admin@gyanmaninteriors.com` / `Admin@12345`
(change it after first login)

> **Windows note:** Some ZTS PHP builds can't run `artisan serve` ("Failed to listen"). Use Laragon/XAMPP or a non-ZTS build. This does **not** affect Hostinger (PHP-FPM).

---

## 🧪 Tests

```bash
php artisan test        # 14 tests, 33 assertions (admin panel, roles, WhatsApp form, pages)
php smoke-test.php      # renders all 6 frontend pages against the seeded DB
```

---

## 🌐 Deployment (Hostinger)

See **[`DEPLOY_HOSTINGER.md`](DEPLOY_HOSTINGER.md)** for the complete step-by-step guide, covering:

- **Method A** — manual upload (document root → `public/`, or root `.htaccess` rewrite)
- **Database setup** — import `database/mysql-dump.sql` via **phpMyAdmin**, *or* run `php artisan migrate --seed`
- **Method B** — GitHub Actions auto-deploy (SSH/rsync) or secured webhook (`deploy/git-pull.php`)
- `.env` configuration, permissions, caching, and troubleshooting

### Key deployment files
```
.htaccess                      ← root rewrite + sensitive-file blocking
public/.htaccess               ← Laravel front controller
database/mysql-dump.sql        ← schema + seed data for phpMyAdmin import
database/generate-mysql-dump.php ← regenerate the dump
.github/workflows/deploy.yml   ← GitHub Actions auto-deploy
deploy/git-pull.php            ← secured webhook deploy (HMAC + IP allowlist + lockfile)
DEPLOY_HOSTINGER.md            ← full deployment guide
```

---

## 🗂️ Project Structure

```
app/
  Http/Controllers/
    Frontend/   PageController, ContactFormController
    Admin/      Dashboard, Service, Project, ProjectCategory, ProcessPhase,
                Package, Faq, Testimonial, Lead, Setting
    Auth/       LoginController
  Http/Middleware/   EnsureUserIsAdmin, EnsureUserIsEditor
  Models/       15 Eloquent models
  Services/     WhatsAppService, SettingsService, MediaService
database/
  migrations/   15 app migrations (+ users role columns)
  seeders/      idempotent seeders (all content)
  mysql-dump.sql
resources/views/
  layouts/      frontend.blade.php, admin.blade.php
  components/   header, footer, floating-whatsapp
  frontend/     home, about, services, projects, process, contact
  admin/        dashboard + CRUD + settings views
  auth/         login
public/assets/  css/style.css, css/admin.css, js/main.js, js/admin.js
routes/web.php  frontend + auth + admin routes, sitemap, robots
deploy/         git-pull.php
.github/workflows/  deploy.yml
```

---

## 🔐 Security

- CSRF protection on all forms.
- Admin routes guarded by `auth` + role middleware (`editor` for content, `admin` for settings).
- Root `.htaccess` blocks web access to `.env`, `app/`, `config/`, `storage/`, etc.
- Webhook deploys are HMAC-SHA256 signed, IP-allowlisted, and lockfile-protected.
- `APP_DEBUG=false`, `APP_ENV=production` in `.env.example`.

---

## 📄 License

© 2026 Gyanman Interiors. All rights reserved.
