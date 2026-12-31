# Kikonews — Creator Resources & Tools

**Free Resources for Better Content Creation.**

An English-language resource site for content creators, built with Laravel 12 / PHP 8.2+ / MySQL 8 / Redis / Nginx + PHP-FPM, with Node/Vite assets and a Python content-integrity helper. No Docker for MySQL or Redis: the deployment reuses the server's shared services with a dedicated `kikonews:` Redis prefix and a dedicated database.

## What is in the repository

| Area | Contents |
| --- | --- |
| `app/Http/Controllers` | Public site, read-only `/api/v1`, admin auth/CRUD/settings/uploads/AI |
| `app/Models`, `app/Services` | 20+ Eloquent models; Markdown, SEO/schema, AI assistant services |
| `database/migrations` | 3 migration files creating 20 tables (core / content / interaction) |
| `database/seeders/KikonewsSeeder.php` | Idempotent seeder driven by `database/content/seed-data.json` |
| `database/content/articles/*.md` | 21 long-form English guides (33,000+ words), 3 per pillar |
| `resources/downloads/**` | 39 original editable downloads (MD / CSV / JSON / SVG) |
| `public/previews`, `public/images` | 40 SVG previews, logo, favicon, OG image, 7 pillar covers |
| `resources/views` | Blade front-end, components, independent pages, admin panel |
| `scripts/` | deploy, rollback, backup, health-check, Nginx config, Python verifier |
| `docs/FINAL_REPORT.md` | Delivery and test report |

Content inventory: 7 pillars + 35 child categories (42), 21 articles, 51 resources (39 original + 12 official external), 30 tools, 5 comparisons, 32 keyword records, 15 tags, 3 version entries, 4 redirects.

## Requirements

- PHP >= 8.2 with `pdo_mysql`, `mbstring`, `xml`, `gd`/`fileinfo`, `redis` extensions
- Composer 2, MySQL 8.0, Redis, Nginx + PHP-FPM
- Node 20+ / npm (optional — the layout has a static CSS/JS fallback)
- Python 3.9+ (optional — content verification only, stdlib)

## First-time server setup

One-shot (recommended). Secrets are passed only through the environment, never stored in git:

```bash
git clone https://github.com/HelloLocky2023/kikonews.git /opt/kikonews
cd /opt/kikonews
DB_PASSWORD='...' ADMIN_EMAIL='you@example.com' ADMIN_PASSWORD='...' \
  bash scripts/first-deploy.sh
```

`first-deploy.sh` verifies PHP >= 8.2 and required extensions, renders a mode-640 `root:www-data` `.env` with a generated `APP_KEY`, creates a dedicated MySQL database/user (never touching other databases), installs Composer dependencies, migrates, seeds, bootstraps the administrator, enables Nginx with the detected PHP-FPM socket, installs the scheduler + daily backup crons and probes the site. It is idempotent: an existing `.env` is kept, no database is dropped, and the seeder uses `updateOrCreate`. Until a certificate exists it installs `scripts/nginx-bootstrap.conf` (HTTP-only, ACME-ready); on a host with direct DNS, `ENABLE_TLS=1 bash scripts/first-deploy.sh` runs certbot and switches to `scripts/nginx-kikonews.conf`. `RESOLVE=domain:80:127.0.0.1 BASE_URL=http://domain bash scripts/health-check.sh` runs the full smoke test before DNS/TLS is live.

If port 80 belongs to a shared reverse proxy, deploy with `NGINX_HTTP_PORT=8080` and add the domain to that gateway's `server_name` (see "Current deployment").

Manual equivalent:

```bash
# 1. Clone (or use scripts/deploy.sh on an existing checkout)
git clone https://github.com/HelloLocky2023/kikonews.git /opt/kikonews
cd /opt/kikonews

# 2. Environment — credentials live ONLY in the server .env, never in git
cp .env.example .env
php -r 'echo "APP_KEY=base64:".base64_encode(random_bytes(32))."\n";'   # paste into .env
# then set DB_DATABASE / DB_USERNAME / DB_PASSWORD, REDIS_*, APP_URL in .env
composer install --no-dev --optimize-autoloader
php artisan key:generate            # skip if APP_KEY already pasted

# 3. Database (create an empty database; do not touch other projects' databases)
mysql -e "CREATE DATABASE IF NOT EXISTS kikonews CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
php artisan migrate --force
php artisan db:seed --force

# 4. Administrator — password passed explicitly, never stored in git
php artisan kikonews:init-admin --email=you@example.com --password='...'

# 5. Nginx + PHP-FPM
sudo cp scripts/nginx-kikonews.conf /etc/nginx/sites-available/kikonews
sudo ln -s /etc/nginx/sites-available/kikonews /etc/nginx/sites-enabled/
sudo nginx -t && sudo systemctl reload nginx

# 6. Verify
BASE_URL=https://kikonews.com bash scripts/health-check.sh
python3 scripts/python/verify_content.py
```

