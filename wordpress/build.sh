#!/bin/sh
# Makes wordpress/yanelle-studio.zip, the file you upload in WordPress > Plugins > Add New > Upload.
# Pictures, fonts and favicons come from the main site folder, so they are stored only once.
set -e
cd "$(dirname "$0")"
tmp=$(mktemp -d); trap 'rm -rf "$tmp"' EXIT
cp -r yanelle-studio "$tmp/"
cp -r ../assets ../fonts ../favicon.svg ../favicon.ico ../apple-touch-icon.png ../CREDITS.md "$tmp/yanelle-studio/"
rm -f yanelle-studio.zip
(cd "$tmp" && zip -qr plugin.zip yanelle-studio)
mv "$tmp/plugin.zip" yanelle-studio.zip
ls -lh yanelle-studio.zip
