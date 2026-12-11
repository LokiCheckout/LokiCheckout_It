# Validate the Italian VAT number or tax code on the server

- Date: 2026-12-11
- Status: Accepted

## Context
For Italian addresses, the `vat_id` field ("VAT number or tax code") was only constrained by the Alpine.js input mask `itVatIdMask` in the browser. A request that bypasses the mask could save any string (up to the generic field length limit) as the VAT ID of the quote address, unless another module (like `LokiCheckout_EuVat`) validated it.

## Decision
Add the validator `LokiCheckout\It\Validator\ItalianVatIdValidator`, registered as `it_vat_id` in the `Loki\Components\Validator\ValidatorRegistry` (`etc/di.xml`) and attached to the components `loki-checkout.shipping.address.vat_id` and `loki-checkout.billing.address.vat_id` (`etc/loki_components.xml`).

The validator only acts when the country of the address is `IT`. After removing whitespace and uppercasing, it accepts either an 11-digit VAT number (Partita IVA) with an optional `IT` prefix, or a 16-character tax code (Codice Fiscale), including the letter-for-digit (omocodia) variant. Other values are rejected with a translated error message. The check digit is not verified, matching the format-only approach of the client-side mask.

## Consequences
- Backward compatibility: none for code; invalid Italian VAT IDs that were previously accepted are now rejected.
- Configuration, DB schema, DI, events, API: new validator `it_vat_id` in the validator registry; no schema or config changes.
- Behavior: when `LokiCheckout_EuVat` is also installed, its own `vat_id` validators still run and may reject a tax code; this module does not change that.

## Upgrade notes
No action needed.
