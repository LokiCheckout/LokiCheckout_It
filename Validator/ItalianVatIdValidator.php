<?php declare(strict_types=1);

namespace LokiCheckout\It\Validator;

use Loki\Components\Component\ComponentInterface;
use Loki\Components\Validator\ValidatorInterface;
use LokiCheckout\Core\Util\Component\AddressStateProvider;

class ItalianVatIdValidator implements ValidatorInterface
{
    private const VAT_NUMBER_PATTERN = '/^(IT)?[0-9]{11}$/';

    private const TAX_CODE_PATTERN
        = '/^[A-Z]{6}[0-9LMNPQRSTUV]{2}[A-EHLMPRST][0-9LMNPQRSTUV]{2}[A-Z][0-9LMNPQRSTUV]{3}[A-Z]$/';

    /**
     * @param AddressStateProvider $addressStateProvider
     */
    public function __construct(
        private readonly AddressStateProvider $addressStateProvider
    ) {
    }

    /**
     * Validate an Italian VAT number or tax code for addresses in Italy
     *
     * @param mixed $value
     * @param ComponentInterface|null $component
     * @return bool|string[]
     */
    public function validate(mixed $value, ?ComponentInterface $component = null): bool|array
    {
        if (false === $component instanceof ComponentInterface) {
            return true;
        }

        if ($value === null || $value === '') {
            return true;
        }

        $countryId = (string)$this->addressStateProvider->getAddressState($component->getBlock())->get('country_id');
        if ($countryId !== 'IT') {
            return true;
        }

        if (false === is_string($value)) {
            return [$this->getErrorMessage()];
        }

        $vatId = strtoupper((string)preg_replace('/\s+/', '', $value));
        if ($vatId === '') {
            return true;
        }

        if (preg_match(self::VAT_NUMBER_PATTERN, $vatId) || preg_match(self::TAX_CODE_PATTERN, $vatId)) {
            return true;
        }

        return [$this->getErrorMessage()];
    }

    /**
     * Get the error message for an invalid VAT number or tax code
     *
     * @return string
     */
    private function getErrorMessage(): string
    {
        return (string)__('Enter a valid VAT number (IT12345678901) or tax code (RSSMRA85T10A562S)');
    }
}
