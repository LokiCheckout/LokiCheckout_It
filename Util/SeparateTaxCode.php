<?php
declare(strict_types=1);

namespace LokiCheckout\It\Util;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Module\Manager as ModuleManager;
use Magento\Store\Model\ScopeInterface;

class SeparateTaxCode
{
    /**
     * Constructor
     *
     * @param ModuleManager $moduleManager
     * @param ScopeConfigInterface $scopeConfig
     */
    public function __construct(
        private readonly ModuleManager $moduleManager,
        private readonly ScopeConfigInterface $scopeConfig
    ) {
    }

    /**
     * Check whether Italian addresses have a separate tax code field from LokiCheckout_TaxCodeAttribute
     *
     * @param int|null $storeId
     * @return bool
     */
    public function isActive(?int $storeId = null): bool
    {
        if (false === $this->moduleManager->isEnabled('LokiCheckout_TaxCodeAttribute')) {
            return false;
        }

        $countries = $this->scopeConfig->getValue(
            'loki_checkout/tax_code/countries',
            ScopeInterface::SCOPE_STORE,
            $storeId
        );

        return is_string($countries) && in_array('IT', explode(',', $countries), true);
    }
}
