#!/usr/bin/env bash
# End-to-end smoke test for the FXC panel + key bot.
#
# Assumes the panel is already running (see tools/serve-alpine.sh) and that
# NEON_URL (or DATABASE_URL) is exported for the database assertions.
#
# Usage:  source ~/.fxc-deploy.env ; tools/e2e-test.sh [base-url]
set -uo pipefail

BASE="${1:-http://127.0.0.1:8080}"
export TMPDIR="${TMPDIR:-$HOME/.cache}"
mkdir -p "$TMPDIR"
JAR="$(mktemp)"
BODY="$(mktemp)"
HDR="$(mktemp)"

DBURL="${DATABASE_URL:-${NEON_URL:-}}"
DBURL="$(printf '%s' "$DBURL" | sed 's/[?&]channel_binding=require//')"

PASS=0
FAIL=0
declare -a FAILURES=()

ok()   { PASS=$((PASS+1)); printf '  \033[32mPASS\033[0m %s\n' "$1"; }
bad()  { FAIL=$((FAIL+1)); FAILURES+=("$1"); printf '  \033[31mFAIL\033[0m %s  (%s)\n' "$1" "$2"; }

# expect_code NAME "EXPECTED[|ALT...]" ACTUAL
expect_code() {
  case "|$2|" in
    *"|$3|"*) ok "$1 (HTTP $3)" ;;
    *)        bad "$1" "expected HTTP $2, got $3" ;;
  esac
}

get()  { curl -sS --max-time 30 -b "$JAR" -c "$JAR" -D "$HDR" -o "$BODY" -w '%{http_code}' "$BASE$1"; }
post() { local p="$1"; shift; curl -sS --max-time 30 -b "$JAR" -c "$JAR" -D "$HDR" -o "$BODY" -w '%{http_code}' -X POST "$@" "$BASE$p"; }

csrf() { grep -oE 'name="csrf_test_name" value="[^"]+"' "$BODY" 2>/dev/null | head -1 | sed -E 's/.*value="([^"]+)".*/\1/'; }
location() { grep -iE '^location:' "$HDR" | tail -1 | tr -d '\r' | awk '{print $2}'; }
contains() { grep -qiF "$2" "$BODY"; }

psql_scalar() {
  PGPASSWORD="$(printf '%s' "$DBURL" | sed -E 's#.*://[^:]+:([^@]+)@.*#\1#')" \
    psql "$DBURL" -t -A -c "$1" 2>/dev/null
}

login() { # username password
  get / >/dev/null
  local t; t="$(csrf)"
  post /login --data-urlencode "username=$1" --data-urlencode "password=$2" \
       --data-urlencode "csrf_test_name=$t" --data "stay_log=yes" \
       --data "device_id=e2e-test-device"
}

echo "=== FXC panel E2E against $BASE ==="

# ---------------------------------------------------------------- login page
code="$(get /)"
expect_code "GET / (login page)" 200 "$code"
TOKEN="$(csrf)"
if [ -n "$TOKEN" ]; then ok "login page exposes CSRF token"; else bad "login page exposes CSRF token" "no csrf_test_name found"; fi

# ---------------------------------------------------------------- user login
code="$(login zztestuser TestPass123)"
expect_code "POST /login (normal user)" "302|303" "$code"
loc="$(location)"
case "$loc" in *dashboard*) ok "login redirects to dashboard ($loc)";; *) bad "login redirects to dashboard" "location=$loc";; esac

# ---------------------------------------------------------------- user pages
# /balance needs level 1-2 and /license needs level 1 (Owner) — see admin loop.
for p in /dashboard /keys /keys/generate /price /settings /lib /device-reset; do
  code="$(get "$p")"
  expect_code "GET $p" 200 "$code"
done

# ---------------------------------------------------------------- key generation
get /keys/generate >/dev/null
TOKEN="$(csrf)"
BEFORE="$(psql_scalar "select count(*) from keys_code where registrator='zztestuser';")"
code="$(post /keys/generate --data "game=PUBG" --data "duration=24" --data "max_devices=1" --data-urlencode "csrf_test_name=$TOKEN")"
expect_code "POST /keys/generate" "302|303" "$code"
AFTER="$(psql_scalar "select count(*) from keys_code where registrator='zztestuser';")"
if [ -n "$AFTER" ] && [ "$AFTER" -gt "${BEFORE:-0}" ]; then
  ok "key was created in DB (count $BEFORE -> $AFTER)"
else
  bad "key was created in DB" "count $BEFORE -> $AFTER"
fi
NEWKEY="$(psql_scalar "select user_key from keys_code where registrator='zztestuser' order by id_keys desc limit 1;")"
if [ -n "$NEWKEY" ]; then ok "generated key value: $NEWKEY"; else bad "generated key value" "empty"; fi

# ---------------------------------------------------------------- logout
code="$(get /logout)"
case "$code" in 302|303|307|200) ok "GET /logout (HTTP $code)";; *) bad "GET /logout" "HTTP $code";; esac

# ---------------------------------------------------------------- admin login
code="$(login zztestadmin TestPass123)"
expect_code "POST /login (admin)" "302|303" "$code"
for p in /dashboard /settings /admin/manage-users /admin/create-referral /account_approve /keys /balance /license; do
  code="$(get "$p")"
  expect_code "GET $p (admin)" 200 "$code"
done

# ---------------------------------------------------------------- key bot webhook
# A well-formed /start update: the bot should accept it (HTTP 200) even though
# the outbound Telegram call will fail with the dummy token used in testing.
# Requires the mysqli->PostgreSQL shim, so it is skipped when SKIP_BOT=1
# (i.e. when serving with Termux php, which cannot load the shim).
if [ "${SKIP_BOT:-0}" = "1" ]; then
  echo "  (skipped) key bot webhook — SKIP_BOT=1"
else
  code="$(post /KeyGenerateBot/key.php -H 'Content-Type: application/json' \
    --data '{"update_id":1,"message":{"message_id":1,"date":1,"text":"/start","chat":{"id":424242,"type":"private"},"from":{"id":424242,"is_bot":false,"first_name":"E2E"}}}')"
  case "$code" in 200|204) ok "key bot webhook accepts /start (HTTP $code)";; *) bad "key bot webhook accepts /start" "HTTP $code";; esac
fi

# ---------------------------------------------------------------- summary
echo
echo "=== RESULT: $PASS passed, $FAIL failed ==="
if [ "$FAIL" -gt 0 ]; then
  printf 'Failed checks:\n'; printf '  - %s\n' "${FAILURES[@]}"
  exit 1
fi
exit 0