### Scheduler / queue

```
* * * * * cd /opt/kikonews && php artisan schedule:run >> /dev/null 2>&1
```
`routes/console.php` runs `kikonews:refresh-stats` daily at 03:10 UTC. `QUEUE_CONNECTION=redis`; if you use queued jobs later, run a supervisor worker with the same `REDIS_PREFIX`.

## Current deployment (2026-12-31)

Production host `140.150.227.27` at `/opt/kikonews` (Ubuntu 26.04, PHP 8.3.38, MySQL 8.4, Redis, Nginx + php8.3-fpm). Dedicated MySQL database/user `kikonews`, Redis prefix `kikonews:`, 24 tables, scheduler cron + daily 03:30 backup cron, `nginx-bootstrap.conf` on host port **8080**.

Port 80 belongs to a shared Docker reverse proxy (`agent-engineering-journal-nginx-1`) whose config is bind-mounted read-only. Editing the host file requires `docker restart agent-engineering-journal-nginx-1` to re-mount — `sed -i` changes the inode and the container keeps reading the old one. The gateway has a dedicated `kikonews.com` / `www.kikonews.com` server block proxying to `172.17.0.1:8080` with `X-Forwarded-Proto https`: Cloudflare terminates browser TLS, the origin stays HTTP, and sitemap / robots / og / JSON-LD correctly emit `https://` URLs. Other sites on the gateway are untouched.

- `.env` is mode 640 `root:www-data` with a real `APP_KEY` and DB password (PHP-FPM can read it even without the config cache); generated admin credentials live in `/root/.kikonews-credentials` (mode 600) on the server.
- Public `http://kikonews.com` and `https://kikonews.com` both return 200 through Cloudflare; a traceable request was confirmed in `/var/log/nginx/kikonews-access.log`, proving the origin is this host — no origin certificate is needed.
- Verified: `RESOLVE=kikonews.com:80:127.0.0.1 BASE_URL=http://kikonews.com bash scripts/health-check.sh` — 17/17 pass; 7 API endpoints 200; admin login 302 → dashboard 200; sitemap 157 URLs; 0 Laravel log errors.
- Re-deploy on this host: `set -a; . /root/.kikonews-credentials; set +a; NGINX_HTTP_PORT=8080 bash scripts/first-deploy.sh`.

## Day-to-day operations

| Task | Command |
| --- | --- |
| Deploy latest `main` | `DEPLOY_DIR=/opt/kikonews bash scripts/deploy.sh` |
| Roll back code | `ROLLBACK_COMMIT=<sha> bash scripts/rollback.sh` |
| Roll back a migration batch (destructive) | `ROLLBACK_DB=1 bash scripts/rollback.sh` |
| Backup DB + uploads | `bash scripts/backup.sh` (writes to `/opt/kikonews/backups`) |
| Health check | `BASE_URL=https://kikonews.com bash scripts/health-check.sh` |
| Content integrity check | `python3 scripts/python/verify_content.py` |
| Refresh caches | `php artisan config:cache && php artisan route:cache && php artisan view:cache` |

`deploy.sh` takes a backup first, refuses to run with placeholder credentials, tolerates a missing Vite build (static fallback), and runs the health check at the end. `rollback.sh` only rolls back migrations when `ROLLBACK_DB=1` is set explicitly.

## Security & compliance notes

- No password, API key or token is committed. `.env`, `*.log`, `/backups/`, `/vendor`, `/node_modules` are gitignored; `scripts/python/verify_content.py` scans tracked text files for accidental secrets.
- Original downloads are served only through `/download/{id}[/{file_id}]`: published + `original_download` only, `realpath` containment check under `resources/downloads`, `X-Content-Type-Options: nosniff`, anonymous hashed IP logging. Nginx denies direct access to `resources/downloads`.
- Affiliate/external redirects (`/go/`, `/out/`) reject internal hosts, private ranges and bare IPs; clicks are logged separately. No affiliate link is seeded — `affiliate_status=none` for every tool until an administrator activates an approved program, and the disclosure page states that no affiliate relationships are currently active.
- Contact/newsletter forms use CSRF, honeypot and rate limiting; only a salted hash of the IP is stored.
- `SecureHeaders` middleware sets nosniff, X-Frame-Options, Referrer-Policy, Permissions-Policy and HSTS over HTTPS; admin pages are `noindex,nofollow`.
- GA4 and site-verification tags load only when the IDs are set in admin settings — no third-party script by default.
- Tool facts avoid invented prices, benchmarks and license claims; `last_verified_date` is set only where the official URL was reachable on 2026-12-31, and `search_volume` / `keyword_difficulty` are left null rather than fabricated.

## License

Application code: MIT (see `composer.json`). Original downloadable resources: Kikonews Original License (personal and commercial use, modification allowed, no standalone redistribution). Third-party resources keep their own licenses — see `/copyright-policy` and each resource page.
