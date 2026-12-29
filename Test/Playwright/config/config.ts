import coreConfig from '@loki-checkout/config';
import merge from '@loki/util/merge';

export default merge(coreConfig, {
  config: {
    'general/locale/code': 'en_US',
    'loki_checkout/fields/enable_same_as_billing': 1,
    'loki_checkout/fields/hide_region_when_optional': 0,
    'customer/address/taxvat_show': 'opt',
    'customer/address/telephone_show': 'req',
  },
});
