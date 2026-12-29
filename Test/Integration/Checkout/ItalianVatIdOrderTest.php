<?php
declare(strict_types=1);

namespace LokiCheckout\It\Test\Integration\Checkout;

use Loki\Components\Util\Controller\RepositoryDispatcher;
use LokiCheckout\Core\Step\FinalStep;
use LokiCheckout\Core\Test\Integration\LokiCheckoutTestCase;
use Magento\Catalog\Test\Fixture\Product;
use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Checkout\Test\Fixture\SetBillingAddress;
use Magento\Checkout\Test\Fixture\SetDeliveryMethod;
use Magento\Checkout\Test\Fixture\SetGuestEmail;
use Magento\Checkout\Test\Fixture\SetPaymentMethod;
use Magento\Checkout\Test\Fixture\SetShippingAddress;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Quote\Model\Quote;
use Magento\Quote\Test\Fixture\AddProductToCart;
use Magento\Quote\Test\Fixture\GuestCart;
use Magento\TestFramework\Fixture\AppArea;
use Magento\TestFramework\Fixture\Config;
use Magento\TestFramework\Fixture\DataFixture;
use Magento\TestFramework\Fixture\DbIsolation;

final class ItalianVatIdOrderTest extends LokiCheckoutTestCase
{
    private const ADDRESS = [
        'country_id' => 'IT',
        'city' => 'Roma',
        'postcode' => '00100',
        'region_id' => null,
        'region' => 'Roma',
        'street' => ['Via Roma 1'],
    ];

    #[
        AppArea('frontend'),
        DbIsolation(true),
        Config('general/country/allow', 'IT', 'store', 'default'),
        Config('general/region/state_required', 'US', 'store', 'default'),
        Config('general/store_information/merchant_vat_number', '', 'store', 'default'),
        Config('customer/address/taxvat_show', 'opt', 'store', 'default'),
        Config('customer/create_account/auto_group_assign', '0', 'store', 'default'),
        Config('loki_checkout/fields/enable_same_as_billing', '0', 'store', 'default'),
        Config('carriers/flatrate/active', '1', 'store', 'default'),
        Config('payment/checkmo/active', '1', 'store', 'default'),
        Config('sales_email/order/enabled', '0', 'store', 'default'),
        DataFixture(Product::class, as: 'product'),
        DataFixture(GuestCart::class, as: 'cart'),
        DataFixture(AddProductToCart::class, ['cart_id' => '$cart.id$', 'product_id' => '$product.id$']),
        DataFixture(SetShippingAddress::class, ['cart_id' => '$cart.id$', 'address' => self::ADDRESS]),
        DataFixture(SetBillingAddress::class, ['cart_id' => '$cart.id$', 'address' => self::ADDRESS]),
        DataFixture(SetDeliveryMethod::class, ['cart_id' => '$cart.id$']),
        DataFixture(SetGuestEmail::class, ['cart_id' => '$cart.id$']),
        DataFixture(SetPaymentMethod::class, ['cart_id' => '$cart.id$', 'method' => 'checkmo']),
    ]
    public function testItalianIdentifiersPersistFromCheckoutFieldsToOrderAddresses(): void
    {
        $shippingVatId = 'IT12345678901';
        $billingTaxCode = 'RSSMRA85T10A562S';
        $cartId = (int)$this->getCart()->getId();
        $shipping = $this->getCheckoutComponent('loki-checkout.shipping.address.vat_id');
        $billing = $this->getCheckoutComponent('loki-checkout.billing.address.vat_id');
        $this->assertComponentValidators(['it_vat_id'], $shipping);
        $this->assertComponentValidators(['it_vat_id'], $billing);

        $this->setAsAjaxRequest();
        $objectManager = $this->getObjectManager();
        $dispatcher = $objectManager->get(RepositoryDispatcher::class);
        $dispatcher->dispatch($shipping, $shippingVatId);
        $dispatcher->dispatch($billing, $billingTaxCode);
        $dispatcher->postDispatch($shipping->getLayout(), []);

        $persistedQuote = $objectManager->create(CartRepositoryInterface::class)->getActive($cartId);
        self::assertInstanceOf(Quote::class, $persistedQuote);
        self::assertSame($shippingVatId, $persistedQuote->getShippingAddress()->getVatId());
        self::assertSame($billingTaxCode, $persistedQuote->getBillingAddress()->getVatId());

        self::assertTrue($objectManager->get(FinalStep::class)->submit(false));
        $order = $objectManager->get(CheckoutSession::class)->getLastRealOrder();
        self::assertGreaterThan(0, (int)$order->getEntityId());
        self::assertSame($shippingVatId, $order->getShippingAddress()?->getVatId());
        self::assertSame($billingTaxCode, $order->getBillingAddress()?->getVatId());
    }
}
