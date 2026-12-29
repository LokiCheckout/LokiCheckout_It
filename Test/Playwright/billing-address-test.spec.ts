import {setupCheckout} from '@loki/setup-checkout';
import {expect, test} from '@loki/test';
import config from './config/config';
import {addressField, expectAddressLabels, openSeparateBillingAddress, switchCountry} from './helpers/address';

test('only applies Italian labels, placeholders and masks to the Italian billing address', async function ({page, context}) {
  await setupCheckout(page, context, config);
  await switchCountry(page, 'shipping', 'US');
  await openSeparateBillingAddress(page);
  await switchCountry(page, 'billing', 'IT');

  await expectAddressLabels(page, 'billing', {
    street0: 'Street Name',
    street1: 'Housenumber',
    street2: 'Addition',
    postcode: 'Postal code',
    region: 'Province',
    vat_id: 'VAT number or tax code',
  });
  await expectAddressLabels(page, 'shipping', {postcode: 'Zip/Postal Code', region: 'State/Province'});

  for (const [field, placeholder] of Object.entries({
    postcode: '00184',
    telephone: '+39 312 345 6789',
    vat_id: 'IT12345678901',
  })) {
    await expect(addressField(page, 'billing', field).getLocator()).toHaveAttribute('placeholder', placeholder);
    await expect(addressField(page, 'shipping', field).getLocator()).not.toHaveAttribute('placeholder', placeholder);
  }

  const postcode = addressField(page, 'billing', 'postcode').getLocator();
  await postcode.clear();
  await postcode.pressSequentially('0A01B8412');
  await expect(postcode).toHaveValue('00184');

  const vatId = addressField(page, 'billing', 'vat_id').getLocator();
  await vatId.clear();
  await vatId.pressSequentially('IT1234567890123');
  await expect(vatId).toHaveValue('IT12345678901');

  await switchCountry(page, 'billing', 'US');
  await expectAddressLabels(page, 'billing', {postcode: 'Zip/Postal Code', region: 'State/Province'});
  await expect(postcode).not.toHaveAttribute('placeholder', '00184');
  await expect(postcode).not.toHaveAttribute('x-mask', '99999');
  await expect(vatId).not.toHaveAttribute('x-mask:dynamic', 'itVatIdMask');
});
