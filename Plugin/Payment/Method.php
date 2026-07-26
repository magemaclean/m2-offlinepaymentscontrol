<?php
declare(strict_types=1);

namespace MageMaclean\OfflinePaymentsControl\Plugin\Payment;

use MageMaclean\OfflinePaymentsControl\Helper\Data as Helper;
use Magento\Payment\Model\MethodInterface;

class Method
{
    public function __construct(
        private readonly Helper $helper
    ) {
    }

    public function afterCanUseInternal(MethodInterface $subject, bool $result): bool
    {
        return $result && $this->helper->getCanUseMethod(
            'adminhtml',
            (string) $subject->getCode(),
            $this->resolveStoreId($subject)
        );
    }

    public function afterCanUseCheckout(MethodInterface $subject, bool $result): bool
    {
        return $result && $this->helper->getCanUseMethod(
            'checkout',
            (string) $subject->getCode(),
            $this->resolveStoreId($subject)
        );
    }

    public function afterCanAuthorize(MethodInterface $subject, bool $result): bool
    {
        return $result && $this->helper->getInvoiceOption(
            'can_authorize',
            (string) $subject->getCode(),
            $this->resolveStoreId($subject)
        );
    }

    public function afterCanCapture(MethodInterface $subject, bool $result): bool
    {
        return $result && $this->helper->getInvoiceOption(
            'can_capture',
            (string) $subject->getCode(),
            $this->resolveStoreId($subject)
        );
    }

    public function afterCanCapturePartial(MethodInterface $subject, bool $result): bool
    {
        return $result && $this->helper->getInvoiceOption(
            'can_capture_partial',
            (string) $subject->getCode(),
            $this->resolveStoreId($subject)
        );
    }

    public function afterCanRefund(MethodInterface $subject, bool $result): bool
    {
        return $result && $this->helper->getInvoiceOption(
            'can_refund',
            (string) $subject->getCode(),
            $this->resolveStoreId($subject)
        );
    }

    public function afterCanRefundPartialPerInvoice(MethodInterface $subject, bool $result): bool
    {
        return $result && $this->helper->getInvoiceOption(
            'can_refund_partial',
            (string) $subject->getCode(),
            $this->resolveStoreId($subject)
        );
    }

    public function afterCanVoid(MethodInterface $subject, bool $result): bool
    {
        return $result && $this->helper->getInvoiceOption(
            'can_void',
            (string) $subject->getCode(),
            $this->resolveStoreId($subject)
        );
    }

    private function resolveStoreId(MethodInterface $subject): ?int
    {
        if (!method_exists($subject, 'getStore')) {
            return null;
        }

        $store = $subject->getStore();
        if ($store === null || $store === '') {
            return null;
        }

        return (int) $store;
    }
}
