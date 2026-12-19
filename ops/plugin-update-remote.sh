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
# Sites whose must-use guard blocks WordPress's own update check (staging.animalwrites.in) get the newer version from
# wordpress.org directly, for these known wordpress.org plugins only (never the custom Kits plugins of the same names).
WPORG_ALLOW="ads-txt advanced-ads bit-social block-responsive auto-sizes fluent-crm fluentform image-prioritizer litespeed-cache optimization-detective seo-by-rank-math secure-custom-fields simple-history google-site-kit"
GUARDED="staging.animalwrites.in"
mkdir -p "$HOME/backups/plugin-updates" "$HOME/tmp/plugin-zips"
wporg_ver() { # slug -> "version download_link" from wordpress.org (outside WordPress)
  curl -s -m 30 "https://api.wordpress.org/plugins/info/1.2/?action=plugin_information&request%5Bslug%5D=$1" \
    | php -r '$j=json_decode(stream_get_contents(STDIN),true); if(!empty($j["version"])&&!empty($j["download_link"])) echo $j["version"]," ",$j["download_link"];'
}
for dom in $SITES; do
  [ "$dom" = "$NEVER" ] && { echo "### $dom: refused (never touched)"; continue; }
  for root in $(roots_for "$dom"); do
    echo; echo "################ $dom  root=$root"
    cd "$root" || { echo "RESULT $dom cannot-cd"; exit 1; }
    url=$(wp option get home 2>/dev/null | tail -1)
    # What would change
    todo=$(wp plugin list --update=available --field=name 2>/dev/null | tr '\n' ' ')
    direct=""
    if [ "$dom" = "$GUARDED" ]; then
      wp plugin list --fields=name,version --format=csv 2>&1 | grep -v '^Warning' | tail -n +2 | tr -d '\r' > /tmp/pu-list.csv
      while IFS=, read -r n v; do
        case " $WPORG_ALLOW " in *" $n "*) ;; *) continue;; esac
        read -r nv link <<<"$(wporg_ver "$n")"
        echo "check $n: installed $v, wordpress.org ${nv:-unknown}"
        [ -n "${nv:-}" ] && php -r 'exit(version_compare($argv[1],$argv[2],">")?0:1);' "$nv" "$v" && direct="$direct $n|$v|$nv|$link"
      done < /tmp/pu-list.csv
      echo "direct updates found:${direct:- none}"
    fi
    if [ -z "${todo// /}" ] && [ -z "$direct" ]; then echo "RESULT $dom up-to-date (nothing to update)"; continue; fi
    b=$(site_code "$url"); bc=$(critical)
    echo "before: $url -> $b (critical text: $bc)"
    echo "--- plugin versions before"; wp plugin list --fields=name,status,version,update_version --format=csv 2>/dev/null
    bk="$HOME/backups/plugin-updates/$dom-$(basename "$root")-$TS.tar.gz"
    tar czf "$bk" -C wp-content plugins && echo "backup: $bk ($(du -h "$bk" | cut -f1))" || { echo "RESULT $dom backup-failed (nothing updated)"; exit 1; }
    if [ -n "${todo// /}" ]; then echo "--- wp plugin update: $todo"; wp plugin update --all --format=csv 2>&1 | grep -v 'deprecated'; fi
    for item in $direct; do
      IFS='|' read -r n v nv link <<<"$item"
      z="$HOME/tmp/plugin-zips/$n.$nv.zip"
      echo "--- $n $v -> $nv (from wordpress.org)"
      curl -s -f -m 120 -o "$z" "$link" && wp plugin install "$z" --force 2>&1 | tail -2 || echo "FAILED $n"
      rm -f "$z"
    done
    wp eval 'echo "php-ok\n";' 2>&1 | tail -1
    a=$(site_code "$url"); ac=$(critical)
    echo "after: $url -> $a (critical text: $ac)"
    echo "--- plugin versions after"; wp plugin list --fields=name,status,version,update_version --format=csv 2>/dev/null
    if { [ "$b" != "$a" ] && [ "${a:0:1}" != 2 ] && [ "${a:0:1}" != 3 ]; } || { [ "$bc" = no ] && [ "$ac" = yes ]; }; then
      echo "RESULT $dom BROKEN after update (was $b, now $a). Putting the plugins back from the backup and stopping; later sites not touched."
      mv wp-content/plugins "wp-content/plugins.broken-$TS" && tar xzf "$bk" -C wp-content && echo "restored from $bk; broken copy kept at wp-content/plugins.broken-$TS"
      r=$(site_code "$url"); echo "after restore: $url -> $r"
      exit 1
    fi
    echo "RESULT $dom ok (was $b, now $a)"
  done
done
