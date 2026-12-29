import {Field} from '@loki-checkout/checkout-objects';
import {expect, type ExtendedPage} from '@loki/test';

export type AddressType = 'billing' | 'shipping';

export function addressField(page: ExtendedPage, type: AddressType, name: string) {
  return new Field(page, `${type}.${name}`);
}

export async function switchCountry(page: ExtendedPage, type: AddressType, country: string) {
  const field = addressField(page, type, 'country_id');
  await field.fill(country);
  await field.expectValue(country);
}

export async function openSeparateBillingAddress(page: ExtendedPage) {
  const checkbox = addressField(page, 'billing', 'shipping_as_billing');
  await expect(checkbox.getLocator()).toBeChecked();
  await checkbox.fill(false);
  await expect(addressField(page, 'billing', 'country_id').getLocator()).toBeVisible();
}

export async function expectAddressLabels(page: ExtendedPage, type: AddressType, labels: Record<string, string>) {
  for (const [field, text] of Object.entries(labels)) {
    const label = addressField(page, type, field).getLabelLocator();
    const escapedText = text.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    await expect(label).toBeVisible();
    await expect(label).toHaveText(new RegExp(`^\\s*${escapedText}\\s*\\*?\\s*$`));
  }
}
