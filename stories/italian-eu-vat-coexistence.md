---
status: complete
---

# Italian checkout with EU VAT validation

- **As a** merchant serving consumers and businesses in Italy,
- **I want to** accept Italian personal tax codes alongside business VAT numbers,
- **So that** consumers can check out without bypassing business VAT validation.

## Acceptance criteria

### when-saving-an-italian-personal-tax-code

- **Given** both add-ons are enabled and the shipping or billing country is Italy
- **When** a shopper enters a valid-format Codice Fiscale in that address's VAT field
- **Then** checkout saves it without adding a VAT country prefix
- **And** the EU VAT add-on does not submit it for online validation.

### when-saving-an-italian-business-vat-number

- **Given** both add-ons are enabled, the shipping or billing country is Italy, and EU VAT online validation is configured
- **When** a shopper enters a Partita IVA with or without the `IT` prefix
- **Then** checkout submits the business VAT number for EU VAT validation
- **And** a failed VAT validation prevents the number from being saved.

### when-saving-an-invalid-identifier

- **Given** both add-ons are enabled and the shipping or billing country is Italy
- **When** a shopper enters an identifier outside the accepted Italian VAT and tax code formats
- **Then** checkout rejects it rather than treating it as a valid personal tax code.

### when-saving-a-non-italian-eu-vat-number

- **Given** both add-ons are enabled and the shipping or billing country is another EU country
- **When** a shopper submits a business VAT number
- **Then** the EU VAT add-on applies its existing country format and validation rules.

### when-switching-away-from-italy-with-a-personal-tax-code

- **Given** an Italian address has a saved Codice Fiscale that starts with `IT`
- **When** the shopper changes that address to another EU country
- **Then** checkout does not rewrite the personal tax code as a foreign VAT number.

## Tests

- `LokiCheckout_EuVat/Test/Integration/ItalianVatCompatibilityTest.php` exercises both billing and shipping with both add-ons enabled. It stubs online validation and company lookup.
- `Test/Playwright/input-mask-test.spec.ts` exercises typing an `IT`-prefixed Partita IVA and a Codice Fiscale that starts with the same two letters.
