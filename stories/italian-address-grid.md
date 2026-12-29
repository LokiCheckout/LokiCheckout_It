---
status: complete
---

# Italian address grid

**As a** customer with an Italian address,  
**I want to** see the house number and addition next to each other,  
**So that** the address form is short and easy to fill in.

## Acceptance Criteria

### when-country-is-italy

- **Given** the shipping or billing country is Italy and three street lines are enabled
- **When** the customer views the address form in the default or onestep checkout skin
- **Then** the house number and addition sit next to each other and each spans 6 of 12 columns on mobile and 3 of 12 on desktop
- **And** the country field spans all 12 columns
- **And** the `italy` grid of the `default_grid` layout is used.

### when-switching-away-from-italy

- **Given** a shipping or billing form uses the Italian grid
- **When** the customer changes that form's country to one without a country-specific grid
- **Then** that form returns to the default grid widths.

## Tests
- `Test/Integration/Config/XmlConfig/Value/GridLayoutTest.php`
- `Test/Integration/Config/XmlConfig/Value/GridLayout/GridTest.php`
- `Test/Integration/Layout/ItalianAddressFieldsTest.php`
- `Test/Playwright/address-grid-test.spec.ts`
