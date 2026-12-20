#!/usr/bin/env bash
# Register the Telegram webhook for the FXC key bot (panel v2).
#
# Usage:
#   source ~/.fxc-deploy-v2.env          # provides RENDER_KEY
#   bash tools/set-webhook.sh
#
#   # token passed directly:
#   TELEGRAM_KEY_BOT_TOKEN='123456:ABC...' bash tools/set-webhook.sh https://fxc-panel-v2.onrender.com
set -euo pipefail

SERVICE="${RENDER_SERVICE_ID:-$(curl -sS -H "Authorization: Bearer ${RENDER_KEY:-}" \
  "https://api.render.com/v1/services?limit=100" \
  | python3 -c "import sys,json;d=json.load(sys.stdin);print(next((s['service']['id'] for s in d if s['service']['name']=='fxc-panel-v2'),''))" 2>/dev/null || true)}"
BASE="${1:-${APP_BASE_URL:-https://fxc-panel-v2.onrender.com}}"
BASE="${BASE%/}"

TOKEN="${TELEGRAM_KEY_BOT_TOKEN:-}"
if [ -z "$TOKEN" ] && [ -n "${RENDER_KEY:-}" ] && [ -n "$SERVICE" ]; then
  echo "Fetching TELEGRAM_KEY_BOT_TOKEN from Render service $SERVICE ..."
  TOKEN="$(curl -sS -H "Authorization: Bearer $RENDER_KEY" \
    "https://api.render.com/v1/services/$SERVICE/env-vars?limit=50" \
    | python3 -c "import sys,json; d=json.load(sys.stdin); print(next((e['envVar']['value'] for e in d if e['envVar']['key']=='TELEGRAM_KEY_BOT_TOKEN'), ''))")"
fi

if [ -z "$TOKEN" ]; then
  echo "No token available. Set TELEGRAM_KEY_BOT_TOKEN or export RENDER_KEY." >&2
  exit 1
fi

ME="$(curl -sS "https://api.telegram.org/bot${TOKEN}/getMe")"
if ! printf '%s' "$ME" | grep -q '"ok":true'; then
  echo "Token rejected by Telegram: $ME" >&2
  exit 1
fi
echo "Token OK: $ME"

URL="${BASE}/KeyGenerateBot/key.php"
echo "Registering webhook -> ${URL}"
curl -sS "https://api.telegram.org/bot${TOKEN}/setWebhook" \
  --data-urlencode "url=${URL}" \
  --data-urlencode 'allowed_updates=["message","callback_query"]'
echo
curl -sS "https://api.telegram.org/bot${TOKEN}/getWebhookInfo"
echo
