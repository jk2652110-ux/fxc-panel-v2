#!/usr/bin/env bash
# Run the panel with a *mysqli-free* PHP (Alpine's php83 inside proot-distro),
# exactly like the production Docker image, so the mysqli->PostgreSQL shim in
# app/Compat/mysqli_pg.php is exercised for real.
#
# Usage:  source ~/.fxc-deploy.env ; tools/serve-alpine.sh [port]
set -euo pipefail

PORT="${1:-8080}"
# Path of the project as seen *inside* the proot container:
PROJ="/data/data/com.termux/files/home/projects/fxc-panel"

if [ -z "${DATABASE_URL:-}" ] && [ -n "${NEON_URL:-}" ]; then
  DATABASE_URL="$(printf '%s' "$NEON_URL" | sed 's/[?&]channel_binding=require//')"
fi
export DATABASE_URL

echo "Serving $PROJ on http://127.0.0.1:${PORT}/ via Alpine php83 (no mysqli)"
exec proot-distro login alpine -- env \
  DATABASE_URL="$DATABASE_URL" \
  APP_BASE_URL="http://127.0.0.1:${PORT}/" \
  TELEGRAM_KEY_BOT_TOKEN="${TELEGRAM_KEY_BOT_TOKEN:-dummy-token-for-tests}" \
  GROQ_API_KEYS="${GROQ_API_KEYS:-}" \
  php83 -d auto_prepend_file="$PROJ/app/Compat/mysqli_pg.php" \
        -d display_errors=1 -d "error_reporting=E_ALL & ~E_DEPRECATED & ~E_STRICT" \
        -d sendmail_path=/bin/false \
        -S "127.0.0.1:${PORT}" -t "$PROJ" "$PROJ/tools/router.php"
