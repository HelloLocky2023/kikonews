#!/usr/bin/env bash
# Kikonews first-time server bootstrap. No credentials are stored in this file or in git.
#
# Run as root on the server, with secrets passed as environment variables:
#   DB_PASSWORD='...' ADMIN_EMAIL='you@example.com' ADMIN_PASSWORD='...' \
#     bash scripts/first-deploy.sh
#
# Optional: MYSQL_ROOT_PASSWORD (empty = try local socket/root without password),
#   DEPLOY_DIR, REPO_URL, BRANCH, PHP_BIN, DB_NAME, DB_USER, DB_HOST, DB_PORT,
#   SITE_DOMAIN, NGINX_SITE (default: kikonews), NGINX_HTTP_PORT (default: 80),
#   SKIP_NGINX=1, SKIP_CRON=1, ENABLE_TLS=1 (certbot after DNS resolves).
# If port 80 is owned by a shared reverse proxy/gateway, set NGINX_HTTP_PORT
# to the host nginx port (e.g. 8080) and add the domain to that gateway's
# server_name list; the site then works without touching other projects' servers.
#
# Safe to re-run: it never drops a database, never resets an existing .env,
# and the seeder is idempotent (updateOrCreate).
set -Eeuo pipefail

# Step 1 runs `git reset --hard`, which replaces this very file on disk while
# bash is still reading it. Run from a stable /tmp copy so the logic is atomic.
if [ "${KIKONEWS_BOOTSTRAP_COPY:-}" != "1" ]; then
  SELF="$(cd "$(dirname "$0")" 2>/dev/null && pwd)/$(basename "$0")"
  if [ -f "$SELF" ]; then
    STABLE="/tmp/kikonews-first-deploy.$$.sh"
    cp "$SELF" "$STABLE"; chmod 700 "$STABLE"
    export KIKONEWS_BOOTSTRAP_COPY=1
    exec bash "$STABLE" "$@"
  fi
fi

DEPLOY_DIR="${DEPLOY_DIR:-/opt/kikonews}"
REPO_URL="${REPO_URL:-https://github.com/HelloLocky2023/kikonews.git}"
BRANCH="${BRANCH:-main}"
PHP_BIN="${PHP_BIN:-php}"
DB_NAME="${DB_NAME:-kikonews}"
DB_USER="${DB_USER:-kikonews}"
DB_HOST="${DB_HOST:-127.0.0.1}"
DB_PORT="${DB_PORT:-3306}"
SITE_DOMAIN="${SITE_DOMAIN:-kikonews.com}"
NGINX_SITE="${NGINX_SITE:-kikonews}"
NGINX_HTTP_PORT="${NGINX_HTTP_PORT:-80}"
DB_PASSWORD="${DB_PASSWORD:-}"
MYSQL_ROOT_PASSWORD="${MYSQL_ROOT_PASSWORD:-}"
ADMIN_EMAIL="${ADMIN_EMAIL:-}"
ADMIN_PASSWORD="${ADMIN_PASSWORD:-}"

log(){ printf '[kikonews:bootstrap] %s\n' "$*"; }
die(){ printf '[kikonews:bootstrap] ERROR: %s\n' "$*" >&2; exit 1; }
have(){ command -v "$1" >/dev/null 2>&1; }

log "preflight on $(hostname) — target $DEPLOY_DIR"

# 0. Runtime checks. Laravel 12 requires PHP >= 8.2; do not silently degrade.
have git || die "git not found"
have composer || die "composer 2 not found"
have "$PHP_BIN" || die "PHP binary not found: $PHP_BIN"
"$PHP_BIN" -r 'exit(PHP_VERSION_ID >= 80200 ? 0 : 1);' || die \
  "PHP >= 8.2 required (found $("$PHP_BIN" -r 'echo PHP_VERSION;')). Install PHP 8.2/8.3 FPM + pdo_mysql, mbstring, xml, fileinfo, redis, then re-run."
for ext in pdo_mysql mbstring xml fileinfo; do
  "$PHP_BIN" -m | grep -qi "^$ext$" || die "missing PHP extension: $ext"
done
have nginx || die "nginx not found"
have mysql || die "mysql client not found"
have redis-cli || log "warning: redis-cli not found; skipping redis ping"

# 1. Code.
if [ ! -d "$DEPLOY_DIR/.git" ]; then
  [ ! -e "$DEPLOY_DIR" ] || die "$DEPLOY_DIR exists but is not a git checkout; inspect it manually"
  git clone --depth=1 -b "$BRANCH" "$REPO_URL" "$DEPLOY_DIR" || die "git clone failed (network/proxy)"
else
  log "existing checkout found — fetching $BRANCH"
  git -C "$DEPLOY_DIR" fetch --depth=1 origin "$BRANCH" || die "git fetch failed"
  git -C "$DEPLOY_DIR" reset --hard "origin/$BRANCH" || die "git reset failed"
