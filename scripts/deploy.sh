#!/usr/bin/env bash
# Kikonews deployment. No credentials are stored in this file.
# Required environment: DEPLOY_DIR, PHP_BIN (optional), REPO_URL (optional), BRANCH (optional)
set -Eeuo pipefail

# `git reset --hard` below replaces this file on disk; run from a stable copy.
if [ "${KIKONEWS_DEPLOY_COPY:-}" != "1" ]; then
  SELF="$(cd "$(dirname "$0")" 2>/dev/null && pwd)/$(basename "$0")"
  if [ -f "$SELF" ]; then
    STABLE="/tmp/kikonews-deploy.$$.sh"
    cp "$SELF" "$STABLE"; chmod 700 "$STABLE"
    export KIKONEWS_DEPLOY_COPY=1
    exec bash "$STABLE" "$@"
  fi
fi

DEPLOY_DIR="${DEPLOY_DIR:-/opt/kikonews}"
PHP_BIN="${PHP_BIN:-php}"
BRANCH="${BRANCH:-main}"
REPO_URL="${REPO_URL:-}"
KEEP_RELEASES=5
TS="$(date -u +%Y%m%d%H%M%S)"
LOG_PREFIX="[kikonews:deploy]"

log(){ printf '%s %s\n' "$LOG_PREFIX" "$*"; }
die(){ printf '%s ERROR: %s\n' "$LOG_PREFIX" "$*" >&2; exit 1; }

command -v git >/dev/null || die "git not found"
command -v composer >/dev/null || die "composer not found"
"$PHP_BIN" -r 'exit(PHP_VERSION_ID >= 80200 ? 0 : 1);' || die "PHP >= 8.2 required (composer.json requires ^8.2)"
[ -d "$DEPLOY_DIR" ] || die "deploy dir missing: $DEPLOY_DIR"

cd "$DEPLOY_DIR"
log "preflight: $DEPLOY_DIR on $(hostname), branch $BRANCH"

# 1. Always take a backup before touching anything.
if [ -f "$DEPLOY_DIR/scripts/backup.sh" ]; then
  DEPLOY_DIR="$DEPLOY_DIR" bash "$DEPLOY_DIR/scripts/backup.sh" || die "pre-deploy backup failed"
fi

# 2. Update working tree.
if [ -d .git ]; then
  if [ -n "$REPO_URL" ]; then git remote set-url origin "$REPO_URL"; fi
  git fetch --depth=1 origin "$BRANCH" || die "git fetch failed (check network/proxy)"
  git reset --hard "origin/$BRANCH" || die "git reset failed"
else
  die "no git repository at $DEPLOY_DIR; clone the repository first"
fi

# 3. Guard: never run without a real .env.
[ -f .env ] || die ".env missing — copy .env.example and fill real values on the server"
grep -q '^APP_KEY=base64:' .env || die "APP_KEY is not set"
grep -q 'CHANGE_ME_DATABASE_PASSWORD' .env && die ".env still contains a placeholder database password"

# 4. Dependencies.
env -u NODE_OPTIONS composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader || die "composer install failed"
# Vite build is optional: the layout falls back to public/assets/site.css + site.js
# when public/build/manifest.json is absent, so a failed npm build cannot break the site.
if command -v npm >/dev/null 2>&1 && [ -f package-lock.json ]; then
  env -u NODE_OPTIONS npm ci --no-audit --no-fund >/dev/null 2>&1 \
    && env -u NODE_OPTIONS npm run build >/dev/null 2>&1 \
    && log "vite assets built" \
    || log "npm build unavailable/skipped — using static fallback assets"
fi

# 5. Maintenance mode, migration, seeding, caches.
"$PHP_BIN" artisan down --retry=60 || true
"$PHP_BIN" artisan migrate --force || { "$PHP_BIN" artisan up; die "migrate failed"; }
"$PHP_BIN" artisan db:seed --force --class="Database\\Seeders\\KikonewsSeeder" || { "$PHP_BIN" artisan up; die "seed failed"; }
[ -L public/storage ] || "$PHP_BIN" artisan storage:link 2>/dev/null || true
"$PHP_BIN" artisan config:clear && "$PHP_BIN" artisan cache:clear
"$PHP_BIN" artisan config:cache && "$PHP_BIN" artisan route:cache && "$PHP_BIN" artisan view:cache
"$PHP_BIN" artisan queue:restart 2>/dev/null || true
"$PHP_BIN" artisan up

# 6. Permissions (never chmod 777).
chmod -R u+rwX,go+rX "$DEPLOY_DIR"
chgrp -R www-data storage bootstrap/cache 2>/dev/null || true
chmod -R g+rwX storage bootstrap/cache 2>/dev/null || true
chgrp www-data .env 2>/dev/null || true
chmod 640 .env

# 7. Verify.
if [ -f "$DEPLOY_DIR/scripts/health-check.sh" ]; then
  BASE_URL="${BASE_URL:-https://kikonews.com}" bash "$DEPLOY_DIR/scripts/health-check.sh" || die "health check failed"
fi
log "deploy $TS complete; commit $(git rev-parse --short HEAD)"
