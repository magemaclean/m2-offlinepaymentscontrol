<?php
declare(strict_types=1);

namespace MageMaclean\OfflinePaymentsControl\Model\Config\Source\Payment;

use MageMaclean\OfflinePaymentsControl\Helper\Data as Helper;
use Magento\Framework\Data\OptionSourceInterface;

class Methods implements OptionSourceInterface
{
    public function __construct(
        private readonly Helper $helper
    ) {
    }

    /**
     * @return array<int, array{label: string, value: string}>
     */
    public function toOptionArray(): array
    {
        return $this->helper->getPaymentMethodOptions();
    }
}
