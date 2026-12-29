---
status: complete
---

# Italian postcode mask

- **As a** customer with an Italian address,
- **I want to** type my CAP without accepting letters or extra digits,
- **So that** I can enter a correctly formatted postal code.

## Acceptance Criteria

### when-typing-a-postcode

**Given** the shipping or billing country is "Italy"  
**When** the customer types "00184AB12" in the postcode field  
**Then** the field only contains "00184".

## Tests
- `Test/Integration/Layout/ItalianAddressFieldsTest.php`
- `Test/Playwright/billing-address-test.spec.ts`
- `Test/Playwright/input-mask-test.spec.ts`
