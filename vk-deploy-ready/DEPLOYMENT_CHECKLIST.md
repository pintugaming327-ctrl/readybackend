# Railway Deployment Checklist — NIC LMS (Laravel)

## 🔴 Security — Do This First, Regardless of Deployment

Your `.env.old.file` has real production secrets sitting in plain text:
- DB password
- `BHARAT_API_TOKEN`, `NAPIX_CLIENT_ID`, `NAPIX_CLIENT_SECRET`

**Action items:**
1. Rotate/change the DB password and all API tokens above.
2. Delete `.env.old.file`, `composer.json.backup`, `composer.lock.backup` from the
   repo (or at minimum make sure they're gitignored — done in the attached `.gitignore`).
3. Confirm these were never pushed to a public GitHub repo. If they were, treat
   them as compromised and rotate immediately.

## 🔴 Blocker #1 — `public/` folder is not tracked by git

Your original `.gitignore` had a bare `/public/` line, which excludes the
**entire** public folder — including `public/index.php`, Laravel's entry point.
Deploying from this git state means the app has no entry point and will not run.

**Fix:** Use the attached `.gitignore` (removed the `/public/` line, kept
`/public/hot` and `/public/storage` which are correctly generated/ignorable).

Run this to confirm `public/index.php` is now tracked:
```bash
git add public/
git status   # public/index.php should show as tracked/staged
```

## 🟡 Blocker #2 — Multi-container local setup vs. single Railway service

Your `docker-compose.yml` runs 7 services (nginx, mysql, php, php7-legacy,
phpmyadmin, redis, worker). Railway builds from your single `dockerfile`
(`php:8.1-apache`) as one service. You need to recreate the important pieces
as **separate Railway services**, all pointing at the same repo:

| docker-compose service | Railway equivalent |
|---|---|
| `database` (mariadb) | Railway MySQL plugin (one click, gives you `DB_HOST`/`DB_PASSWORD` etc. as variables) |
| `redis` | Railway Redis plugin (one click) — only needed for the "live users"/websocket feature in `app/Handlers/CustomHandler.php` |
| `php` (main app) | Your main Railway service, using `dockerfile` as-is |
| `worker` (queue) | A **second** Railway service, same repo/image, but with start command `php artisan queue:work` instead of `apache2-foreground` |
| `php7` (legacy SCORM) | Not portable to Railway as-is — old PHP 7.4 + old adodb. If old SCORM content isn't actively used, skip it for now. If it is, this needs its own separate small Railway service later. |
| `phpmyadmin`, `mailpit` | Dev-only tools, skip in production |

If you don't need the live-users/websocket feature right away, you can avoid
Redis entirely for launch: set `CACHE_DRIVER=file`, `QUEUE_CONNECTION=sync` (or
`database`), and leave broadcasting off. This gets you to a working deploy
faster; add Redis + the worker service later.

## 🟡 Blocker #3 — Environment variables

Nothing is hardcoded (good), but you must set every variable from
`.env.example` in Railway's dashboard (Variables tab) before first deploy,
including a fresh `APP_KEY` (`php artisan key:generate --show` locally, then
paste the output in) and `APP_DEBUG=false` for production.

## ✅ Already fine

- `composer.json` PHP version (`^8.1`) matches the `dockerfile` base image.
- Required PHP extensions (pdo_mysql, gd, zip, mysqli) are installed in the
  Dockerfile.
- Storage permissions for `www-data` are set correctly in the Dockerfile.
- `vendor/` isn't committed — Docker build installs it fresh, as it should.
- No real secrets found in git history itself.

## Suggested order of operations

1. Rotate the leaked credentials.
2. Apply the fixed `.gitignore`, commit `public/` properly, push.
3. Create a Railway project → add MySQL plugin → add your repo as a service
   using the Dockerfile.
4. Set all env vars in Railway (start with `CACHE_DRIVER=file`,
   `QUEUE_CONNECTION=sync` to skip Redis for now).
5. Deploy, run `php artisan migrate --force` (already wired into
   `railway.toml`'s start command).
6. Once the core app is live and working, add Redis + a second "worker"
   service if you need the live-users/websocket feature.
