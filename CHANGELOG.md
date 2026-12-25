# Changelog

All notable changes to `meta-inspector` will be documented in this file.

## Unreleased

- Use WordPress's own styles for the copy and expand buttons, so that they follow the admin's design and color scheme.
- Use the admin's lighter gray for values, and keep text from showing behind the expand button.
- Long values can be collapsed again after expanding them.
- Show the copy and expand buttons when they are reached by keyboard.
- Fix long values not being collapsed when their panel was closed as the page loaded, such as in the block editor.
- Show terms in one table that looks like the meta table, instead of one table per taxonomy. Taxonomies are sorted by name.
- Align the headings, keys and values of the tables.

## 1.3.1 - 2026-12-07

- Unserialize meta values without instantiating objects, so viewing meta never runs code from a stored object.

## 1.3.0 - 2026-11-06

- Bump PHP version requirement to 8.3 and test against PHP 8.3, 8.4, and 8.5.
- Add WordPress `Requires at least`, `Tested up to`, and `Requires PHP` plugin headers.
- Fall back to the taxonomy name for taxonomies with an empty label.
- Ignore non-numeric object IDs in the request instead of rendering an empty table.

## 1.2.0

- Bump PHP version requirement to 8.2.
- Adjust taxonomy labels in the meta box to be more user friendly for taxonomies
  without a label provided.
- Small styling adjustments to match WordPress admin UI better.
- Sort meta keys alphabetically by default. Added filter
  `meta_inspector_sort_meta` to disable this behavior.

## 1.1.3 - 2024-04-04

## Added

- Add support for BuddyPress Activity Meta

## 1.1.2 - 2024-01-08

## Added

- Add support for BuddyPress Group Meta
- Add support for BuddyPress Group Terms

## Updated

- Fix issue with the "Expand" button being copied when clicking the "Copy" button.
- Do not show copy toggle for empty meta fields
- Fix for the FM Term Meta
- Update alleyinteractive/alley-coding-standards requirement from ^1.0 to ^2.0

## 1.1.1 - 2023-06-28

- Add click to copy functionality to the meta keys and values.
- Automatically collapse large meta values to prevent the meta box from becoming
  too large with click to expand.

## 1.1.0 - 2023-02-15

- Add support for displaying pretty-printed JSON in the meta boxes.
- Adjust meta box styling to allow for text to be selected natively.

## 1.0.0

- Initial release
