#!/usr/bin/env bash
# Back up the database and user-generated files. Credentials come from .env only.
set -Eeuo pipefail
DEPLOY_DIR="${DEPLOY_DIR:-/opt/kikonews}"
BACKUP_DIR="${BACKUP_DIR:-/opt/kikonews/backups}"
KEEP_DAYS="${KEEP_DAYS:-14}"
TS="$(date -u +%Y%m%d%H%M%S)"
mkdir -p "$BACKUP_DIR"
cd "$DEPLOY_DIR"

# Read DB settings from the server .env without printing them.
get_env(){ grep -E "^$1=" .env 2>/dev/null | head -1 | cut -d= -f2- | sed 's/^"//;s/"$//'; }
DB_NAME="$(get_env DB_DATABASE)"; DB_USER="$(get_env DB_USERNAME)"; DB_PASS="$(get_env DB_PASSWORD)"
DB_HOST="$(get_env DB_HOST)"; DB_HOST="${DB_HOST:-127.0.0.1}"; DB_PORT="$(get_env DB_PORT)"; DB_PORT="${DB_PORT:-3306}"

if [ -n "$DB_NAME" ] && [ -n "$DB_USER" ] && command -v mysqldump >/dev/null; then
  MYSQL_PWD="$DB_PASS" mysqldump -h "$DB_HOST" -P "$DB_PORT" -u "$DB_USER" \
    --single-transaction --quick --no-tablespaces "$DB_NAME" \
    | gzip > "$BACKUP_DIR/db-$TS.sql.gz" || { echo "mysqldump failed" >&2; exit 1; }
  echo "[kikonews:backup] db-$TS.sql.gz"
else
  echo "[kikonews:backup] mysqldump unavailable or DB not configured; skipped DB dump" >&2
fi

tar -czf "$BACKUP_DIR/files-$TS.tar.gz" \
  --exclude='vendor' --exclude='node_modules' --exclude='.git' --exclude='backups' \
  resources/downloads public/previews public/images .env 2>/dev/null || true
echo "[kikonews:backup] files-$TS.tar.gz"
find "$BACKUP_DIR" -type f -mtime "+$KEEP_DAYS" -name '*.gz' -delete
echo "[kikonews:backup] complete at $TS"