fi
cd "$DEPLOY_DIR"
export DB_PASSWORD DB_NAME DB_USER DB_HOST DB_PORT SITE_DOMAIN

# 2. .env — written once, never overwritten on re-runs.
if [ ! -f .env ]; then
  [ -n "$DB_PASSWORD" ] || die "DB_PASSWORD is required for a first run (export it, do not put it in a file in the repo)"
  cp .env.example .env
  export APP_KEY_VALUE="$("$PHP_BIN" -r 'echo "base64:".base64_encode(random_bytes(32));')"
  "$PHP_BIN" -r '
    $f = ".env"; $s = file_get_contents($f);
    $pw = getenv("DB_PASSWORD");
    if (preg_match("/[^A-Za-z0-9_.-]/", $pw)) {
        $pw = "\"".str_replace(["\\", "\"", "$"], ["\\\\", "\\\"", "\\$"], $pw)."\"";
    }
    $s = str_replace("APP_KEY=", "APP_KEY=".getenv("APP_KEY_VALUE"), $s);
    $s = str_replace("CHANGE_ME_DATABASE_PASSWORD", $pw, $s);
    $s = str_replace("DB_DATABASE=kikonews", "DB_DATABASE=".getenv("DB_NAME"), $s);
    $s = str_replace("DB_USERNAME=kikonews", "DB_USERNAME=".getenv("DB_USER"), $s);
    $s = str_replace("DB_HOST=127.0.0.1", "DB_HOST=".getenv("DB_HOST"), $s);
    $s = str_replace("DB_PORT=3306", "DB_PORT=".getenv("DB_PORT"), $s);
    $s = str_replace("APP_URL=https://kikonews.com", "APP_URL=https://".getenv("SITE_DOMAIN"), $s);
    file_put_contents($f, $s);
  ' || die "failed to render .env"
  log ".env created, APP_KEY generated"
else
  log "existing .env kept"
fi
grep -q '^APP_KEY=base64:' .env || die "APP_KEY is not set in .env"
if grep -q 'CHANGE_ME_DATABASE_PASSWORD' .env; then die ".env still has the placeholder database password"; fi

# 3. MySQL: dedicated database + user only. Never touches other databases.
if [ -n "$DB_PASSWORD" ]; then
  SQL="CREATE DATABASE IF NOT EXISTS \`$DB_NAME\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS '$DB_USER'@'localhost' IDENTIFIED BY '$DB_PASSWORD';
