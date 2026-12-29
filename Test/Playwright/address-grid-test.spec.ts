import {setupCheckout} from '@loki/setup-checkout';
import {expect, test, type ExtendedPage} from '@loki/test';
import merge from '@loki/util/merge';
import config from './config/config';
import {addressField, openSeparateBillingAddress, switchCountry, type AddressType} from './helpers/address';

async function expectGridWidths(page: ExtendedPage, type: AddressType, desktop: boolean, italian: boolean) {
  const country = addressField(page, type, 'country_id');
  const houseNumber = addressField(page, type, 'street1');
  const addition = addressField(page, type, 'street2');
  const houseNumberSpan = italian ? (desktop ? 3 : 6) : (desktop ? 6 : 12);
  const countrySpan = desktop && !italian ? 6 : 12;
  const state = `${type} ${italian ? 'IT' : 'US'}`;

  await expect(async () => {
    const layout = await country.getLocator().evaluate((field, {houseNumberId, additionId}) => {
      let grid = field.parentElement;
      while (grid && getComputedStyle(grid).display !== 'grid') {
        grid = grid.parentElement;
      }
      if (!grid) {
        throw new Error('The country field is not inside a rendered CSS grid');
      }
      const gridStyle = getComputedStyle(grid);

      const rect = (id: string) => {
        const item = Array.from(grid.children).find(child => child.querySelector(`#${id}`));
        if (!item) {
          throw new Error(`Cannot find the grid item for ${id}`);
        }
        const {x, y, width} = item.getBoundingClientRect();
        const {gridColumnStart, gridColumnEnd} = getComputedStyle(item);
        return {x, y, width, gridColumnStart, gridColumnEnd};
      };
      return {
        gap: parseFloat(gridStyle.columnGap) || 0,
        country: rect(field.id),
        houseNumber: rect(houseNumberId),
        addition: rect(additionId),
      };
    }, {houseNumberId: houseNumber.getHtmlId(), additionId: addition.getHtmlId()});

    for (const [name, box, span] of [
      ['country', layout.country, countrySpan],
      ['house number', layout.houseNumber, houseNumberSpan],
      ['addition', layout.addition, houseNumberSpan],
    ] as const) {
      expect(box.width, `${state} ${name} is rendered`).toBeGreaterThan(0);
      expect(box.gridColumnStart, `${state} ${name}`).toBe(`span ${span}`);
      expect(box.gridColumnEnd, `${state} ${name}`).toBe(`span ${span}`);
    }

    if (italian) {
      expect(Math.abs(layout.addition.y - layout.houseNumber.y), `${state} fields should share a row`).toBeLessThan(2);
      expect(Math.abs(layout.addition.x - layout.houseNumber.x - layout.houseNumber.width - layout.gap),
        `${state} addition should be next to the house number`).toBeLessThan(2);
    }
  }).toPass({timeout: 5000});
}

const viewports = [
  {name: 'mobile', width: 390, height: 844},
  {name: 'desktop', width: 1280, height: 900},
];

for (const viewport of viewports) {
  test.describe(`Italian address grid on ${viewport.name}`, function () {
    test.use({viewport: {width: viewport.width, height: viewport.height}});
    const desktop = viewport.name === 'desktop';

    for (const skin of ['default', 'onestep']) {
      test(`updates the shipping widths when entering and leaving Italy (${skin})`, async function ({page, context}) {
        await setupCheckout(page, context, merge(config, {config: {'loki_checkout/general/theme': skin}}));
        await expect(page.locator('#loki-checkout')).toHaveClass(new RegExp(`\\bskin-${skin}\\b`));

        await switchCountry(page, 'shipping', 'IT');
        await expectGridWidths(page, 'shipping', desktop, true);

        await switchCountry(page, 'shipping', 'US');
        await expectGridWidths(page, 'shipping', desktop, false);
      });
    }

    test('only changes the billing widths when switching the billing country', async function ({page, context}) {
      await setupCheckout(page, context, config);
      await switchCountry(page, 'shipping', 'US');
      await openSeparateBillingAddress(page);

      await switchCountry(page, 'billing', 'IT');
      await expectGridWidths(page, 'billing', desktop, true);
      await expectGridWidths(page, 'shipping', desktop, false);

      await switchCountry(page, 'billing', 'US');
      await expectGridWidths(page, 'billing', desktop, false);
    });
  });
}
