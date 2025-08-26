<?php
namespace OtslrGlossary\Admin;

use OtslrGlossary\Options\OtslrOptions;

use Carbon_Fields\Container;
use Carbon_Fields\Field;

class OtslrAdminMenu {
    const PAGE_TEMPLATE = 'dashboard';
    const OTSLR_PAGE_IDENTIFIER = 'otslr-research';
    const OTSLR_COMMON_SETTINGS_PAGE = 'otslr-common-settings';

    private $menu = null;

    private $option_group = 'otslr__common_settings';
    private $option_name = 'otslr__common_settings';

    public function __construct() {
        $settings = OtslrOptions::get_option($this->option_name, []);

        $this->prefix = OtslrOptions::PREFIX;
        $this->settings = $settings ?? [];

        $this->option_group = $this->prefix . $this->option_group;
        $this->option_name  = $this->prefix . $this->option_name;
    }

    public function register_hooks(): void {
        add_action('admin_menu', [$this, 'register_pages']);
        // add_action('carbon_fields_register_fields', [$this, 'register_common_settings']);
        add_action('after_setup_theme', [$this, 'boot_carbon_fields'], 5);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_admin_styles']);
    }

    public function enqueue_admin_styles(): void {
        $version = '1.0.0';

        wp_enqueue_style('otslr-admin-styles', OTSLR_GLOSSARY_PLUGIN_URL . 'assets/css/otslr-admin-style.css', [], $version, 'all');
    }

    public function register_pages(): void {
        $manage_capability = $this->get_manage_capability();
        $page_identifier = $this->get_page_identifier();

        $menu = add_menu_page(
            'OTSLR Glossary',
            'Research',
            $manage_capability,
            $page_identifier,
            [$this, 'show_page'],
            'dashicons-book-alt',
            20
        );

        $submenuIndexes = add_submenu_page(
            $page_identifier,
            'Glossaries',
            'Glossaries',
            'edit_posts',
            'edit.php?post_type=otslr_study_index'
        );

        $submenuStudyCat = add_submenu_page(
            $page_identifier,
            'Study Categories',
            'Study Categories',
            'edit_posts',
            'edit.php?post_type=otslr_study'
        );

        $submenuStudy = add_submenu_page(
            $page_identifier,
            'Studies',
            'Studies',
            'edit_posts',
            'edit.php?post_type=otslr_study_single'
        );
    }

    public function get_pages_for_dropdown() {
        $pages = get_pages();
        $options = [];
        foreach ($pages as $page) {
            $options[$page->ID] = $page->post_title;
        }
        return $options;
    }

    public function boot_carbon_fields(): void {
        if (!did_action('carbon_fields_boot')) {
            \Carbon_Fields\Carbon_Fields::boot();
        }
    }

    public function validate_common_settings() {
        // Validation logic if needed
    }

    public function get_page_identifier(): string {
        return self::OTSLR_PAGE_IDENTIFIER;
    }

    public function get_manage_capability(): string {
        return 'manage_options';
    }

    public function show_page(): void {
        require_once OTSLR_GLOSSARY_PLUGIN_DIR . 'pages/' . self::PAGE_TEMPLATE . '.php';
    }
}
