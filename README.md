# Infrangible Catalog Product Option Relation

Defines relations between the values of the custom options of a product: a value becomes available, unavailable or
hidden depending on what the shopper selected in another option.

## Features

- Four types of relations between a source value and a target value of the same product:

| Type | Effect |
|---|---|
| Allow | The target value can only be selected with the source value. |
| Allow & Hide | Like "Allow", and the target value is hidden otherwise. |
| Prohibit | The two values cannot be selected together. |
| Prohibit & Hide | The target value is hidden and cannot be selected with the source value. |

- The product page is updated with each selection. Values that become unavailable are deselected, and the price is
  updated.
- Relations can depend on each other: if a value is deselected, the options that depend on it are updated as well.
- Works with drop-downs, multiple selects, radio buttons and checkboxes.
- Relations are saved per website, and can be switched off.
- Copying a product also copies its relations.

## Configuration

- **All relations:** Infrangible > Product Option Relation > Manage
- **Relations of a product:** section "Product Option Relation" on the page of the product

## Several relations for one value

- If a value is allowed with several values of a drop-down or of radio buttons, one of them is enough.
- If a value is allowed with several values of a multiple select or of checkboxes, all of them are required.
- If a value depends on several options, all of them have to match.

## Good to know

The relations are applied on the product page. The cart does not check them, so other ways to add products, for example
the APIs of Magento, can still add combinations that the product page does not offer.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer

## Installation

```bash
composer require infrangible/m2-catalog-product-option-relation
bin/magento module:enable Infrangible_CatalogProductOptionRelation
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile` and `bin/magento setup:static-content:deploy`.

## License

Infrangible Catalog Product Option Relation is licensed under the MIT License - see the LICENSE file for details.
