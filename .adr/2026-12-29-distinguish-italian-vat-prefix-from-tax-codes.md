# Distinguish the Italian VAT prefix from a tax code

- Date: 2026-12-29
- Status: Accepted

## Context

A Codice Fiscale can start with `IT`. Choosing the business VAT mask on those two letters blocks the remaining letters of the tax code.

## Decision

The dynamic mask in `view/frontend/templates/script/component-extender/it-vat-id-mask.phtml` chooses the prefixed Partita IVA mask only once a digit follows `IT`. The Italian server-side validator continues to check the full value.

## Consequences

Both kinds of identifiers can be entered in the same field, with or without the optional EU VAT add-on installed. Coexistence requires a EU VAT add-on version that supports mixed tax ID fields.
