#!/usr/bin/env bash
# Gives the module your team's name, so two teams' tools fit on one site.
# Run it once, before you install the module.
#
# Usage, in this folder: bash rename.sh <name>
#   <name>   Lowercase letters, numbers and underscores, such as chai_coders.
set -euo pipefail
cd "$(dirname "${BASH_SOURCE[0]}")"
new="${1:-}"
if [[ ! $new =~ ^[a-z][a-z0-9_]{2,29}$ ]]; then
  echo "Usage: bash rename.sh <name>, such as chai_coders (lowercase letters, numbers and underscores, 3 to 30 characters)." >&2
  exit 1
fi
if [[ ! -f team_tools.info.yml ]]; then
  echo "This module already has a new name, so nothing was changed." >&2
  exit 1
fi
find . -type f -not -path './.git/*' -not -name rename.sh | while IFS= read -r file; do
  if grep -q team_tools "$file"; then
    sed "s/team_tools/$new/g" "$file" > "$file.tmp" && cat "$file.tmp" > "$file" && rm "$file.tmp"
  fi
done
mv team_tools.info.yml "$new.info.yml"
mv recipe/config/eca.eca.team_tools_check_on_save.yml "recipe/config/eca.eca.${new}_check_on_save.yml"
echo "Renamed to $new. Put this folder in your site as web/modules/custom/$new."
