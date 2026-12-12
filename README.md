# Harry – Deutscher Reiseleiter Zanzibar

Premium, German-language beach & island tourism website and custom CMS for **Harry Deutscher Reiseleiter Zanzibar** — a German-speaking tour guide offering Zanzibar beach excursions, snorkeling/day trips, and multi-day island experiences.

## Architecture

A single Laravel 12 (PHP 8.2+) application — Blade views, no separate frontend framework, no API layer. One codebase owns both the public beach-tourism website and the admin CMS:

```
app/Http/Controllers/Admin/       Admin CMS controllers (tours, bookings, blog, reviews, media, settings...)
app/Http/Controllers/Frontend/    Public site controllers (home, tours, blog, booking, contact...)
resources/views/admin/            Admin CMS Blade views
resources/views/frontend/         Public site Blade views (German copy, beach/ocean theme)
```

Authentication/authorization for the admin CMS uses Spatie `laravel-permission` roles behind a custom `admin` middleware — no Filament, no Sanctum, no decoupled API.

## Tech Stack

Laravel 12, PHP 8.2+, Blade, Tailwind CSS v4 + Vite, Spatie Permission, barryvdh/laravel-dompdf (booking PDF receipts).

**Database:** MySQL (`harry_zanzibar`)

## Prerequisites

- XAMPP (Apache + MySQL/MariaDB) running
- PHP 8.2+ and Composer
- Node.js 20+ and npm

## Local Setup

```bash
# 1. Create the database
/Applications/XAMPP/xamppfiles/bin/mysql -u root -e "CREATE DATABASE IF NOT EXISTS harry_zanzibar CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 2. Install dependencies
composer install
npm install
cp .env.example .env
php artisan key:generate

# 3. Migrate + seed (tours, categories, blog posts, roles, an admin user)
php artisan migrate
php artisan db:seed

# 4. Build assets and run
npm run build   # or `npm run dev` while working
composer run dev  # serves + queue listener + vite, all at once
```

Visit `http://localhost:8000`. Admin CMS is at `http://localhost:8000/admin` (seeded login: `shamisaziz52@gmail.com` / `@Test123` — change this before going live).

### Optional: serve via XAMPP Apache instead of `php artisan serve`

Add a virtual host pointing its `DocumentRoot` at this project's `public/` folder:

```apacheconf
<VirtualHost *:80>
    ServerName harry-zanzibar.test
    DocumentRoot "/Applications/XAMPP/xamppfiles/htdocs/harry-zanzibar/public"
    <Directory "/Applications/XAMPP/xamppfiles/htdocs/harry-zanzibar/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

Add `127.0.0.1 harry-zanzibar.test` to `/etc/hosts`, restart Apache, visit `http://harry-zanzibar.test`.

## Deployment notes

- **Live deploys:** every push to `main` on GitHub auto-deploys to harrydeutscherreiseleiter.com (Hostinger Git + GitHub webhook). `public/build` is committed, so run `npm run build` and commit before pushing CSS/JS changes.
- Hostinger's post-pull `composer install` currently fails, so new PHP packages or migrations must be run over SSH: `php artisan migrate --force` / `composer install --no-dev`.
- Booking/contact/newsletter emails are queued — run a queue worker (`php artisan queue:work`, or Supervisor with `deploy/supervisor-queue-worker.conf` in production) or nothing gets emailed.
- `MAIL_MAILER=log` by default — set real SMTP credentials before launch.
- Analytics/tracking IDs (GA4, GTM, Meta Pixel, etc.), the WhatsApp number, and maintenance mode are managed from the CMS at `/admin/settings`, not `.env`.
- Change the seeded admin password before going live (or replace the account entirely).
- Upload real tour/blog photography via the admin Media Library — seeded images are placeholders.
- Set `APP_DEBUG=false` in production.

## Business functionality

- **Beach tours catalog** — day trips and multi-day island packages, categorized, searchable/sortable, each with a gallery, highlights, inclusions/exclusions, itinerary, FAQs, availability, and location.
- **Bookings** — public booking request form generates a reference code, emails the customer and admin, and is managed through a status lifecycle (pending → confirmed/cancelled/completed) in the admin CMS; a PDF receipt is generated via dompdf.
- **Reviews** — customer reviews with an admin approval queue; approved reviews recompute the tour's cached rating.
- **Blog** — categorized articles with a publishing workflow and SEO fields.
- **Contact & newsletter** — public contact form (admin inbox) and newsletter signup (admin list + CSV export).
- **Site content CMS** — homepage/about copy blocks, hero slider, site images, and brand colors editable from the admin, all beach/ocean themed for Zanzibar.
- **Visitor analytics** — a lightweight homegrown page-visit tracker feeding an admin analytics dashboard.
