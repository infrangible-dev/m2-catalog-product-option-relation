# Changelog

## 2.1.0

### Changed

- The cart rejects combinations of option values that the relations do not allow. Until now, only the product page
  applied the relations, so other ways to add products could still order such combinations. This also affects the REST
  and GraphQL APIs, orders in the admin and reorders: check connected systems and apps that add products with options.
  Products that are already in a cart are not checked again.

## 2.0.0

### Breaking changes

- Requires Magento 2.4.6 or newer and PHP 8.1 or newer. Older versions of Magento and PHP 7.1 to 8.0 are no longer
  supported; use version 1.x for these.
- Requires `infrangible/m2-backend-widget` 4.0, `infrangible/m2-core` 5.0 and `infrangible/m2-foundation` 3.0.
- If a value is allowed with several values of a drop-down or of radio buttons, one of them is enough. Version 1
  required all of them, so the value could never be selected.
- Relations of the website with the ID 0 apply to all websites. Version 1 ignored them. The forms do not offer this
  website, so this only affects relations that other code created.
- `Helper\Data::getProductRelations()` and `Collection::addWebsiteFilter()` need the ID of the website.

### Fixed

- The price still contained a value after it was deselected because of a relation.
- Options that depend on a deselected value were only updated with the next selection.
- "Allow & Hide" and "Prohibit & Hide" only hid radio buttons and checkboxes, but not their labels.
- Deleting a relation on the page of a product showed an error page.
- Copying a product did not copy its relations.
- Changes were only visible in the shop after flushing the page cache. Now the pages of the product are updated.
- Relations without values or between a value and itself could be saved.
- `composer.json` did not require `fewedev/base`, `infrangible/m2-foundation` and the used Magento modules.

### Changed

- The script is only loaded for products with relations.
- The table is declared in `db_schema.xml`, and the relations are kept. The times of creation and change are saved.

### Added

- Translations into 24 languages and regions.
- Unit tests.
