# LokiCheckout_It

<!-- badges.specs.start -->
<div class="github-specs-badges">

![Magento version](https://img.shields.io/badge/Magento-2.4.6%20%7C%202.4.9-orange)
![PHP version](https://img.shields.io/badge/PHP-8.2%E2%80%938.5-777BB4)
![License](https://img.shields.io/badge/License-OSL--3.0-blue)
![Latest Version](https://img.shields.io/packagist/v/loki-checkout/magento2-it)

</div>
<!-- badges.specs.end -->


**This optional Loki Checkout add-on adapts billing and shipping address forms for Italy. It adds Italian address labels and input masks, an `italy` variation of the default grid, and support for entering a Partita IVA or Codice Fiscale in the address VAT field.**

## Installation
Install this package via composer:
```bash
composer require loki-checkout/magento2-it
```

Next, enable this module:
```bash
bin/magento module:enable LokiCheckout_It
```

## Italian address and tax identifiers

The address layout and masks follow the selected country independently for shipping and billing. The Italian labels are translated when the store view uses `it_IT`.

Set **Number of Lines in a Street Address** (`customer/address/street_lines`) to `3` to show separate fields for street name, house number, and addition. The CAP mask keeps up to five digits; it does not verify that a CAP belongs to the city entered.

Enable **Show VAT Number** (`customer/address/taxvat_show`) to display the address VAT field. For Italy it accepts an 11-digit Partita IVA, with or without the `IT` prefix, or a 16-character Codice Fiscale, including omocodia variants. The add-on itself checks the format, not check digits or registration status.

For a mixed consumer/business checkout with `LokiCheckout_EuVat`, use an EU VAT version that supports mixed VAT and local tax identifiers. EU VAT `2.1.0` and earlier are not compatible with this setup. With a compatible version, a Codice Fiscale is stored unchanged and not sent to EU VAT services; a Partita IVA is stored with `IT` and follows the EU VAT add-on's configured validation rules.

Leave Magento's native automatic VAT group assignment (`customer/create_account/auto_group_assign`) disabled when using the VAT field for personal tax codes. Magento's native validation does not distinguish a Codice Fiscale from a business VAT number.

With `loki-checkout/magento2-tax-code-attribute` enabled and Italy among its countries, the Codice Fiscale has its own field. The VAT field is then labelled as VAT number and only accepts a newly entered Partita IVA; a Codice Fiscale saved earlier in that field stays accepted while unchanged.

The add-on does not generate Italian electronic invoices or collect SDI recipient codes or PEC addresses.

## Current status

<!-- badges.test.start -->
<div class="github-pipeline-badges">

![Static Tests](https://img.shields.io/github/actions/workflow/status/LokiCheckout/LokiCheckout_It/static-tests.yml?label=static-tests)
![Unit Tests](https://img.shields.io/github/actions/workflow/status/LokiCheckout/LokiCheckout_It/unit-tests.yml?label=unit-tests)
![Integration Tests](https://img.shields.io/github/actions/workflow/status/LokiCheckout/LokiCheckout_It/integration-tests.yml?label=integration-tests)
![Playwright](https://img.shields.io/github/actions/workflow/status/LokiCheckout/LokiCheckout_It/playwright.yml?label=playwright)
![DI Compilation](https://img.shields.io/github/actions/workflow/status/LokiCheckout/LokiCheckout_It/compile.yml?label=compile)

</div>
<!-- badges.test.end -->
