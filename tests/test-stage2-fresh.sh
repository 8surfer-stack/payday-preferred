#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/../code/stage2"
# Each run gets a throwaway Compose project, unrelated to any existing app data.
export COMPOSE_PROJECT_NAME="payday-stage2-test-$(date +%s)-$$"
export STAGE2_PORT="${STAGE2_TEST_PORT:-18081}"
cleanup() { docker compose down --volumes --remove-orphans; }
trap cleanup EXIT
./setup.sh
./setup.sh test
