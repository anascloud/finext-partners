## Finext Partners

A wordpress plugin to show partner directory listings with services they provide, address and much more. Search, filter and data seed options available. 

## Requirements

- Wordpress 6.0+
- Advanced Custom Fields PRO (ACF PRO) — active and licensed

## Installation

1. Download ther plugin zip file from below link:
2. https://github.com/anascloud/finext-partners/archive/refs/heads/main.zip
3. and place to the folder in `/wp-content/plugins/`

## Activation

- Custom post type `Partners` and `partner-service` will be registered.
- `partners` Table is created in the database.

## Seeding test data

- Go to `Partners` > `Seed data`.
- Enter amount then start seeding.

## ACF fields on a partner

1. Code (Text)
2. Tier (Select)
3. Services Provided (Taxonomy, checkbox)
4. Offices (Repeater)
5. Profile Content Blocks (Flexible Content)
6. Related Partners (Select)
7. Logo (Image)
8. Completeness Score (Number, read-only)

## Viewing the listing

- Use the shortcode `[partners]` on any page or post. It renders:
- A **search box** , **tier dropdown** , **table** and **Pagination** with smart page numbers.

## Uninstalling

Deactivating the plugin removes all partner posts, their meta, taxonomy terms, and empties the custom table. Uninstalling (deleting the plugin from the admin) drops the custom table entirely.