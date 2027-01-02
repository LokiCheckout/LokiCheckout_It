<?php
declare(strict_types=1);

namespace LokiCheckout\It\Test\Integration\TaxCode;

use LokiCheckout\Core\Test\Integration\LokiCheckoutTestCase;
use LokiCheckout\It\Observer\UseVatOnlyFieldWithSeparateTaxCode;
use LokiCheckout\It\Util\SeparateTaxCode;
use LokiCheckout\It\Validator\ItalianVatIdValidator;
use Magento\Framework\Event;
use Magento\Framework\Event\ConfigInterface as EventConfig;
use Magento\Framework\Event\Observer;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\LayoutFactory;
use Magento\Framework\View\LayoutInterface;
use Magento\Quote\Test\Fixture\GuestCart as GuestCartFixture;
use Magento\TestFramework\Fixture\AppArea;
use Magento\TestFramework\Fixture\Config as ConfigFixture;
use Magento\TestFramework\Fixture\DataFixture;
use Magento\TestFramework\Fixture\DbIsolation;

#[
    DbIsolation(true),
    AppArea('frontend'),
    DataFixture(GuestCartFixture::class, as: 'cart'),
]
final class SeparateTaxCodeTest extends LokiCheckoutTestCase
{
    private const BLOCK_NAME = 'loki-checkout.shipping.address.vat_id';

    #[ConfigFixture('customer/address/taxvat_show', 'opt', 'store', 'default')]
    public function testOnlyAVatNumberOrAnAlreadyStoredTaxCodeIsAccepted(): void
    {
        $address = $this->getCart()->getShippingAddress();
        $address->setCountryId('IT');
        $component = $this->getCheckoutComponent(self::BLOCK_NAME);
        $validator = $this->getObjectManager()->create(
            ItalianVatIdValidator::class,
            ['separateTaxCode' => $this->getSeparateTaxCode(true)]
        );
        $error = ['Enter a valid VAT number (IT12345678901)'];

        $this->assertTrue($validator->validate('IT12345678901', $component));
        $this->assertSame($error, array_map('strval', (array)$validator->validate('RSSMRA85T10A562S', $component)));

        $address->setVatId('RSSMRA85T10A562S');

        $this->assertTrue($validator->validate('rssmra85t10a562s', $component));
        $this->assertSame($error, array_map('strval', (array)$validator->validate('VRDLGU80A01H501U', $component)));
    }

    public function testFieldBecomesAVatNumberField(): void
    {
        $block = $this->applyObserver(true);

        $this->assertSame('VAT number', (string)$block->getData('field_label'));
        $this->assertSame(['x-mask:dynamic' => 'itVatOnlyMask'], $block->getData('field_attributes'));
    }

    public function testFieldIsUnchangedWithoutASeparateTaxCodeField(): void
    {
        $block = $this->applyObserver(false);

        $this->assertNull($block->getData('field_label'));
        $this->assertSame(['x-mask:dynamic' => 'itVatIdMask'], $block->getData('field_attributes'));
    }

    public function testObserverIsRegistered(): void
    {
        $observers = $this->getObjectManager()->get(EventConfig::class)->getObservers('layout_generate_blocks_after');

        $this->assertArrayHasKey('lokicheckout_it::usevatonlyfieldwithseparatetaxcode', array_change_key_case($observers));
    }

    private function applyObserver(bool $active): Template
    {
        /** @var LayoutInterface $layout */
        $layout = $this->getObjectManager()->get(LayoutFactory::class)->create();
        $block = $layout->createBlock(
            Template::class,
            self::BLOCK_NAME,
            ['data' => ['field_attributes' => ['x-mask:dynamic' => 'itVatIdMask']]]
        );
        $this->assertInstanceOf(Template::class, $block);

        $observer = $this->getObjectManager()->create(
            UseVatOnlyFieldWithSeparateTaxCode::class,
            ['separateTaxCode' => $this->getSeparateTaxCode($active)]
        );
        $observer->execute(new Observer(['event' => new Event(['layout' => $layout])]));

        return $block;
    }

    private function getSeparateTaxCode(bool $active): SeparateTaxCode
    {
        $separateTaxCode = $this->createMock(SeparateTaxCode::class);
        $separateTaxCode->method('isActive')->willReturn($active);

        return $separateTaxCode;
    }
}
