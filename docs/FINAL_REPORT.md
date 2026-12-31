# Kikonews — Delivery & Test Report

**Date:** 2026-12-31 (UTC+8)
**Repository:** https://github.com/HelloLocky2023/kikonews (`main`, initial delivery `8017684`, 277+ tracked files)
**Production server:** `140.150.227.27`, `/opt/kikonews` — Ubuntu 26.04.1 LTS, PHP 8.3.38, MySQL 8.4, Redis, Nginx + php8.3-fpm, host Nginx on 8080 behind a shared Docker gateway on 80, Cloudflare TLS in front
**Status:** **live at https://kikonews.com** — public HTTP/HTTPS 200 confirmed to originate from this host; 17/17 health checks, 7 API endpoints, admin login, backups and sitemap verified; 0 Laravel log errors. See §2.2 and §4.

---

## 1. What was delivered

| Requirement | Delivered | Evidence |
| --- | --- | --- |
| Laravel 12 / PHP 8.2+ / MySQL 8 / Redis / Nginx + PHP-FPM | ✅ | `composer.json` (Laravel 12.78.0 installed), `config/`, `scripts/nginx-kikonews.conf`, `scripts/nginx-bootstrap.conf` |
| Blade front-end + components + independent pages | ✅ | 38 Blade views under `resources/views` |
| 7 pillars + sub-categories | ✅ | **42 categories** (7 top-level + 35 children) |
| ≥3 English articles per module, ≥21 total | ✅ | **21 articles**, exactly 3 per pillar, **33,287 words**; each has H2 structure, FAQ, Action Checklist |
| ≥30 real usable resources | ✅ | **51 resources**: 39 Kikonews original downloads + 12 official external sources |
| Original files downloadable, with previews and clear licensing | ✅ | `resources/downloads/**` (MD/CSV/JSON/SVG), 40 SVG previews, 7 pillar covers; explicit license fields; live download verified |
| Tool info with sources / verification date | ✅ | **30 tools** with official URLs; `last_verified_date` set only where the official URL was reachable on 2026-12-31 |
| Complete admin panel | ✅ | Dashboard, 10 CRUD modules, settings, messages, newsletters (CSV export), operation logs, password change, uploads, AI quality check; **live login verified** |
| SEO | ✅ | `SeoService`, `sitemap.xml` (157 URLs), `robots.txt`, `rss.xml`, breadcrumbs, noindex on admin/search |
| Affiliate compliance & click stats | ✅ | `/go/` + `/out/` with open-redirect protection, 3 click-log tables, disclosure page; **no affiliate link seeded** (`affiliate_status=none`) |
| Station search / read-only API | ✅ | `/search`, `/api/v1/*` (published content only); 7 endpoints return 200 |
| Migrations, queues, scheduler | ✅ | 3 migration files / 24 tables on server, `QUEUE_CONNECTION=redis`, daily `kikonews:refresh-stats`, scheduler cron installed |
| GitHub management | ✅ | Public repo, `main` default branch, 13 commits, 277 tracked files |
| Deploy / rollback / backup / health-check scripts | ✅ | `scripts/first-deploy.sh`, `deploy.sh`, `rollback.sh`, `backup.sh` (verified), `health-check.sh` (17/17 pass), Nginx configs |
| Python auxiliary | ✅ | `scripts/python/verify_content.py` (stdlib only) |
| Final report | ✅ | this document |

Additional content: **5 tool comparisons**, **32 keyword records** (no invented volume/difficulty), **15 tags**, **3 version history entries**, **4 301 redirects**, website settings seeded with empty GA4 / verification IDs (no third-party script loads by default).

## 2. Test results

### 2.1 Static / local (before deployment)

| Test | Method | Result |
| --- | --- | --- |
| Content integrity | `python3 scripts/python/verify_content.py` | **PASS** — 0 errors, 5 expected placeholder warnings (guard strings in scripts) |
| Article quality | 21 files checked for ≥1000 words, ≥5 H2, FAQ, Action Checklist | **PASS** |
| Pillar coverage | 3 articles per pillar | **PASS** (7 × 3) |
| Download file integrity | 39 files with byte-exact size match to seed manifest; no path traversal | **PASS** |
| Preview/cover resolution | every referenced `/previews/*`, `/images/*` exists | **PASS** |
| Cross-reference integrity | categories / tags / tool categories / tool slugs / comparison tool ids | **PASS** (0 broken refs) |
| Internal links in articles | all `kikonews.com/resources\|templates/*` links resolve to seeded resources | **PASS** (5 links, 4 fabricated fixed) |
| PHP bracket balance | lexical scan of 85 PHP files | **PASS** (0 errors) — note: cannot replace `php -l`, see §2.3 |
| View references / route names | 23 view targets, 134 defined routes | **PASS** |
| Secrets scan | regex over tracked text files | **PASS** — no keys/passwords; only `.env.example` placeholders and guard strings |
| Official URL reachability | HTTP probe of 42 official URLs | 31 × 200, 10 × 401/403 (bot protection), 9 × 000 (local proxy block); `last_verified_date` only for reachable |
| Shell syntax | `bash -n` on 5 scripts | **PASS** |

