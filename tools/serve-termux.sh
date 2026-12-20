#!/usr/bin/env bash
# Run the panel with Termux's own PHP (WITHOUT the mysqli shim) for a quick
# smoke test of the CodeIgniter UI. The panel's UI uses CodeIgniter's Postgre
# driver, so no mysqli is needed. The mysqli shim is only required by the key
# bot and the auxiliary apiserver/conn controllers — use tools/serve-alpine.sh
# for a fully faithful run.
#
# Usage:  source ~/.fxc-deploy.env ; tools/serve-termux.sh [port]
set -euo pipefail

PORT="${1:-8080}"
ROOT="$(cd "$(dirname "$0")/.." && pwd)"

if [ -z "${DATABASE_URL:-}" ] && [ -n "${NEON_URL:-}" ]; then
  DATABASE_URL="$(printf '%s' "$NEON_URL" | sed 's/[?&]channel_binding=require//')"
fi
export DATABASE_URL
export APP_BASE_URL="http://127.0.0.1:${PORT}/"
export TELEGRAM_KEY_BOT_TOKEN="${TELEGRAM_KEY_BOT_TOKEN:-dummy-token-for-tests}"

echo "Serving $ROOT on http://127.0.0.1:${PORT}/ via Termux php (no shim)"
# error_reporting matches php.ini-production (excludes E_DEPRECATED/E_STRICT) so
# framework deprecations on newer PHP are logged, not turned into 500s.
exec php -d display_errors=1 -d "error_reporting=E_ALL & ~E_DEPRECATED & ~E_STRICT" \
     -S "127.0.0.1:${PORT}" -t "$ROOT" "$ROOT/tools/router.php"
