<?php
declare(strict_types=1);

namespace MageMaclean\OfflinePaymentsControl\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\OfflinePayments\Model\Banktransfer;
use Magento\OfflinePayments\Model\Cashondelivery;
use Magento\OfflinePayments\Model\Checkmo;
use Magento\OfflinePayments\Model\Purchaseorder;
use Magento\Store\Model\ScopeInterface;

class Data extends AbstractHelper
{
    public function __construct(
        Context $context,
        private readonly Banktransfer $banktransfer,
        private readonly Cashondelivery $cashondelivery,
        private readonly Checkmo $checkmo,
        private readonly Purchaseorder $purchaseorder
    ) {
        parent::__construct($context);
    }

    public function getCanUseMethod(string $area, string $code, ?int $storeId = null): bool
    {
        $value = $this->scopeConfig->getValue(
            'offlinepaymentscontrol/' . $area . '/methods_disabled',
            ScopeInterface::SCOPE_STORE,
            $storeId
        );

        if (!$value) {
            return true;
        }

        $values = explode(',', (string) $value);
        return !in_array($code, $values, true);
    }

    public function getInvoiceOption(string $field, string $code, ?int $storeId = null): bool
    {
        $value = $this->scopeConfig->getValue(
            'offlinepaymentscontrol/invoice/' . $field,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );

        if (!$value) {
            return true;
        }

        $values = explode(',', (string) $value);
        return in_array($code, $values, true);
    }

    /**
     * @return array<int, array{label: string, value: string}>
     */
    public function getPaymentMethodOptions(): array
    {
        return [
            [
                'label' => (string) $this->banktransfer->getTitle(),
                'value' => (string) $this->banktransfer->getCode(),
            ],
            [
                'label' => (string) $this->cashondelivery->getTitle(),
                'value' => (string) $this->cashondelivery->getCode(),
            ],
            [
                'label' => (string) $this->checkmo->getTitle(),
                'value' => (string) $this->checkmo->getCode(),
            ],
            [
                'label' => (string) $this->purchaseorder->getTitle(),
                'value' => (string) $this->purchaseorder->getCode(),
            ],
        ];
    }
}
