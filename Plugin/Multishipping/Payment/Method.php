<?php
declare(strict_types=1);

namespace MageMaclean\OfflinePaymentsControl\Plugin\Multishipping\Payment;

use MageMaclean\OfflinePaymentsControl\Helper\Data as Helper;
use Magento\Store\Model\StoreManagerInterface;

class Method
{
    public function __construct(
        private readonly Helper $helper,
        private readonly StoreManagerInterface $storeManager
    ) {
    }

    public function aroundIsSatisfiedBy($subject, callable $proceed, ...$args): bool
    {
        $paymentMethodCode = (string) ($args[0] ?? '');
        $storeId = (int) $this->storeManager->getStore()->getId();

        if (!$this->helper->getCanUseMethod('checkout', $paymentMethodCode, $storeId)) {
            return false;
        }

        return (bool) $proceed(...$args);
    }
}
