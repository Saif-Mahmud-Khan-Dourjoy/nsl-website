# Neural Soft website

The Neural Soft company site: a one-page home with an admin panel for the content that changes.

- **Public:** `/`, the home page. Products, client logos, testimonials, FAQs and the tech stack (technologies, phase cards and the section's label and paragraph) come from the database; the rest of the copy lives in `config/home.php` and `config/site.php`.
- **Admin:** `/admin`, one admin account (no registration). It manages products, clients, testimonials, FAQs, technologies and phase cards: add, edit, hide/show, reorder, delete.
- **Contact form:** submissions are saved to `contact_submissions` and emailed to `CONTACT_MAIL_TO` through the queue.

Stack: Laravel 13, PHP 8.4, Blade, MySQL 8, Vite 7, Tailwind CSS 4, Alpine.js 3.

Design sources: `MASTER_PROMPT.md` (spec), `design/tokens.md` (exact values), `design/screenshots/`. Gaps and placeholders are listed in `design/MISSING.md`. Read that file before launch.

---

## Requirements

| | Version / notes |
|---|---|
| PHP | 8.4 with `gd` (WebP support), `fileinfo`, `pdo_mysql`, `mbstring`, `intl` |
| Database | MySQL 8 (MariaDB 10.4+ works for local development) |
| Node.js | 20 or newer (only to build assets) |
| Composer | 2 |

`upload_max_filesize` must be at least `10M` and `post_max_size` at least `12M` (product images are capped at 10 MB by validation, other uploads at 2 MB).

## Local setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Edit `.env`:

- `DB_*`: your database (create an empty `nsl_website` database first).
- `ADMIN_NAME`, `ADMIN_EMAIL`, `ADMIN_PASSWORD`: the admin account. The password must be at least 12 characters.
- `CONTACT_MAIL_TO`: where contact form enquiries are emailed (default `sales.global@neural-semiconductor.com`).
- `SITE_*`: contact email, phone, WhatsApp number, Book-a-Call / Facebook / LinkedIn / Careers URLs.

Then:

```bash
php artisan migrate --seed   # tables, admin user and the design's sample content
php artisan storage:link     # serves uploaded images from public/storage
npm run build                # or: npm run dev, for hot reload
composer run dev             # server, queue worker, logs and Vite together
```

Open http://localhost:8000 and http://localhost:8000/admin.

Notes:

- The seeders copy images from `design/assets/`, so that folder must be present when seeding. Seeding is safe to repeat: it doesn't create duplicates, and it never resets an existing admin password.
- With `MAIL_MAILER=log`, contact emails are written to `storage/logs/laravel.log`.

## Tests

```bash
npm run build      # tests render pages that reference built assets
php artisan test
```

Tests run on in-memory SQLite (see `phpunit.xml`), so they don't touch your database. They cover:

- the home page sections;
- hidden and ordered content;
- admin login and rate limiting;
- admin CRUD and validation;
- image uploads and SVG sanitising;
- the contact form: validation, honeypot, throttling and the queued email to `CONTACT_MAIL_TO`.

## How things fit together

| Area | Where |
|---|---|
| Home sections (one partial each) | `resources/views/home/sections/` |
| Static copy | `config/home.php`, `config/site.php` |
| Shared components | `resources/views/components/` |
| Admin layout and components | `resources/views/components/layouts/admin.blade.php`, `resources/views/components/admin/` |
| Design tokens (Tailwind `@theme`) | `resources/css/theme.css` |
| Image handling (WebP conversion, SVG sanitising) | `app/Support/ImageStore.php`, `app/Support/SvgSanitizer.php` |
| Contact form | `app/Http/Controllers/ContactController.php`, `app/Http/Requests/ContactRequest.php`, `app/Mail/ContactSubmissionReceived.php` |
| Contact rate limit (5/min, 20/day per IP) | `app/Providers/AppServiceProvider.php` |

Images uploaded in the admin are checked, converted to WebP and resized. SVG client logos are cleaned of scripts and event handlers before they are stored.

## Deployment

### 1. Server

- Point the web root at `public/`, never at the project root.
- Set these in `.env`:
  - `APP_ENV=production`, `APP_DEBUG=false`;
  - `APP_URL=https://your-domain`, which is used for image and canonical URLs;
  - a real `MAIL_*` SMTP configuration (Gmail: `smtp.gmail.com`, port 587, an App Password) and `MAIL_FROM_ADDRESS` matching the SMTP account;
  - `QUEUE_CONNECTION=database` (the default);
  - `SESSION_SECURE_COOKIE=true` when serving over HTTPS.
- Never commit `.env`. It holds the app key, database and admin credentials.

### 2. Release steps

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build          # or build locally/CI and upload public/build
php artisan migrate --force
php artisan db:seed --force      # first deploy only (needs design/assets)
php artisan storage:link         # first deploy only
php artisan optimize             # caches config, routes, views and events
php artisan queue:restart        # picks up new code in running workers
```

After changing `.env` on the server, run `php artisan optimize` again.

### 3. Queue worker (required for contact emails)

Contact emails are queued, so a worker must be running or they will wait in the `jobs` table. The submissions themselves are always saved.

With Supervisor:

```ini
[program:nsl-queue]
command=php /var/www/nsl-website/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
user=www-data
stopwaitsecs=60
```

On shared hosting without Supervisor, use a cron entry every minute:

```cron
* * * * * cd /path/to/nsl-website && php artisan queue:work --stop-when-empty --max-time=55 >> /dev/null 2>&1
```

Failed emails are kept in `failed_jobs`. Retry them with `php artisan queue:retry all`.

### 4. Compression and caching

The home page needs gzip/brotli and long cache headers to reach its Lighthouse score (96–98 on mobile when measured with compression).

- **Apache:** `public/.htaccess` already handles this. It compresses text, caches `/build/assets` for a year (the file names are hashed) and `/storage` for 30 days, and adds a restrictive CSP to SVG files. It needs `mod_deflate` and `mod_headers`.
- **Nginx:** the equivalent configuration:

```nginx
gzip on;
gzip_types text/css application/javascript application/json image/svg+xml;
location /build/assets/ { add_header Cache-Control "public, max-age=31536000, immutable"; }
location /storage/      { add_header Cache-Control "public, max-age=2592000"; }
location ~* \.svg$      { add_header Content-Security-Policy "default-src 'none'; style-src 'unsafe-inline'; img-src data:"; }
```

### 5. Before launch

- Work through `design/MISSING.md`. It covers:
  - real testimonials (the seeded ones are flagged "Placeholder" in the admin);
  - the Book-a-Call and social URLs;
  - the `.com` / `.io` email question;
  - the favicon and the social sharing image.
- The admin dashboard shows a "Before launch" checklist for the content items.
- There is no "forgot password" page. To reset the admin password, run this on the server:
  ```bash
  php artisan tinker --execute="App\Models\User::first()->update(['password' => 'new-long-password'])"
  ```
