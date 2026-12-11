<?php declare(strict_types=1);

namespace LokiCheckout\It\Test\Integration\Validator;

use Loki\Components\Component\ComponentInterface;
use Loki\Components\Util\Controller\RepositoryDispatcher;
use LokiCheckout\Core\Test\Integration\LokiCheckoutTestCase;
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
final class ItalianVatIdComponentTest extends LokiCheckoutTestCase
{
    private const ERROR = 'Enter a valid VAT number';

    private const BLOCK_NAMES = [
        'loki-checkout.shipping.address.vat_id',
        'loki-checkout.billing.address.vat_id',
    ];

    #[ConfigFixture('customer/address/taxvat_show', 'opt', 'store', 'default')]
    public function testValidatorIsAppliedToBothVatIdComponents(): void
    {
        $this->setCountries('IT', 'IT');

        foreach (self::BLOCK_NAMES as $blockName) {
            $component = $this->getCheckoutComponent($blockName);
            $this->assertComponentValidators(['it_vat_id'], $component);
            $this->assertComponentValidationCases($component, [
                ['', true, []],
                ['12345678901', true, []],
                ['IT12345678901', true, []],
                ['it12345678901', true, []],
                ['IT 123 456 789 01', true, []],
                ['RSSMRA85T10A562S', true, []],
                ['rssmra85t10a562s', true, []],
                ['RSSMRA85T10A5S2S', true, []],
                ['1234567890', false, [self::ERROR]],
                ['123456789012', false, [self::ERROR]],
                ['DE123456789', false, [self::ERROR]],
                ['RSSMRA85T10A562', false, [self::ERROR]],
                ['RSSMRA85Z10A562S', false, [self::ERROR]],
                ['<b>1</b>', false, [self::ERROR]],
            ]);
        }
    }

    #[ConfigFixture('customer/address/taxvat_show', 'opt', 'store', 'default')]
    public function testValidatorIgnoresOtherCountries(): void
    {
        $this->setCountries('NL', 'NL');

        foreach (self::BLOCK_NAMES as $blockName) {
            $component = $this->getCheckoutComponent($blockName);
            $this->assertComponentValidationCases($component, [
                ['NL123456789B01', true, []],
            ]);
        }
    }

    #[ConfigFixture('customer/address/taxvat_show', 'opt', 'store', 'default')]
    public function testInvalidVatIdIsNotSaved(): void
    {
        $this->setCountries('IT', 'IT');
        $component = $this->getCheckoutComponent(self::BLOCK_NAMES[0]);

        $this->postValue($component, '<b>1</b>');
        $this->assertNotSame('<b>1</b>', $this->getQuote()->getShippingAddress()->getVatId());
        $this->assertComponentHasError($component, self::ERROR);

        $component->getLocalMessageRegistry()->clearMessages();
        $this->postValue($component, 'IT12345678901');
        $this->assertSame('IT12345678901', $this->getQuote()->getShippingAddress()->getVatId());
    }

    private function setCountries(string $shippingCountryId, string $billingCountryId): void
    {
        $quote = $this->getCart();
        $quote->getShippingAddress()->setCountryId($shippingCountryId);
        $quote->getBillingAddress()->setCountryId($billingCountryId);
    }

    private function postValue(ComponentInterface $component, string $value): void
    {
        $this->setAsAjaxRequest();
        $repositoryDispatcher = $this->getObjectManager()->get(RepositoryDispatcher::class);
        $repositoryDispatcher->dispatch($component, $value);
    }
}