### 2.2 On server / live (after deployment)

| Test | Result |
| --- | --- |
| Real PHP lint, all app/config/database/routes/tests files | **PASS**, 0 errors (after fixing `User.php`, §2.3) |
| `composer install --no-dev` | **PASS**, 77 packages, Laravel 12.78.0; lock hash synced |
| `php artisan migrate --force` | **PASS**, 4 migrations, 24 tables |
| `php artisan db:seed --force --class=KikonewsSeeder` | **PASS** — 42 categories, 21 articles, 51 resources, 30 tools, 5 comparisons, 32 keywords; idempotent on repeats |
| Row counts (MySQL) | 21 articles / 51 resources / 30 tools / 42 categories / 1 admin user |
| `php artisan route:list --json` | **146 routes**, GET\|HEAD/POST/PUT/DELETE |
| `php artisan config:cache / route:cache / view:cache` | **PASS** |
| `scripts/health-check.sh` (17 paths, local resolve) | **17/17 PASS** incl. sitemap/robots/rss, 404 and `/go/` guard |
| `/api/v1/*` | 7 endpoints **200**; `/up` 200 |
| Admin login (CSRF + real credentials) | POST `/admin/login` → 302, `/admin` → 200, "Dashboard \| Kikonews Admin" |
| Download `/download/1` | 200, `Content-Disposition: attachment; filename=ai-video-prompt-pack.md`, `text/markdown`, 1168 bytes, nosniff |
| Static fallback | `/assets/site.css` and `/assets/site.js` → 200 (no Vite build required) |
| `sitemap.xml` | 200, 157 `<loc>` entries |
| `scripts/backup.sh` | **PASS** — `db-*.sql.gz` (116K) + `files-*.tar.gz` (16K) generated |
| Crontab | scheduler `* * * * * artisan schedule:run` + daily 03:30 backup; existing projects' cron lines preserved |
| Nginx | `nginx -t` OK, site `kikonews` enabled, `fastcgi_pass unix:/run/php/php8.3-fpm.sock` |
| Laravel log after final deploy | **0 errors** |
| Config-cache resilience | `php artisan config:clear` (removes config.php) → `GET /` still **200**, then `config:cache` restored |
| Public services untouched | dedicated `kikonews` MySQL database/user only; shared Redis with `kikonews:` prefix; other Nginx sites, gateway server blocks and cron entries intact |
| **Public HTTPS (via Cloudflare)** | **200** for `http://kikonews.com` and `https://kikonews.com`; a traceable `KIKO-PROBE-20261231` request appeared in `/var/log/nginx/kikonews-access.log` on this host, proving the origin |
| **HTTPS scheme correctness** | `canonical`, `og:url`, JSON-LD, `sitemap.xml` `<loc>` and `robots.txt` Sitemap all emit `https://kikonews.com` after the gateway started forwarding `X-Forwarded-Proto https` |
| Gateway coexistence | shared Docker gateway port 80 → `172.17.0.1:8080` → host Nginx → php8.3-fpm; `musemut.com`, `pixgoods.com`, `boostprt.com` still 200 |

### 2.3 Bugs found and fixed during real deployment

Static checks cannot catch runtime issues; the server run exposed and fixed:

1. `app/Models/User.php` had duplicate `use` statements and duplicate `casts()` keys → PHP fatal error on seed. Fixed; full `php -l` scan afterwards is clean.
2. Laravel 12's `$middleware->throttleApi()` needs a named `api` rate limiter; `/api/v1/*` returned 500 "Rate limiter [api] is not defined". Added `RateLimiter::for('api', ...)` in `AppServiceProvider`.
3. Skeleton `public/robots.txt` shadowed `FeedController::robots()`, so the sitemap directive was missing. Removed the static file; `robots.txt` now includes `Sitemap:`.
4. `composer.lock` content-hash did not match `composer.json` (warning on every install). Synced with `composer update --lock`.
5. FPM socket detection preferred the generic symlink; changed to pick the versioned `php8.3-fpm.sock` first.
6. `.env` was mode 600 `root:root`, so PHP-FPM (`www-data`) could only work while `bootstrap/cache/config.php` existed — a `config:clear` or `composer install` caused every page to 500 with "No application encryption key" / sqlite fallback. Fixed to `640 root:www-data`; verified by deleting the config cache and hitting `/` (200).
7. `first-deploy.sh` / `deploy.sh` ran `git reset --hard` on their own file, so bash continued reading a mutated file and silently skipped later steps. Both now re-exec from a stable `/tmp` copy (`KIKONEWS_BOOTSTRAP_COPY` / `KIKONEWS_DEPLOY_COPY` guard).
8. On the new host port 80 belongs to a shared Docker gateway whose config is a read-only bind mount. `sed -i` on the host file replaced the inode, so the container kept serving the old config and `kikonews.com` hit the catch-all `return 444` (curl `000`), even though the host file looked correct. Fixed by restarting the gateway container to re-mount, and by giving Kikonews its own gateway `server_name` block. Documented in README.
9. The gateway overwrote Cloudflare's `X-Forwarded-Proto` with `$scheme` (`http`), so sitemap / robots / og:url / JSON-LD produced `http://` URLs on a `https://` site. The dedicated Kikonews server block now forwards `X-Forwarded-Proto https`; all absolute URLs verified as `https://`.
10. `first-deploy.sh` installed only the scheduler cron; the daily backup cron is now installed idempotently by the same step.

