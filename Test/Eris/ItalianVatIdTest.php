<?php
declare(strict_types=1);

namespace LokiCheckout\It\Test\Eris;

use Eris\Generators;
use Eris\TestTrait;
use Loki\Components\Component\ComponentInterface;
use LokiCheckout\Core\Util\Component\AddressStateProvider;
use LokiCheckout\Core\ViewModel\State\AddressStateInterface;
use LokiCheckout\It\Util\SeparateTaxCode;
use LokiCheckout\It\Validator\ItalianVatIdValidator;
use Magento\Framework\View\Element\AbstractBlock;
use PHPUnit\Framework\TestCase;

final class ItalianVatIdTest extends TestCase
{
    use TestTrait;

    public function testPartitaIvaAllowsFormattingButNotExtraOrMissingDigits(): void
    {
        $block = $this->createStub(AbstractBlock::class);
        $component = $this->createStub(ComponentInterface::class);
        $component->method('getBlock')->willReturn($block);
        $address = $this->createStub(AddressStateInterface::class);
        $address->method('get')->willReturn('IT');
        $provider = $this->createStub(AddressStateProvider::class);
        $provider->method('getAddressState')->willReturn($address);
        $validator = new ItalianVatIdValidator($provider, $this->createStub(SeparateTaxCode::class));

        $this->forAll(Generators::choose(0, 99999), Generators::choose(0, 999999))->then(
            function (int $first, int $last) use ($validator, $component): void {
                $number = sprintf('%05d%06d', $first, $last);
                self::assertTrue($validator->validate($number, $component));
                self::assertTrue($validator->validate('it ' . chunk_split($number, 3, ' '), $component));
                self::assertIsArray($validator->validate(substr($number, 1), $component));
                self::assertIsArray($validator->validate('IT' . $number . '0', $component));
            }
        );
    }
}
