# Make the Italian VAT field VAT-only when a tax code field exists

- Date: 2027-01-02
- Status: Accepted

## Context
The Italian VAT field accepts a Partita IVA or a Codice Fiscale. With `LokiCheckout_TaxCodeAttribute` there is a dedicated tax code field, so the combined field is confusing. Addresses may already hold a Codice Fiscale in `vat_id`.

## Decision
When `LokiCheckout_TaxCodeAttribute` is enabled and configured for `IT`, label the field as VAT number, mask it accordingly and only accept a new Partita IVA. An unchanged stored Codice Fiscale stays accepted. The other module is detected at runtime; there is no hard dependency.

## Consequences
- Backward compatibility: none broken without the tax code module.
- Changed method signatures: `ItalianVatIdValidator::__construct()` takes an additional `LokiCheckout\It\Util\SeparateTaxCode`.
- Templates and layout: the mask extender gains `itVatOnlyMask`; an observer on `layout_generate_blocks_after` adjusts the VAT field block.
- Behavior: with the tax code module, a newly entered Codice Fiscale is rejected in the VAT field.

## Upgrade notes
Subclasses of the validator must pass the new constructor argument.
