#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")"
case "${1:-up}" in
  up) docker compose up -d --build --wait ;;
  test) docker compose --profile test run --rm tests ;;
  down) docker compose down ;;
  *) echo "Usage: $0 [up|test|down]" >&2; exit 2 ;;
esac
