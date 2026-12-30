#!/bin/sh
# Runs the browser tests locally: ./tests/browser.sh [pest options], e.g. ./tests/browser.sh --filter=demo
#
# lerd's PHP image is Alpine, which cannot run Playwright's Chromium, so the tests run in a Debian container that is
# removed afterwards. They use an in-memory SQLite database, so no other services are needed. The image is built the
# first time and again when the installed Playwright version changes.
set -e
cd "$(dirname "$0")/.."

version=$(node -p "require('./node_modules/playwright/package.json').version")
image="devjobs-browser-tests:$version"

if ! podman image exists "$image"; then
    context=$(mktemp -d)
    podman build -t "$image" -f - "$context" <<DOCKERFILE
FROM docker.io/library/php:8.5-cli
RUN apt-get update && apt-get install -y nodejs npm libzip-dev libicu-dev
RUN docker-php-ext-install sockets pcntl zip intl
RUN npx -y playwright@$version install --with-deps chromium
DOCKERFILE
    rmdir "$context"
fi

# The tests load the built assets
npm run build

exec podman run --rm --ipc=host -v "$PWD":"$PWD" -w "$PWD" "$image" php vendor/bin/pest --testsuite=Browser "$@"