CREATE USER IF NOT EXISTS '$DB_USER'@'127.0.0.1' IDENTIFIED BY '$DB_PASSWORD';
ALTER USER '$DB_USER'@'localhost' IDENTIFIED BY '$DB_PASSWORD';
ALTER USER '$DB_USER'@'127.0.0.1' IDENTIFIED BY '$DB_PASSWORD';
GRANT ALL PRIVILEGES ON \`$DB_NAME\`.* TO '$DB_USER'@'localhost';
GRANT ALL PRIVILEGES ON \`$DB_NAME\`.* TO '$DB_USER'@'127.0.0.1';
FLUSH PRIVILEGES;"
  # Ubuntu ships root with auth_socket: use the local socket, not TCP (root@127.0.0.1 is denied).
  printf '%s\n' "$SQL" | MYSQL_PWD="$MYSQL_ROOT_PASSWORD" mysql -u root --batch \
    || die "mysql setup failed (set MYSQL_ROOT_PASSWORD if root requires a password)"
  log "database '$DB_NAME' and user '$DB_USER' ready"
fi
if have redis-cli; then redis-cli ping >/dev/null 2>&1 || die "redis not reachable on 127.0.0.1:6379"; fi

# 4. Dependencies.
env -u NODE_OPTIONS composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader \
  || die "composer install failed"

# 5. Migrate, seed, caches.
"$PHP_BIN" artisan migrate --force || die "migrate failed"
"$PHP_BIN" artisan db:seed --force --class="Database\\Seeders\\KikonewsSeeder" || die "seed failed"
[ -L public/storage ] || "$PHP_BIN" artisan storage:link 2>/dev/null || true
"$PHP_BIN" artisan config:clear && "$PHP_BIN" artisan cache:clear
"$PHP_BIN" artisan config:cache && "$PHP_BIN" artisan route:cache && "$PHP_BIN" artisan view:cache

# 6. Administrator (only when credentials are supplied).
if [ -n "$ADMIN_EMAIL" ] && [ -n "$ADMIN_PASSWORD" ]; then
  "$PHP_BIN" artisan kikonews:init-admin --email="$ADMIN_EMAIL" --password="$ADMIN_PASSWORD" \
    || die "admin creation failed"
  log "administrator ready: $ADMIN_EMAIL"
else
  log "no ADMIN_EMAIL/ADMIN_PASSWORD supplied — run: php artisan kikonews:init-admin --email=... --password=..."
fi

# 7. Permissions (never 777).
mkdir -p storage/framework/{cache,sessions,testing,views} storage/logs bootstrap/cache
chmod -R u+rwX,go+rX "$DEPLOY_DIR"
chgrp -R www-data storage bootstrap/cache 2>/dev/null || true
chmod -R g+rwX storage bootstrap/cache 2>/dev/null || true
# PHP-FPM runs as www-data: it must be able to read .env when the config cache
# is absent (after config:clear, package:discover, or a failed deploy).
chgrp www-data .env 2>/dev/null || true
chmod 640 .env

# 8. Nginx: pick the real FPM socket; use the HTTP bootstrap until a cert exists.
if [ "${SKIP_NGINX:-}" != "1" ]; then
  FPM_SOCKET="$(ls -1 /run/php/php[0-9]*-fpm.sock 2>/dev/null | sort -V | tail -1 || true)"
  [ -n "$FPM_SOCKET" ] || FPM_SOCKET="$(ls -1 /run/php/php-fpm.sock 2>/dev/null | tail -1 || true)"
  [ -n "$FPM_SOCKET" ] || die "no /run/php/php*-fpm.sock found; start php8.2-fpm (or set php-fpm socket path manually)"
  CERT="/etc/letsencrypt/live/$SITE_DOMAIN/fullchain.pem"
  if [ -f "$CERT" ]; then SRC="scripts/nginx-kikonews.conf"; else SRC="scripts/nginx-bootstrap.conf"; fi
  sed -e "s|unix:/run/php/php8.2-fpm.sock|unix:$FPM_SOCKET|" \
      -e "s|unix:__FPM_SOCKET__|unix:$FPM_SOCKET|" \
      -e "s|^    listen 80;|    listen $NGINX_HTTP_PORT;|" \
      -e "s|^    listen \[::\]:80;|    listen [::]:$NGINX_HTTP_PORT;|" \
      "$SRC" > "/etc/nginx/sites-available/$NGINX_SITE"
  ln -sfn "/etc/nginx/sites-available/$NGINX_SITE" "/etc/nginx/sites-enabled/$NGINX_SITE"
  nginx -t || die "nginx -t failed"
  systemctl reload nginx || die "nginx reload failed"
  log "nginx site '$NGINX_SITE' enabled on port $NGINX_HTTP_PORT with $FPM_SOCKET ($(basename "$SRC"))"
  if [ "${ENABLE_TLS:-}" = "1" ]; then
    have certbot || die "certbot not found (install python3-certbot-nginx)"
    certbot --nginx -d "$SITE_DOMAIN" -d "www.$SITE_DOMAIN" --non-interactive --agree-tos \
      -m "${CERTBOT_EMAIL:-$ADMIN_EMAIL}" --redirect || die "certbot failed (is DNS pointing at this server?)"
    # Switch to the TLS-enabled config now that the certificate exists.
    sed "s|unix:/run/php/php8.2-fpm.sock|unix:$FPM_SOCKET|" scripts/nginx-kikonews.conf \
      > "/etc/nginx/sites-available/$NGINX_SITE"
    nginx -t && systemctl reload nginx
  fi
fi

# 9. Scheduler + daily backup cron (idempotent).
if [ "${SKIP_CRON:-}" != "1" ] && have crontab; then
  CRON_LINE="* * * * * cd $DEPLOY_DIR && $PHP_BIN artisan schedule:run >> /dev/null 2>&1"
  BACKUP_LINE="30 3 * * * cd $DEPLOY_DIR && DEPLOY_DIR=$DEPLOY_DIR bash scripts/backup.sh >> /dev/null 2>&1"
  ( crontab -l 2>/dev/null | grep -vF "artisan schedule:run" | grep -vF "scripts/backup.sh" ; \
    printf '%s\n%s\n' "$CRON_LINE" "$BACKUP_LINE" ) | crontab - \
    || log "warning: could not install crontab entries"
  log "scheduler + daily backup cron installed"
fi

# 10. Local smoke test (DNS/TLS may not be ready yet, so resolve locally).
if have curl; then
  for p in / /sitemap.xml /robots.txt; do
    CODE="$(curl -sS -o /dev/null -m 15 -w '%{http_code}' --resolve "$SITE_DOMAIN:$NGINX_HTTP_PORT:127.0.0.1" "http://$SITE_DOMAIN:$NGINX_HTTP_PORT$p" || true)"
    log "probe http://$SITE_DOMAIN:$NGINX_HTTP_PORT$p -> ${CODE:-000}"
  done
fi

log "bootstrap complete — commit $(git rev-parse --short HEAD)"
log "next: point DNS A record at this server, then ENABLE_TLS=1 bash scripts/first-deploy.sh (or run certbot), and finally BASE_URL=https://$SITE_DOMAIN bash scripts/health-check.sh"
