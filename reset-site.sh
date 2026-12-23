#!/usr/bin/env bash
# Puts your site's content and settings back to how setup left them. Your
# code stays.
#
# The demo project's own --reset keeps tables that modules added since setup,
# and then those modules can't be installed again. This removes them first.
# Not needed once this is fixed:
# https://git.drupalcode.org/project/demo/-/work_items/3631906
#
# Usage: bash reset-site.sh <site-folder> [<demo-folder>]
#   <demo-folder>   Default: demo, next to the site's folder.
set -euo pipefail
if [[ $# -lt 1 || ! -f $1/.demo-snapshot.sql ]]; then
  echo "Usage: bash reset-site.sh <site-folder> [<demo-folder>]. The site must be one that hackathons/setup.sh built." >&2
  exit 1
fi
site="$(cd "$1" && pwd)"
demo_dir="${2:-$site/../demo}"
if [[ ! -x $demo_dir/hackathons/setup.sh ]]; then
  echo "Can't find the demo project in $demo_dir. Give its folder as the second argument." >&2
  exit 1
fi
demo_dir="$(cd "$demo_dir" && pwd)"
cd "$site"
kept="$(sed -n 's/^CREATE TABLE `\([^`]*\)`.*/\1/p' .demo-snapshot.sql)"
if [[ -z $kept ]]; then
  echo "The site's snapshot lists no tables, so nothing was changed." >&2
  exit 1
fi
tables="$(ddev drush sql:query 'SHOW TABLES')"
extra=""
while IFS= read -r table; do
  [[ $table =~ ^[A-Za-z0-9_]+$ ]] || continue
  # The snapshot leaves out logins, and Drupal rebuilds caches.
  [[ $table == sessions || $table == cache* ]] && continue
  grep -qxF "$table" <<< "$kept" || extra+="${extra:+, }$table"
done <<< "$tables"
if [[ -n $extra ]]; then
  ddev drush sql:query "DROP TABLE $extra"
fi
"$demo_dir/hackathons/setup.sh" tool-api --reset "$site"
