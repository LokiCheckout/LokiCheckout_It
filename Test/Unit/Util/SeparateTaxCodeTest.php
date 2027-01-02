<?php
declare(strict_types=1);

namespace LokiCheckout\It\Test\Unit\Util;

use LokiCheckout\It\Util\SeparateTaxCode;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Module\Manager as ModuleManager;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class SeparateTaxCodeTest extends TestCase
{
    #[DataProvider('stateProvider')]
    public function testIsActive(bool $enabled, ?string $countries, bool $expected): void
    {
        $moduleManager = $this->createMock(ModuleManager::class);
        $moduleManager->method('isEnabled')->willReturn($enabled);
        $scopeConfig = $this->createMock(ScopeConfigInterface::class);
        $scopeConfig->method('getValue')->willReturn($countries);

        $this->assertSame($expected, (new SeparateTaxCode($moduleManager, $scopeConfig))->isActive());
    }

    /**
     * @return array<string, array{bool, string|null, bool}>
     */
    public static function stateProvider(): array
    {
        return [
            'enabled with Italy' => [true, 'ES,IT', true],
            'enabled without Italy' => [true, 'ES', false],
            'enabled without countries' => [true, null, false],
            'disabled' => [false, 'IT', false],
        ];
    }
}
