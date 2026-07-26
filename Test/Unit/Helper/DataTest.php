<?php
declare(strict_types=1);

namespace MageMaclean\OfflinePaymentsControl\Test\Unit\Helper;

use MageMaclean\OfflinePaymentsControl\Helper\Data;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\Helper\Context;
use Magento\OfflinePayments\Model\Banktransfer;
use Magento\OfflinePayments\Model\Cashondelivery;
use Magento\OfflinePayments\Model\Checkmo;
use Magento\OfflinePayments\Model\Purchaseorder;
use Magento\Store\Model\ScopeInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class DataTest extends TestCase
{
    #[DataProvider('canUseMethodProvider')]
    public function testGetCanUseMethod(string $configValue, string $code, bool $expected): void
    {
        $helper = $this->createHelper($configValue);
        self::assertSame($expected, $helper->getCanUseMethod('checkout', $code));
    }

    public static function canUseMethodProvider(): array
    {
        return [
            'empty config allows all' => ['', 'checkmo', true],
            'disabled method blocked' => ['checkmo,banktransfer', 'checkmo', false],
            'other method allowed' => ['checkmo,banktransfer', 'cashondelivery', true],
        ];
    }

    #[DataProvider('invoiceOptionProvider')]
    public function testGetInvoiceOption(string $configValue, string $code, bool $expected): void
    {
        $helper = $this->createHelperForInvoice('can_capture', $configValue);
        self::assertSame($expected, $helper->getInvoiceOption('can_capture', $code));
    }

    public static function invoiceOptionProvider(): array
    {
        return [
            'empty config enables all' => ['', 'checkmo', true],
            'selected method enabled' => ['checkmo', 'checkmo', true],
            'unselected method disabled' => ['checkmo', 'banktransfer', false],
        ];
    }

    public function testGetPaymentMethodOptionsReturnsOfflineMethods(): void
    {
        $banktransfer = $this->createConfiguredMock(Banktransfer::class, [
            'getTitle' => 'Bank Transfer Payment',
            'getCode' => 'banktransfer',
        ]);
        $cashondelivery = $this->createConfiguredMock(Cashondelivery::class, [
            'getTitle' => 'Cash On Delivery',
            'getCode' => 'cashondelivery',
        ]);
        $checkmo = $this->createConfiguredMock(Checkmo::class, [
            'getTitle' => 'Check / Money order',
            'getCode' => 'checkmo',
        ]);
        $purchaseorder = $this->createConfiguredMock(Purchaseorder::class, [
            'getTitle' => 'Purchase Order',
            'getCode' => 'purchaseorder',
        ]);

        $scopeConfig = $this->createMock(ScopeConfigInterface::class);
        $context = $this->createMock(Context::class);
        $context->method('getScopeConfig')->willReturn($scopeConfig);

        $helper = new Data(
            $context,
            $banktransfer,
            $cashondelivery,
            $checkmo,
            $purchaseorder
        );

        self::assertSame(
            [
                ['label' => 'Bank Transfer Payment', 'value' => 'banktransfer'],
                ['label' => 'Cash On Delivery', 'value' => 'cashondelivery'],
                ['label' => 'Check / Money order', 'value' => 'checkmo'],
                ['label' => 'Purchase Order', 'value' => 'purchaseorder'],
            ],
            $helper->getPaymentMethodOptions()
        );
    }

    private function createHelper(string $checkoutDisabled): Data
    {
        $scopeConfig = $this->createMock(ScopeConfigInterface::class);
        $scopeConfig->method('getValue')
            ->with(
                'offlinepaymentscontrol/checkout/methods_disabled',
                ScopeInterface::SCOPE_STORE,
                null
            )
            ->willReturn($checkoutDisabled);

        $context = $this->createMock(Context::class);
        $context->method('getScopeConfig')->willReturn($scopeConfig);

        return new Data(
            $context,
            $this->createMock(Banktransfer::class),
            $this->createMock(Cashondelivery::class),
            $this->createMock(Checkmo::class),
            $this->createMock(Purchaseorder::class)
        );
    }

    private function createHelperForInvoice(string $field, string $configValue): Data
    {
        $scopeConfig = $this->createMock(ScopeConfigInterface::class);
        $scopeConfig->method('getValue')
            ->with(
                'offlinepaymentscontrol/invoice/' . $field,
                ScopeInterface::SCOPE_STORE,
                null
            )
            ->willReturn($configValue);

        $context = $this->createMock(Context::class);
        $context->method('getScopeConfig')->willReturn($scopeConfig);

        return new Data(
            $context,
            $this->createMock(Banktransfer::class),
            $this->createMock(Cashondelivery::class),
            $this->createMock(Checkmo::class),
            $this->createMock(Purchaseorder::class)
        );
    }
}
