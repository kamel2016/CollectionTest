#!/bin/sh
# Crée les deux archives à installer dans WordPress : dist/elysea-premium.zip et dist/elysea-core.zip
set -e
cd "$(dirname "$0")/.."
mkdir -p dist
rm -f dist/elysea-premium.zip dist/elysea-core.zip
(cd wp-content/themes && zip -qr ../../dist/elysea-premium.zip elysea-premium)
(cd wp-content/plugins && zip -qr ../../dist/elysea-core.zip elysea-core)
ls -lh dist
