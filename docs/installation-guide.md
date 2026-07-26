# Offline Payment Methods Control

## Installation guide

**Product version:** 2.0.0  
**Composer package:** `magemaclean/mage2-offlinepaymentscontrol`  
**Magento module:** `MageMaclean_OfflinePaymentsControl`

## Requirements

| Requirement | Version |
|-------------|---------|
| Magento Open Source / Adobe Commerce | 2.4.7+ |
| PHP | 8.1 – 8.5 |
| **MageMaclean Core** | `magemaclean/m2-core` ^1.0.5 |
| **Magento Offline Payments** | Enabled (core module) |

## Before you begin

**Back up** your website directory and database.

Install **MageMaclean Core** first if it is not already present.

## Install via Composer (recommended)

```bash
composer require magemaclean/mage2-offlinepaymentscontrol
php bin/magento setup:upgrade
php bin/magento module:enable MageMaclean_OfflinePaymentsControl
php bin/magento cache:flush
```

Production mode:

```bash
php bin/magento setup:di:compile
php bin/magento setup:static-content:deploy
```

Core installs automatically as a Composer dependency.

## Manual installation (Marketplace zip)

1. Download the extension zip from Adobe Commerce Marketplace or your MageMaclean account.
2. Extract and copy `app/code/MageMaclean/OfflinePaymentsControl` into your Magento root.
3. Ensure **MageMaclean Core** is installed.
4. Run:

```bash
php bin/magento setup:upgrade
php bin/magento module:enable MageMaclean_OfflinePaymentsControl
php bin/magento cache:flush
```

## Verify

```bash
php bin/magento module:status MageMaclean_OfflinePaymentsControl
```

Expected: `Module is enabled`.

Confirm configuration appears at **Stores → Configuration → MageMaclean → Offline Payments Control**.

## Support

support@magemaclean.com
