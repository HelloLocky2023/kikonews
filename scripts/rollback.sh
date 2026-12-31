#!/usr/bin/env bash
# Roll back Kikonews code (and optionally the last migration batch).
# Usage: rollback.sh                 # code only, to previous commit
#        ROLLBACK_COMMIT=<sha> bash rollback.sh
#        ROLLBACK_DB=1 bash rollback.sh   # ALSO runs migrate:rollback (destructive)
set -Eeuo pipefail
DEPLOY_DIR="${DEPLOY_DIR:-/opt/kikonews}"
PHP_BIN="${PHP_BIN:-php}"
cd "$DEPLOY_DIR" || exit 1
echo "[kikonews:rollback] current: $(git rev-parse --short HEAD)"

if [ -n "${ROLLBACK_DB:-}" ]; then
  echo "[kikonews:rollback] WARNING: rolling back the last migration batch"
  "$PHP_BIN" artisan down --retry=60 || true
  "$PHP_BIN" artisan migrate:rollback --force || { "$PHP_BIN" artisan up; echo "rollback failed" >&2; exit 1; }
fi

TARGET="${ROLLBACK_COMMIT:-HEAD~1}"
git reset --hard "$TARGET" || exit 1
env -u NODE_OPTIONS composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader || exit 1
"$PHP_BIN" artisan config:clear && "$PHP_BIN" artisan cache:clear
"$PHP_BIN" artisan config:cache && "$PHP_BIN" artisan route:cache && "$PHP_BIN" artisan view:cache
"$PHP_BIN" artisan up 2>/dev/null || true
echo "[kikonews:rollback] now at: $(git rev-parse --short HEAD)"
echo "[kikonews:rollback] restore a DB dump with backup.sh's output if needed"
