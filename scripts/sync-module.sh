#!/usr/bin/env bash
# Sync this module into a local Magento tree for integration testing.
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
MAGENTO_ROOT="${MAGENTO_ROOT:-/var/www/magento2}"
TARGET="${MAGENTO_ROOT}/app/code/MageMaclean/OfflinePaymentsControl"

if [[ ! -x "${MAGENTO_ROOT}/bin/magento" ]]; then
  echo "Magento not found at ${MAGENTO_ROOT}. Set MAGENTO_ROOT." >&2
  exit 1
fi

mkdir -p "$(dirname "$TARGET")"
rm -rf "$TARGET"
cp -a "${ROOT}/." "$TARGET"

cd "$MAGENTO_ROOT"
php bin/magento module:enable MageMaclean_OfflinePaymentsControl
php bin/magento setup:upgrade --keep-generated
php bin/magento cache:flush

echo "Synced to ${TARGET}"
