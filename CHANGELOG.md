# Changelog

## 2.0.0

### Breaking changes

- Requires Magento 2.4.6 or newer, PHP 8.1 or newer and Hyvä Theme 1.3.11 or newer. Use version 1.x for older
  versions.
- The template and the layout that translated attribute codes for Hyvä are removed: the links of
  `infrangible/m2-catalog-product-filter-url` 2.0 contain the attribute IDs that Hyvä reads.
- `hyva-themes/magento2-compat-module-fallback` is no longer required.

### Changed

- The plugin uses native types and constructor property promotion.
