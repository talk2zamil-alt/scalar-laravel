#!/bin/bash
# Cloudflare runs this before it shows a new version: "bash cloudflare.sh".
# It puts your real WhatsApp number in the pages. The number is only in Cloudflare,
# under Settings > Build > Build variables, as NEXT_PUBLIC_WHATSAPP_NUMBER.
set -e
cd "$(dirname "$0")/live"

if ! bash add-number.sh; then
  echo "In Cloudflare: Settings > Build > Variables and secrets. Nothing was published."
  exit 1
fi

if grep -rq 2340000000000 website --include='*.html'; then
  echo "The example number is still in a page. Nothing was published."
  exit 1
fi
