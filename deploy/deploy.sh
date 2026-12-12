#!/usr/bin/env bash
# Runs on the server. Brings the server copy in line with GitHub:
# pulls the branch into ~/repositories/thegoldenmonths, then copies the
# tracked parts of wp-content into the live WordPress folder.
#
#   BRANCH=main bash ~/repositories/thegoldenmonths/deploy/deploy.sh
#
set -euo pipefail

REPO="${REPO:-$HOME/repositories/thegoldenmonths}"
SITE="${SITE:-$HOME/public_html/thegoldenmonths}"
BRANCH="${BRANCH:-$(cat "$REPO/.deploy-branch" 2>/dev/null || echo main)}"

cd "$REPO"
git fetch --quiet origin "$BRANCH"
git checkout --quiet -B "$BRANCH" "origin/$BRANCH"
git reset --quiet --hard "origin/$BRANCH"

mkdir -p "$SITE/wp-content/themes/goldenmonths"
rsync -a --delete --exclude '.git' "$REPO/wp-content/themes/goldenmonths/" "$SITE/wp-content/themes/goldenmonths/"

# Clear WordPress caches if WP-CLI is available (harmless if not).
if command -v wp >/dev/null 2>&1 && [ -f "$SITE/wp-config.php" ]; then
	wp --path="$SITE" cache flush --quiet 2>/dev/null || true
fi

echo "Deployed $(git rev-parse --short HEAD) from $BRANCH to $SITE"
