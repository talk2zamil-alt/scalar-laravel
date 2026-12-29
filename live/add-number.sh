#!/bin/bash
# Netlify runs this. It puts your real WhatsApp number in the pages.
# The number is only in Netlify, as NEXT_PUBLIC_WHATSAPP_NUMBER.
set -e
number=$(printf '%s' "$NEXT_PUBLIC_WHATSAPP_NUMBER" | tr -cd '0-9')

if [[ ! "$number" =~ ^234[0-9]{10}$ || "$number" == 2340000000000 ]]; then
  echo "NEXT_PUBLIC_WHATSAPP_NUMBER is missing or wrong in Netlify. It must start with 234 and have 13 digits."
  exit 1
fi

find website -name '*.html' -exec sed -i "s/2340000000000/$number/g" {} +
echo "The WhatsApp number is in the pages."
