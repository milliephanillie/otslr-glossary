# OTSLR Glossary Plugin

The **OTSLR Glossary Plugin** is a custom WordPress plugin designed to create and manage a glossary of terms.

## Features

- Create and manage glossary terms using custom post types (`otslr_study`, `letter`, `otslr_study_single`, `otlsr_study_index`).
- REST API integration to fetch, create, and update glossary data.
- Use of Carbon Fields for custom post meta management.
- Dynamic styles and scripts for the glossary display.
- Gutenberg block editor disabled for specific post types (`otslr_study_single`).
- Integration with MemberPress to restrict glossary access based on membership status.
- Adds custom admin menu and routes for easy management.
- Custom template support for displaying glossary terms.
- Filters and actions to extend and manage glossary data on the front and back end.

## Requirements

- WordPress 5.0 or higher
- PHP 5.6.20 or higher
- Carbon Fields plugin or library
- MemberPress plugin (optional)

## Installation

1. Clone or download this repository into your WordPress plugins directory: `/wp-content/plugins/otslr-glossary/`.
2. Run `composer install` to load dependencies.
3. Activate the plugin via the WordPress admin dashboard.

## Usage

### Admin Features

- Manage glossary terms and letters through the WordPress dashboard.
- Assign multiple letters to studies and categorize them for easy indexing.
- Filter and sort studies by custom fields in the admin panel.

### Frontend Features

- Display glossary terms in a custom template (`template-otslr_glossary.php`).
- Optionally restrict access to the glossary for MemberPress subscribers.
- API routes to retrieve glossary terms and studies for external use.

### REST API Endpoints

- `POST /otslr-glossary/v1/add-letter`: Add a new letter to the glossary.
- `POST /otslr-glossary/v1/add-alphabet`: Add the full alphabet to the glossary.
- `GET /otslr-glossary/v1/get-letters`: Retrieve a list of all letters in the glossary.
- `GET /otslr-glossary/v1/get-studies`: Retrieve all studies from the glossary.
- `GET /otslr-glossary/v1/get-study/{id}`: Retrieve a single study by ID.
- `POST /otslr-glossary/v1/update-study/{post_id}`: Update the content of a specific study.

## Custom Post Types

- **Study Categories (`otslr_study`)**: Used to categorize studies in the glossary.
- **Letters (`letter`)**: Alphabet letters used for glossary indexing.
- **Individual Studies (`otslr_study_single`)**: Represents individual studies within the glossary.

## Custom Fields

- Assign multiple letters to studies for indexing.
- Add descriptions and custom links to individual study entries.

## Filters and Actions

- **Filters**:
  - `use_block_editor_for_post_type`: Disables the block editor for custom post types.
  - `manage_otslr_study_single_posts_columns`: Adds custom columns to admin listings.
  - `pre_get_posts`: Filter by custom field values in the admin panel.
  
- **Actions**:
  - `carbon_fields_register_fields`: Attaches custom fields using Carbon Fields.
  - `wp_enqueue_scripts`: Enqueues custom styles and scripts for the glossary.
  
## License

This plugin is licensed under the GPLv2 license. For more details, see the [LICENSE](https://www.gnu.org/licenses/old-licenses/gpl-2.0.html) file.

---

**Author**: [Philip rudy](https://www.philiparudy.com/)  
**Plugin URI**: [OTSLR Glossary Plugin](https://www.philiparudy.com/)
