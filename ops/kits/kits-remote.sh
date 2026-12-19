#!/usr/bin/env bash
# Runs on the Hostinger server, sent by .github/workflows/kits-deploy.yml. The zips are already in ~/tmp/kits-zips,
# unpacked copies in ~/tmp/kits-zips/unpacked/<plugin>.
#   compare SITES... : for each site, lists what differs between the built plugin and the installed one. Changes nothing.
#   deploy  SITES... : for each site in order: backs up the installed Kits plugins, installs the built zips over them
#                      (only plugins the site already has), checks the site, puts the backup back and stops if it broke.
# animalwrites.in (production) is never touched.
set -uo pipefail
MODE="$1"; shift; SITES="$*"
NEVER="animalwrites.in"; Z="$HOME/tmp/kits-zips"; TS=$(date -u +%Y%m%d-%H%M)
site_code() { curl -s -o /tmp/kd-body -m 30 -w '%{http_code}' -L --max-redirs 3 "$1" || echo 000; }
critical() { grep -qiE 'critical error|Fatal error|Parse error' /tmp/kd-body && echo yes || echo no; }
mkdir -p "$HOME/backups/plugin-updates"
for dom in $SITES; do
  [ "$dom" = "$NEVER" ] && { echo "### $dom refused"; continue; }
  root="$HOME/domains/$dom/public_html"; cd "$root" || { echo "RESULT $dom no-root"; exit 1; }
  echo; echo "################ $dom"
  have=""
  for zf in "$Z"/*.zip; do p=$(basename "$zf" .zip); [ -d "wp-content/plugins/$p" ] && have="$have $p"; done
  echo "Kits plugins installed here:$have"
  for p in $have; do
    old=$(wp plugin get "$p" --field=version 2>/dev/null); new=$(grep -m1 -E '^\s*\*?\s*Version:' "$Z/unpacked/$p/$p.php" | awk '{print $NF}')
    n=$(rsync -rcn --delete --itemize-changes "$Z/unpacked/$p/" "wp-content/plugins/$p/" | grep -c . )
    echo "$p: installed $old, built $new, files differing: $n"
    [ "$MODE" = compare ] && rsync -rcn --delete --itemize-changes "$Z/unpacked/$p/" "wp-content/plugins/$p/" | head -40
  done
  [ "$MODE" = compare ] && continue
  [ -n "$have" ] || { echo "RESULT $dom nothing to push"; continue; }
  url=$(wp option get home 2>/dev/null | tail -1); b=$(site_code "$url"); bc=$(critical)
  echo "before: $url -> $b (critical text: $bc)"
  bk="$HOME/backups/plugin-updates/kits-$dom-$TS.tar.gz"
  tar czf "$bk" -C wp-content/plugins $have && echo "backup: $bk" || { echo "RESULT $dom backup-failed (nothing changed)"; exit 1; }
  for p in $have; do wp plugin install "$Z/$p.zip" --force 2>&1 | tail -1; done
  wp eval 'echo "php-ok\n";' 2>&1 | tail -1
  a=$(site_code "$url"); ac=$(critical); echo "after: $url -> $a (critical text: $ac)"
  wp plugin list --fields=name,status,version --format=csv 2>/dev/null | grep -E "^($(echo $have | tr ' ' '|'))," 
  if { [ "$b" != "$a" ] && [ "${a:0:1}" != 2 ] && [ "${a:0:1}" != 3 ]; } || { [ "$bc" = no ] && [ "$ac" = yes ]; }; then
    echo "RESULT $dom BROKEN (was $b, now $a). Restoring the backup and stopping."
    for p in $have; do mv "wp-content/plugins/$p" "wp-content/plugins/$p.broken-$TS"; done
    tar xzf "$bk" -C wp-content/plugins && echo "restored; after restore: $(site_code "$url")"
    exit 1
  fi
  echo "RESULT $dom ok (was $b, now $a)"
done
