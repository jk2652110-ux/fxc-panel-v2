# FXC Panel — Deployment

## Architecture

| Piece | Where |
|---|---|
| Panel (CodeIgniter 4, PHP 8.2 + Apache) | Render web service `fxc-panel` (Docker, singapore, free) |
| Key bot (`KeyGenerateBot/key.php`, Telegram webhook) | Same Render service, URL `/KeyGenerateBot/key.php` |
| Database | Neon PostgreSQL (converted from the original MySQL dump) |
| Source | GitHub `jk2652110-ux/fxc-panel` (`main`), auto-deploys to Render |

Public URL: **https://fxc-panel.onrender.com**

The panel was written for MySQL/mysqli. Instead of rewriting it, the image ships
no `mysqli` extension; `app/Compat/mysqli_pg.php` re-implements the small slice
of the mysqli API the panel uses on top of PDO/PostgreSQL and is loaded for
every request through `auto_prepend_file`. The panel's own code/UI is unchanged.

## Environment variables (set on Render, never committed)

| Key | Purpose |
|---|---|
| `CI_ENVIRONMENT` | `production` |
| `DATABASE_URL` | Neon PostgreSQL connection string |
| `APP_BASE_URL` | Public URL **with** trailing slash (`https://fxc-panel.onrender.com/`) |
| `TELEGRAM_BOT_TOKEN` | Bot the panel uses for OTP / notifications |
| `TELEGRAM_KEY_BOT_TOKEN` | Bot used by `KeyGenerateBot/key.php` |
| `TELEGRAM_WEBHOOK_SECRET` | Reserved (not yet enforced by the bot code) |
| `GROQ_API_KEYS` | Comma-separated Groq keys for the bot's AI replies |

## Telegram bot (key bot)

The key bot is hosted at `https://fxc-panel.onrender.com/KeyGenerateBot/key.php`
and its Telegram webhook is registered to that URL.

| Key | Purpose |
|---|---|
| `TELEGRAM_KEY_BOT_TOKEN` | Bot used by `KeyGenerateBot/key.php` ✅ set |
| `TELEGRAM_BOT_TOKEN` | Bot the panel uses for OTP / notifications (still a dead placeholder) |

To rotate or set the key bot token:

1. Create/recover a bot with **@BotFather** and copy its token.
2. On Render → **fxc-panel** → **Environment**, set `TELEGRAM_KEY_BOT_TOKEN`.
   Saving triggers an automatic redeploy.
3. Register the webhook:

   ```bash
   source ~/.fxc-deploy.env          # provides RENDER_KEY
   bash tools/set-webhook.sh
   ```

   Or pass the token directly:

   ```bash
   TELEGRAM_KEY_BOT_TOKEN='123456:ABC...' bash tools/set-webhook.sh https://fxc-panel.onrender.com
   ```

The `set-webhook.sh` helper sanity-checks the token against Telegram before
calling `setWebhook`, so it will refuse a revoked/invalid token.

## .so lib — GitHub-hosted download link

Render has no persistent disk, so `.so` libs are **not** stored or uploaded on
the panel server. Instead:

1. Upload your `.so` file to a GitHub repo (e.g. a release asset or raw file in
   a repo you control).
2. Get the raw download URL, e.g.:
   `https://github.com/<user>/<repo>/raw/main/libs/libbgmi.so`
3. Update the `lib` row in Neon so the panel shows that link:

   ```sql
   UPDATE "lib" SET
     name   = 'libbgmi.so',
     size   = '5.16 MB',
     path   = 'ONLINELIB/libbgmi.so',
     link   = 'https://github.com/<user>/<repo>/raw/main/libs/libbgmi.so',
     token  = NULL
   WHERE id = 1;
   ```

   The `link` column is what the panel displays as the lib's external URL.
   `path` can stay as `ONLINELIB/<name>.so` (it's cosmetic; no file is actually
   stored there on Render).

The panel UI (`/lib`) reads the `lib` row and displays name/size/path/link, so
no code change is needed — just update the DB row. The old "Upload Lib" form
still exists in the UI but file uploads won't persist on Render (ephemeral
filesystem); use the GitHub link instead.

## Neon DB cleanup

After any testing, keep production clean:
- `users` = 179, `keys_code` = 27, `lib_files` = 0 (table not used anymore).
- The `lib` row (id=1) holds the current lib metadata + GitHub link.

## Redeploying

Push to `main`; Render builds and deploys automatically. The build installs the
PHP extensions `pdo_pgsql pgsql mbstring intl zip curl opcache` (no mysqli).

## Local faithful test

```bash
source ~/.fxc-deploy.env
bash tools/serve-alpine.sh 8080        # Alpine php83, no mysqli -> exercises the shim
bash tools/e2e-test.sh http://127.0.0.1:8080
```

`tools/e2e-test.sh` logs in, walks every user/admin page, generates a key
(asserting the DB row), and posts to the bot webhook.

## Notes

- Free Render instances sleep after inactivity; the first request may take a
  while to wake up.
- `writable/` is ephemeral on Render, so sessions reset on redeploy/restart.
- The old MySQL credentials still present in the panel's `conn.php` files are
  inert — the shim ignores its connection arguments and uses `DATABASE_URL`.
- `getkey/img/logo.jpg` (the favicon referenced by the layout) was never part of
  the project; that one request returns 404. The UI is otherwise unaffected.
