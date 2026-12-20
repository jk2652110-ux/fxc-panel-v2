# FXC Panel v2 — Deployment

## Architecture

| Piece | Where |
|---|---|
| Panel (CodeIgniter 4, PHP 8.2 + Apache) | Render web service `fxc-panel-v2` (Docker, singapore, free) |
| Key bot (`KeyGenerateBot/key.php`, Telegram webhook) | Same Render service, URL `/KeyGenerateBot/key.php` |
| Database | Neon PostgreSQL, project **PANEL-V2** (`morning-field-54932674`) |
| Source | GitHub `jk2652110-ux/fxc-panel-v2` (`main`, **public**), auto-deploys to Render |

Public URL: **https://fxc-panel-v2.onrender.com**
Render service ID: `srv-dcjliqt6e07s73de2980`
Neon org: `org-rough-moon-09999006` · region `aws-ap-southeast-1` · PG 18

This is a **separate** deployment from the original panel
(`fxc-panel` / `jk2652110-ux/fxc-panel`), with its own repository, Render
service and Neon database. Nothing is shared between the two.

The panel was written for MySQL/mysqli. Instead of rewriting it, the image ships
no `mysqli` extension; `app/Compat/mysqli_pg.php` re-implements the small slice
of the mysqli API the panel uses on top of PDO/PostgreSQL and is loaded for
every request through `auto_prepend_file`. The panel's own code/UI is unchanged.

Because the shim ignores its connection arguments, the old hard-coded MySQL
credentials scattered in `conn.php` / `db.php` are inert — they have been
replaced with `REMOVED_DB_USER` placeholders since this repository is public.

## Environment variables (set on Render, never committed)

| Key | Purpose |
|---|---|
| `CI_ENVIRONMENT` | `production` |
| `DATABASE_URL` | Neon PostgreSQL connection string |
| `APP_BASE_URL` | Public URL **with** trailing slash (`https://fxc-panel-v2.onrender.com/`) |
| `TELEGRAM_BOT_TOKEN` | Bot the panel uses for OTP / notifications |
| `TELEGRAM_KEY_BOT_TOKEN` | Bot used by `KeyGenerateBot/key.php` |
| `GROQ_API_KEYS` | Comma-separated Groq keys for the bot's AI replies (optional) |

`app/Config/App.php` reads `APP_BASE_URL` with `getenv()` in its constructor, so
the base URL comes from the environment rather than the hard-coded fallback.
That is what lets the same code serve any host without edits.

### DATABASE_URL parsing

`app/Config/Database.php` and `app/Compat/mysqli_pg.php` both build their
connection settings from `DATABASE_URL`. They call `parse_url()` and read the
query string separately — the database name comes from the path only.

Do not "clean up" the URL with a regex such as
`preg_replace('/[?&]channel_binding=require/', …)`: when `channel_binding` is
the *first* query parameter (which is what the Neon API returns), that leaves
`neondb&sslmode=require` behind as the database name and every query fails with
`database "neondb&sslmode=require" does not exist`.

## Access

- Panel: https://fxc-panel-v2.onrender.com/login
- Admin account in the seeded database: username `admin` (level 1, status 1,
  expires 2049). Its password was reset when this deployment was created —
  change it from the panel after first login.

The database was seeded from `db/schema.postgres.sql`, which is a full dump:
21 tables, 179 users, 27 keys, price config, and the `lib` row.

## Telegram bot (key bot)

Hosted at `https://fxc-panel-v2.onrender.com/KeyGenerateBot/key.php`, and its
webhook is registered to that URL. Bot: **@DAMPER_TOOL_bot**.

> Note: the webhook was moved here from the original `fxc-panel` service, since
> both deployments use the same `TELEGRAM_KEY_BOT_TOKEN`. Only one webhook per
> bot is possible. To move it back:
>
> ```bash
> TELEGRAM_KEY_BOT_TOKEN='…' bash tools/set-webhook.sh https://fxc-panel.onrender.com
> ```

To rotate the token: create/recover a bot with **@BotFather**, then set
`TELEGRAM_KEY_BOT_TOKEN` on Render → **fxc-panel-v2** → **Environment** (saving
redeploys), and re-run `tools/set-webhook.sh`.

## .so lib — GitHub-hosted download link

Render has no persistent disk, so `.so` libs are **not** stored on the panel
server. Upload the file to a GitHub repo and put the raw URL in the `lib` row:

```sql
UPDATE "lib" SET
  name   = 'libbgmi.so',
  size   = '5.16 MB',
  path   = 'ONLINELIB/libbgmi.so',
  link   = 'https://github.com/<user>/<repo>/raw/main/libs/libbgmi.so'
WHERE id = 1;
```

The panel UI (`/lib`) reads the `lib` row and displays name/size/path/link, so
no code change is needed. File uploads from the UI will not persist on Render
(ephemeral filesystem); use the GitHub link instead.

## Redeploying

Push to `main`; Render builds and deploys automatically. The build installs the
PHP extensions `pdo_pgsql pgsql mbstring intl zip curl opcache` (no mysqli).

```bash
git push origin main
```

> Environment variable changes on Render do **not** redeploy on their own — they
> only take effect on the next deploy. Change the vars, then push an empty
> commit (`git commit --allow-empty -m "redeploy" && git push`) or hit
> *Manual Deploy* in the dashboard.

## Local faithful test

```bash
bash tools/serve-alpine.sh 8080        # Alpine php83, no mysqli -> exercises the shim
bash tools/e2e-test.sh http://127.0.0.1:8080
```

`tools/e2e-test.sh` logs in, walks every user/admin page, generates a key
(asserting the DB row), and posts to the bot webhook.

## Notes

- Free Render instances sleep after inactivity; the first request may take a
  while to wake up.
- `writable/` is ephemeral on Render, so sessions reset on redeploy/restart.
- `getkey/img/logo.jpg` (the favicon referenced by the layout) was never part of
  the project; that one request returns 404. The UI is otherwise unaffected.