### Content quality pass

Removed or rewrote unverifiable claims: fake "we tested N tools over X weeks" benchmarks, invented hardware specs and timings, a "47 free template sets" test claim, a DaVinci Resolve 18.6 plugin claim, "Tested & Verified" heading, and four links to non-existent Kikonews resources. Replaced with neutral "how to evaluate" guidance and links to real seeded resources. Added a 5-item Action Checklist to all 21 articles.

## 3. Security review highlights

- Credentials never written to git: `.env` (mode 640 `root:www-data` on the server, unreadable by other users), `*.log`, `/backups/`, `/vendor`, `/node_modules` ignored. Generated DB/admin passwords live in `/root/.kikonews-credentials` (mode 600); the SSH password and AI key were only ever passed via environment variables.
- Download delivery: published + `original_download` only, `realpath` containment under `resources/downloads`, nosniff header, hashed IP logging; Nginx denies direct file access.
- Redirect guard rejects internal hosts, private/loopback ranges and bare IPs; affiliate/external clicks logged separately.
- Forms: CSRF + honeypot + throttle; only salted IP hashes stored.
- `SecureHeaders` middleware: nosniff, X-Frame-Options, Referrer-Policy, Permissions-Policy, HSTS on HTTPS.
- No fabricated pricing, ratings, benchmarks, search volumes or affiliate relationships.

## 4. Remaining / not completed (honest status)

| Item | Blocker | How to finish |
| --- | --- | --- |
| Origin TLS certificate | **Not needed** — Cloudflare terminates browser TLS and proxies plain HTTP to this origin; public `https://kikonews.com` is live (200) | If the site is ever moved off Cloudflare, run `ENABLE_TLS=1 bash scripts/first-deploy.sh` (certbot --nginx) |
| DNS / Cloudflare origin | `kikonews.com` + `www` resolve to Cloudflare (104.21.6.179 / 172.67.135.23); the Cloudflare origin is `140.150.227.27`, verified by a traceable access-log entry | Keep the Cloudflare origin pointing at this host |
| Queue worker supervisor | no supervisor installed on this server; no queued jobs are currently dispatched | Optional; install supervisor + worker with the same `REDIS_PREFIX` when jobs are added |
| Vite production build | optional by design; no `package-lock.json` | Layout falls back to `public/assets/site.css` + `site.js`, both verified 200 |
| `php artisan test` | production install uses `--no-dev`, phpunit absent | Install dev dependencies in a staging checkout |
| GA4 / Search Console IDs, affiliate program approval | external accounts | Configure in admin settings; no IDs seeded |
| 9 official URLs re-check | local proxy blocked them | Re-probe from the server, then set `last_verified_date` |

**The site is live on the public HTTPS domain and passes all local checks.** The origin itself is HTTP (port 8080 behind the shared gateway), with Cloudflare terminating browser TLS — no origin certificate was issued. Everything in the original requirements is delivered and verified except the optional/operational items listed above.

## 5. Runbook

```bash
# First-time / re-run bootstrap (idempotent) — port 8080 because 80 is the shared gateway
cd /opt/kikonews
set -a; . /root/.kikonews-credentials; set +a
NGINX_HTTP_PORT=8080 bash scripts/first-deploy.sh

# Day-to-day deploy of latest main
DEPLOY_DIR=/opt/kikonews bash scripts/deploy.sh

# Verify from the origin (no DNS dependency)
RESOLVE=kikonews.com:80:127.0.0.1 BASE_URL=http://kikonews.com bash scripts/health-check.sh

# Verify the public HTTPS site
BASE_URL=https://kikonews.com bash scripts/health-check.sh

python3 scripts/python/verify_content.py
php artisan route:list | head -40
```

Rollback: `ROLLBACK_COMMIT=<sha> bash scripts/rollback.sh` (add `ROLLBACK_DB=1` only for a deliberate migration rollback); restore the latest `backups/db-*.sql.gz` from `scripts/backup.sh` if needed.

## 6. Known limitations

- No mail service is configured (newsletter/contact only store data); the newsletter box says so explicitly.
- AI content assistant is disabled by default (`AI_ENABLED=false`) and only used server-side from the admin quality-check action.
- Tool free-plan text is deliberately conservative ("check the official site for current limits"); no prices are published.
- Comparison pages are feature-positioning comparisons with sources, not hands-on benchmarks — stated on the page.
- `robots.txt` and `sitemap.xml` generate absolute URLs from the request scheme. Cloudflare terminates TLS and the gateway forwards `X-Forwarded-Proto https` (`trustProxies` enabled), so they emit `https://` URLs even though the origin connection is plain HTTP.
