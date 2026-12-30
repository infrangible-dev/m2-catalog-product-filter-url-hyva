# Infrangible Catalog Product Filter Url Hyvä

Makes the links of `infrangible/m2-catalog-product-filter-url`, which preselect the options of configurable products
from the applied filters, work in stores with a Hyvä theme.

## How it works

- Hyvä caches the HTML of every product in product lists. The applied filters are part of the cache key, so the links
  always have the filters of the current page.
- Hyvä selects the options from the links itself.

## Configuration

The module has no settings of its own, it uses the ones of `infrangible/m2-catalog-product-filter-url`.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer
- Hyvä Theme 1.3.11 or newer
- `infrangible/m2-catalog-product-filter-url` 2.0

## Installation

```bash
composer require infrangible/m2-catalog-product-filter-url-hyva
bin/magento module:enable Infrangible_CatalogProductFilterUrlHyva
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile` and `bin/magento setup:static-content:deploy`.

## License

Infrangible Catalog Product Filter Url Hyvä is licensed under the MIT License - see the LICENSE file for details.
