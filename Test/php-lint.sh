#!/bin/bash
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
fail=0
while IFS= read -r -d '' f; do
  if ! php -l "$f" >/dev/null; then
    echo "LINT_FAIL $f"
    fail=1
  else
    echo "LINT_OK ${f#$ROOT/}"
  fi
done < <(find "$ROOT" -name '*.php' -print0)
exit "$fail"
