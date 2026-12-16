#!/bin/bash
# Deploys this repository to seniorsteps.net. cPanel's Git Version Control runs it
# (through .cpanel.yml) after it pulls the branch into ~/repositories/senior-acadmy-website.
#
#   ~/seniorsteps-app              the Laravel app (vendor/, storage/ and .env live only here)
#   ~/public_html/seniorsteps      the site's document root; ~/seniorsteps-app/public links to it
#
# Never touched: .env, storage/, vendor/, public/index.php (it has the server's absolute
# paths), public/uploads/. Files deleted in git are not deleted on the server.
set -euo pipefail

REPO="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
APP="$HOME/seniorsteps-app"
DOCROOT="$HOME/public_html/seniorsteps"
BACKUPS="$HOME/backups/seniorsteps-app"
STAMP="$(date +%Y%m%d-%H%M%S)"

echo "== deploy $(git -C "$REPO" rev-parse --short HEAD) at $STAMP"

# PHP 8.3+ for artisan: the default php if it is new enough, otherwise CloudLinux's alt-php.
PHP=php
if ! php -r 'exit(PHP_VERSION_ID >= 80300 ? 0 : 1);' 2>/dev/null; then
    for p in /opt/alt/php83/usr/bin/php /opt/alt/php84/usr/bin/php /opt/cpanel/ea-php83/root/usr/bin/php; do
        if [ -x "$p" ]; then PHP="$p"; break; fi
    done
fi
echo "== php: $($PHP -r 'echo PHP_VERSION;')"

# 1. Back up the code as it is now (not vendor, logs or uploads, nor the applicants' ID cards and CVs).
mkdir -p "$BACKUPS"
tar -czf "$BACKUPS/before-$STAMP.tar.gz" -C "$HOME" \
    --exclude=seniorsteps-app/vendor --exclude=seniorsteps-app/storage/logs \
    --exclude=seniorsteps-app/storage/app/private/forms/scholarship \
    --exclude=public_html/seniorsteps/uploads seniorsteps-app public_html/seniorsteps
echo "== backup: $BACKUPS/before-$STAMP.tar.gz"

# 2. The app, everything but public/.
tar -C "$REPO" -cf - \
    --exclude=./.git --exclude=./.github --exclude=./.claude --exclude=./.cpanel.yml \
    --exclude=./.env --exclude=./storage --exclude=./vendor --exclude=./node_modules \
    --exclude=./bootstrap/cache --exclude=./tests --exclude=./docs --exclude=./tools --exclude=./marketing \
    --exclude=./deploy --exclude=./public . \
  | tar -C "$APP" -xf - --no-same-owner

# 3. public/ into the real document root (not through the symlink).
tar -C "$REPO/public" -cf - --exclude=./index.php --exclude=./uploads --exclude=./hot . \
  | tar -C "$DOCROOT" -xf - --no-same-owner

# 4. Database and caches.
cd "$APP"
$PHP artisan migrate --force
$PHP artisan optimize:clear
$PHP artisan optimize

echo "== done"
