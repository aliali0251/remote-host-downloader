#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
TMP_DIR="$(mktemp -d)"
PORT="${TEST_PORT:-18765}"
PHP_BIN="${PHP_BIN:-php}"
CURL_BIN="${CURL_BIN:-curl}"
SERVER_PID=""

cleanup() {
    if [[ -n "$SERVER_PID" ]]; then
        kill "$SERVER_PID" 2>/dev/null || true
        wait "$SERVER_PID" 2>/dev/null || true
    fi
    rm -rf "$TMP_DIR"
}
trap cleanup EXIT

cat > "$TMP_DIR/router.php" <<'PHP'
<?php
$_SERVER['HTTPS'] = 'on';
$_SERVER['SCRIPT_NAME'] = '/downloader.php';
require getenv('APP_ROOT') . '/downloader.php';
PHP

APP_ROOT="$ROOT_DIR" "$PHP_BIN" -S "127.0.0.1:$PORT" "$TMP_DIR/router.php" >"$TMP_DIR/server.log" 2>&1 &
SERVER_PID="$!"

ready=0
for _ in $(seq 1 30); do
    if "$CURL_BIN" -fsS "http://127.0.0.1:$PORT/downloader.php" -o /dev/null 2>/dev/null; then
        ready=1
        break
    fi
    sleep 1
done

if [[ "$ready" -ne 1 ]]; then
    cat "$TMP_DIR/server.log" >&2
    echo "FAIL: PHP test server did not start" >&2
    exit 1
fi

"$CURL_BIN" -fsS -D "$TMP_DIR/headers" -o "$TMP_DIR/body" "http://127.0.0.1:$PORT/downloader.php"
"$PHP_BIN" "$ROOT_DIR/tests/assert_security_headers.php" "$TMP_DIR/headers" "$TMP_DIR/body"
