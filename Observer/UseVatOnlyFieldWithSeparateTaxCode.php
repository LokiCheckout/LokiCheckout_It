<?php
declare(strict_types=1);

namespace LokiCheckout\It\Observer;

use LokiCheckout\It\Util\SeparateTaxCode;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\View\Element\AbstractBlock;
use Magento\Framework\View\LayoutInterface;

class UseVatOnlyFieldWithSeparateTaxCode implements ObserverInterface
{
    /**
     * Constructor
     *
     * @param SeparateTaxCode $separateTaxCode
     */
    public function __construct(
        private readonly SeparateTaxCode $separateTaxCode
    ) {
    }

    /**
     * Turn the Italian "VAT number or tax code" field into a VAT number field
     *
     * @param Observer $observer
     * @return void
     */
    public function execute(Observer $observer): void
    {
        $layout = $observer->getEvent()->getData('layout');
        if (false === $layout instanceof LayoutInterface) {
            return;
        }

        foreach (['shipping', 'billing'] as $type) {
            $block = $layout->getBlock('loki-checkout.' . $type . '.address.vat_id');
            if (false === $block instanceof AbstractBlock) {
                continue;
            }

            $attributes = $block->getData('field_attributes');
            if (false === is_array($attributes)
                || ($attributes['x-mask:dynamic'] ?? null) !== 'itVatIdMask'
                || false === $this->separateTaxCode->isActive()
            ) {
                continue;
            }

            $attributes['x-mask:dynamic'] = 'itVatOnlyMask';
            $block->setData('field_attributes', $attributes);
            $block->setData('field_label', __('VAT number'));
        }
    }
}
