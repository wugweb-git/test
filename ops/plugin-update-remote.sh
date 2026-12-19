#!/usr/bin/env bash
# Runs on the Hostinger server (sent over SSH by .github/workflows/plugin-update.yml).
#   MODE=inventory : lists every WordPress install under ~/domains and its plugins with updates. Changes nothing.
#   MODE=update    : for each site in SITES (in order): backs up wp-content/plugins, runs `wp plugin update --all`,
#                    then checks the site still answers as before. Stops at the first site that breaks.
# animalwrites.in (production) is never opened, listed or changed, whatever SITES says.
set -uo pipefail
MODE="${1:-inventory}"; shift || true
SITES="$*"
NEVER="animalwrites.in"
TS=$(date -u +%Y%m%d-%H%M)

roots_for() { # $1 = domain folder; prints WordPress roots in it
  local d="$HOME/domains/$1/public_html" r
  [ -f "$d/wp-config.php" ] && echo "$d"
  for r in "$d"/*/; do [ -f "$r/wp-config.php" ] && echo "${r%/}"; done
}
site_code() { curl -s -o /tmp/pu-body -m 30 -w '%{http_code}' -L --max-redirs 3 "$1" || echo 000; }
critical() { grep -qiE 'critical error|Fatal error|Parse error' /tmp/pu-body && echo yes || echo no; }

if [ "$MODE" = inventory ]; then
  echo "wp: $(wp --version 2>&1)"
  for d in "$HOME"/domains/*/; do
    dom=$(basename "$d")
    [ "$dom" = "$NEVER" ] && { echo "### $dom: skipped (never touched)"; continue; }
    for root in $(roots_for "$dom"); do
      echo "### $dom  root=$root"
      cd "$root" || continue
      echo "core: $(wp core version 2>&1 | tail -1)  siteurl: $(wp option get siteurl 2>&1 | tail -1)"
      wp plugin list --fields=name,status,version,update,update_version --format=csv 2>&1 | grep -v '^Warning' | head -120
    done
  done
  exit 0
fi

[ "$MODE" = update ] || { echo "unknown mode $MODE"; exit 2; }
mkdir -p "$HOME/backups/plugin-updates"
for dom in $SITES; do
  [ "$dom" = "$NEVER" ] && { echo "### $dom: refused (never touched)"; continue; }
  for root in $(roots_for "$dom"); do
    echo; echo "################ $dom  root=$root"
    cd "$root" || { echo "RESULT $dom cannot-cd"; exit 1; }
    url=$(wp option get home 2>/dev/null | tail -1)
    b=$(site_code "$url"); bc=$(critical)
    echo "before: $url -> $b (critical text: $bc)"
    echo "--- plugins with updates (before)"
    wp plugin list --update=available --fields=name,status,version,update_version --format=csv 2>&1 | grep -v '^Warning'
    bk="$HOME/backups/plugin-updates/$dom-$(basename "$root")-$TS.tar.gz"
    tar czf "$bk" -C wp-content plugins && echo "backup: $bk ($(du -h "$bk" | cut -f1))" || { echo "RESULT $dom backup-failed (nothing updated)"; exit 1; }
    echo "--- updating"
    wp plugin update --all --format=csv 2>&1 | grep -v '^Warning: .*deprecated'
    upd=$?
    wp eval 'echo "php-ok\n";' 2>&1 | tail -1
    a=$(site_code "$url"); ac=$(critical)
    echo "after: $url -> $a (critical text: $ac)"
    echo "--- plugins still with updates (after)"
    wp plugin list --update=available --fields=name,version,update_version --format=csv 2>&1 | grep -v '^Warning'
    if { [ "$b" != "$a" ] && [ "${a:0:1}" != 2 ] && [ "${a:0:1}" != 3 ]; } || { [ "$bc" = no ] && [ "$ac" = yes ]; }; then
      echo "RESULT $dom BROKEN after update (was $b, now $a). Stopping; later sites not touched. Restore: tar xzf $bk -C $root/wp-content"
      exit 1
    fi
    echo "RESULT $dom ok (was $b, now $a, update exit $upd)"
  done
done
