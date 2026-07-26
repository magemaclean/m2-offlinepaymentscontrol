# Offline Payment Methods Control

## User guide

**Product version:** 2.0.0  
**Magento module:** `MageMaclean_OfflinePaymentsControl`

## Overview

Magento ships four built-in offline payment methods: Check / Money Order, Bank Transfer, Cash On Delivery, and Purchase Order. Offline Payment Methods Control lets merchants hide specific methods on the storefront checkout, hide them when staff create orders in the Admin, and control which invoice actions (authorize, capture, refund, and so on) are available per method.

Configuration is website-scoped.

## Open configuration

**MageMaclean → Offline Payments Control → Configuration**

or

**Stores → Configuration → MageMaclean → Offline Payments Control**

## Frontend Checkout

| Field | Description |
|-------|-------------|
| **Disable Methods** | Select offline methods to hide on storefront checkout and multishipping checkout |

Leave empty to show all enabled Magento offline methods.

## Adminhtml Order

| Field | Description |
|-------|-------------|
| **Disable Methods** | Select offline methods to hide when creating orders in the Admin |

Use this when buyers should pay offline on the storefront but staff should not select certain methods during phone orders.

## Invoice Options

Each field is a multiselect of offline payment methods. Select the methods for which the corresponding invoice action should be **enabled**.

| Field | Magento action |
|-------|----------------|
| Enable Can Authorize | Invoice authorize |
| Enable Can Capture | Invoice capture |
| Enable Can Capture Partial | Partial capture |
| Enable Can Refund | Credit memo refund |
| Enable Can Refund Partial | Partial refund per invoice |
| Enable Can Void | Void invoice |

Leave a field empty to allow that action for all offline methods (subject to Magento core rules).

## Typical use cases

| Scenario | Configuration |
|----------|---------------|
| B2B site accepts purchase orders only in Admin | Disable **Purchase Order** under Frontend Checkout |
| Storefront COD only, no check payments | Disable **Check / Money order** under Frontend Checkout |
| Allow refunds on check payments only | Select **Check / Money order** under **Enable Can Refund** |

## Support

support@magemaclean.com
