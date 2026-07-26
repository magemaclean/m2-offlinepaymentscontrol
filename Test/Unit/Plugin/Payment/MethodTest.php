<?php
declare(strict_types=1);

namespace MageMaclean\OfflinePaymentsControl\Test\Unit\Plugin\Payment;

use MageMaclean\OfflinePaymentsControl\Helper\Data as Helper;
use MageMaclean\OfflinePaymentsControl\Plugin\Payment\Method;
use Magento\Payment\Model\MethodInterface;
use PHPUnit\Framework\TestCase;

class MethodTest extends TestCase
{
    public function testAfterCanUseCheckoutRespectsCoreResult(): void
    {
        $helper = $this->createMock(Helper::class);
        $helper->expects(self::never())->method('getCanUseMethod');

        $plugin = new Method($helper);
        $subject = $this->createConfiguredMock(MethodInterface::class, [
            'getCode' => 'checkmo',
            'getStore' => 1,
        ]);

        self::assertFalse($plugin->afterCanUseCheckout($subject, false));
    }

    public function testAfterCanUseCheckoutAppliesConfiguration(): void
    {
        $helper = $this->createMock(Helper::class);
        $helper->expects(self::once())
            ->method('getCanUseMethod')
            ->with('checkout', 'checkmo', 1)
            ->willReturn(false);

        $plugin = new Method($helper);
        $subject = $this->createConfiguredMock(MethodInterface::class, [
            'getCode' => 'checkmo',
            'getStore' => 1,
        ]);

        self::assertFalse($plugin->afterCanUseCheckout($subject, true));
    }

    public function testAfterCanRefundPartialPerInvoiceIsWired(): void
    {
        $helper = $this->createMock(Helper::class);
        $helper->expects(self::once())
            ->method('getInvoiceOption')
            ->with('can_refund_partial', 'checkmo', 1)
            ->willReturn(true);

        $plugin = new Method($helper);
        $subject = $this->createConfiguredMock(MethodInterface::class, [
            'getCode' => 'checkmo',
            'getStore' => 1,
        ]);

        self::assertTrue($plugin->afterCanRefundPartialPerInvoice($subject, true));
    }
}
