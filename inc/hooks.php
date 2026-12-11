<?php
/**
 * Registers WordPress actions and filters for the plugin.
 *
 * @package watermark-khilinski
 */

// phpcs:disable

// Plugin::setup() is registered on init before translated services are created.
add_action( 'init', [ $this->objects['Khilinski\Watermark\Core\Plugin']['instance'], 'init' ], 10, 0 );
add_action( 'easy-watermark/settings/register', [ $this->objects['Khilinski\Watermark\Backup\Manager']['instance'], 'register_settings_section' ], 10, 1 );
add_action( 'easy-watermark/settings/register/backup', [ $this->objects['Khilinski\Watermark\Backup\Manager']['instance'], 'register_settings_fields' ], 10, 1 );
add_action( 'easy-watermark/placeholders/load', [ $this->objects['Khilinski\Watermark\Placeholders\Defaults']['instance'], 'load_default_placeholders' ], 10, 1 );
add_action( 'pre-plupload-upload-ui', [ $this->objects['Khilinski\Watermark\Features\AutoWatermarkSwitch']['instance'], 'pre_plupload_upload_ui' ], 10, 0 );
add_action( 'admin_notices', [ $this->objects['Khilinski\Watermark\Features\AutoWatermarkSwitch']['instance'], 'admin_notices' ], 10, 0 );
add_action( 'easy-watermark/settings/register/general', [ $this->objects['Khilinski\Watermark\Features\CacheBusting']['instance'], 'register_settings' ], 10, 1 );
add_filter( 'wp_get_attachment_image_src', [ $this->objects['Khilinski\Watermark\Features\CacheBusting']['instance'], 'wp_get_attachment_image_src' ], 10, 4 );
add_filter( 'wp_calculate_image_srcset', [ $this->objects['Khilinski\Watermark\Features\CacheBusting']['instance'], 'wp_calculate_image_srcset' ], 10, 5 );
add_action( 'easy-watermark/settings/register/general', [ $this->objects['Khilinski\Watermark\Features\SrcsetFilter']['instance'], 'register_settings' ], 10, 1 );
add_filter( 'wp_calculate_image_srcset_meta', [ $this->objects['Khilinski\Watermark\Features\SrcsetFilter']['instance'], 'wp_calculate_image_srcset_meta' ], 1000, 4 );
add_action( 'wp_ajax_easy-watermark/apply_single', [ $this->objects['Khilinski\Watermark\Watermark\Ajax']['instance'], 'apply_single_watermark' ], 10, 0 );
add_action( 'wp_ajax_easy-watermark/apply_all', [ $this->objects['Khilinski\Watermark\Watermark\Ajax']['instance'], 'apply_all_watermarks' ], 10, 0 );
add_action( 'wp_ajax_easy-watermark/restore_backup', [ $this->objects['Khilinski\Watermark\Watermark\Ajax']['instance'], 'restore_backup' ], 10, 0 );
add_action( 'wp_ajax_easy-watermark/autosave', [ $this->objects['Khilinski\Watermark\Watermark\Ajax']['instance'], 'autosave' ], 10, 0 );
add_action( 'wp_ajax_easy-watermark/attachments-info', [ $this->objects['Khilinski\Watermark\Watermark\Ajax']['instance'], 'get_attachments_info' ], 10, 0 );
add_action( 'delete_attachment', [ $this->objects['Khilinski\Watermark\Watermark\Hooks']['instance'], 'delete_attachment' ], 10, 1 );
add_action( 'rest_insert_attachment', [ $this->objects['Khilinski\Watermark\Watermark\Hooks']['instance'], 'rest_insert_attachment' ], 10, 3 );
add_filter( 'rest_request_before_callbacks', [ $this->objects['Khilinski\Watermark\Watermark\Hooks']['instance'], 'rest_request_before_callbacks' ], 10, 3 );
add_filter( 'rest_request_after_callbacks', [ $this->objects['Khilinski\Watermark\Watermark\Hooks']['instance'], 'rest_request_after_callbacks' ], 10, 3 );
add_filter( 'wp_generate_attachment_metadata', [ $this->objects['Khilinski\Watermark\Watermark\Hooks']['instance'], 'wp_generate_attachment_metadata' ], 10, 3 );
add_filter( 'wp_prepare_attachment_for_js', [ $this->objects['Khilinski\Watermark\Watermark\Hooks']['instance'], 'wp_prepare_attachment_for_js' ], 10, 3 );
add_filter( 'bulk_actions-upload', [ $this->objects['Khilinski\Watermark\Watermark\Hooks']['instance'], 'bulk_actions' ], 10, 1 );
add_action( 'easy-watermark/settings/register/general', [ $this->objects['Khilinski\Watermark\Settings\Settings']['instance'], 'register_fields' ], 5, 1 );
add_action( 'admin_init', [ $this->objects['Khilinski\Watermark\Settings\Settings']['instance'], 'register_settings' ], 10, 0 );
add_filter( 'plugin_action_links_watermark-khilinski/watermark-khilinski.php', [ $this->objects['Khilinski\Watermark\Settings\Settings']['instance'], 'plugin_action_links' ], 10, 2 );
add_action( 'parse_request', [ $this->objects['Khilinski\Watermark\Features\WatermarkPreview']['instance'], 'parse_request' ], 10, 1 );
add_filter( 'parent_file', [ $this->objects['Khilinski\Watermark\Watermark\PostType']['instance'], 'parent_file' ], 10, 1 );
add_action( 'current_screen', [ $this->objects['Khilinski\Watermark\Watermark\PostType']['instance'], 'current_screen' ], 10, 0 );
add_filter( 'post_updated_messages', [ $this->objects['Khilinski\Watermark\Watermark\PostType']['instance'], 'post_updated_messages' ], 10, 1 );
add_filter( 'bulk_post_updated_messages', [ $this->objects['Khilinski\Watermark\Watermark\PostType']['instance'], 'bulk_post_updated_messages' ], 10, 2 );
add_action( 'untrashed_post', [ $this->objects['Khilinski\Watermark\Watermark\PostType']['instance'], 'untrashed_post' ], 10, 1 );
add_action( 'delete_post', [ $this->objects['Khilinski\Watermark\Watermark\PostType']['instance'], 'delete_post' ], 10, 1 );
add_action( 'wp_redirect', [ $this->objects['Khilinski\Watermark\Watermark\PostType']['instance'], 'redirect' ], 10, 1 );
add_action( 'admin_notices', [ $this->objects['Khilinski\Watermark\Watermark\PostType']['instance'], 'admin_notices' ], 10, 0 );
add_filter( 'post_row_actions', [ $this->objects['Khilinski\Watermark\Watermark\PostType']['instance'], 'post_row_actions' ], 10, 2 );
add_filter( 'bulk_actions-edit-watermark', [ $this->objects['Khilinski\Watermark\Watermark\PostType']['instance'], 'bulk_actions' ], 10, 1 );
add_filter( 'screen_options_show_screen', [ $this->objects['Khilinski\Watermark\Watermark\PostType']['instance'], 'screen_options_show_screen' ], 10, 2 );
add_action( 'edit_form_top', [ $this->objects['Khilinski\Watermark\Watermark\PostType']['instance'], 'edit_form_top' ], 10, 1 );
add_action( 'edit_form_after_title', [ $this->objects['Khilinski\Watermark\Watermark\PostType']['instance'], 'edit_form_after_title' ], 10, 1 );
add_filter( 'get_user_option_screen_layout_watermark', [ $this->objects['Khilinski\Watermark\Watermark\PostType']['instance'], 'setup_columns' ], 10, 1 );
add_action( 'edit_form_top', [ $this->objects['Khilinski\Watermark\Watermark\PostType']['instance'], 'change_title_support' ], 10, 0 );
add_filter( 'pre_untrash_post', [ $this->objects['Khilinski\Watermark\Watermark\PostType']['instance'], 'pre_untrash_post' ], 10, 2 );
add_filter( 'wp_insert_post_data', [ $this->objects['Khilinski\Watermark\Watermark\PostType']['instance'], 'wp_insert_post_data' ], 10, 2 );
add_action( 'admin_menu', [ $this->objects['Khilinski\Watermark\Dashboard\Dashboard']['instance'], 'add_options_page' ], 10, 0 );
add_action( 'admin_notices', [ $this->objects['Khilinski\Watermark\Dashboard\Dashboard']['instance'], 'admin_notices' ], 10, 0 );
add_action( 'easy-watermark/dashboard/watermarks/notices', [ $this->objects['Khilinski\Watermark\Dashboard\Watermarks']['instance'], 'admin_notices' ], 10, 0 );
add_filter( 'easy-watermark/dashboard/watermarks/view-args', [ $this->objects['Khilinski\Watermark\Dashboard\Watermarks']['instance'], 'view_args' ], 10, 1 );
add_filter( 'easy-watermark/dashboard/tabs', [ $this->objects['Khilinski\Watermark\Dashboard\Watermarks']['instance'], 'add_tab' ], 10, 1 );
add_filter( 'easy-watermark/dashboard/settings/view-args', [ $this->objects['Khilinski\Watermark\Dashboard\Settings']['instance'], 'view_args' ], 10, 1 );
add_filter( 'easy-watermark/dashboard/tabs', [ $this->objects['Khilinski\Watermark\Dashboard\Settings']['instance'], 'add_tab' ], 10, 1 );
add_action( 'admin_init', [ $this->objects['Khilinski\Watermark\Dashboard\Permissions']['instance'], 'setup_permissions' ], 10, 0 );
add_action( 'easy-watermark/dashboard/permissions/notices', [ $this->objects['Khilinski\Watermark\Dashboard\Permissions']['instance'], 'admin_notices' ], 10, 0 );
add_filter( 'easy-watermark/dashboard/permissions/view-args', [ $this->objects['Khilinski\Watermark\Dashboard\Permissions']['instance'], 'view_args' ], 10, 1 );
add_filter( 'easy-watermark/dashboard/tabs', [ $this->objects['Khilinski\Watermark\Dashboard\Permissions']['instance'], 'add_tab' ], 10, 1 );
add_action( 'easy-watermark/dashboard/settings/notices', [ $this->objects['Khilinski\Watermark\Dashboard\Tools']['instance'], 'admin_notices' ], 10, 0 );
add_filter( 'easy-watermark/dashboard/tools/view-args', [ $this->objects['Khilinski\Watermark\Dashboard\Tools']['instance'], 'view_args' ], 10, 1 );
add_action( 'wp_ajax_easy-watermark/tools/get-attachments', [ $this->objects['Khilinski\Watermark\Dashboard\Tools']['instance'], 'ajax_get_attachments' ], 10, 0 );
add_filter( 'easy-watermark/dashboard/tabs', [ $this->objects['Khilinski\Watermark\Dashboard\Tools']['instance'], 'add_tab' ], 10, 1 );
add_filter( 'admin_body_class', [ $this->objects['Khilinski\Watermark\Core\Assets']['instance'], 'body_class' ], 10, 1 );
add_action( 'admin_enqueue_scripts', [ $this->objects['Khilinski\Watermark\Core\Assets']['instance'], 'register_admin_scripts' ], 20, 0 );
add_action( 'admin_enqueue_scripts', [ $this->objects['Khilinski\Watermark\Core\Assets']['instance'], 'enqueue_admin_scripts' ], 30, 0 );
add_action( 'wp_enqueue_media', [ $this->objects['Khilinski\Watermark\Core\Assets']['instance'], 'wp_enqueue_media' ], 10, 0 );
add_action( 'do_meta_boxes', [ $this->objects['Khilinski\Watermark\Metaboxes\Watermark\Submitdiv']['instance'], 'setup' ], 10, 0 );
add_filter( 'hidden_meta_boxes', [ $this->objects['Khilinski\Watermark\Metaboxes\Watermark\Submitdiv']['instance'], 'hide' ], 10, 2 );
add_action( 'do_meta_boxes', [ $this->objects['Khilinski\Watermark\Metaboxes\Watermark\WatermarkContent']['instance'], 'setup' ], 10, 0 );
add_filter( 'hidden_meta_boxes', [ $this->objects['Khilinski\Watermark\Metaboxes\Watermark\WatermarkContent']['instance'], 'hide' ], 10, 2 );
add_action( 'do_meta_boxes', [ $this->objects['Khilinski\Watermark\Metaboxes\Watermark\TextOptions']['instance'], 'setup' ], 10, 0 );
add_filter( 'hidden_meta_boxes', [ $this->objects['Khilinski\Watermark\Metaboxes\Watermark\TextOptions']['instance'], 'hide' ], 10, 2 );
add_action( 'do_meta_boxes', [ $this->objects['Khilinski\Watermark\Metaboxes\Watermark\Alignment']['instance'], 'setup' ], 10, 0 );
add_filter( 'hidden_meta_boxes', [ $this->objects['Khilinski\Watermark\Metaboxes\Watermark\Alignment']['instance'], 'hide' ], 10, 2 );
add_action( 'do_meta_boxes', [ $this->objects['Khilinski\Watermark\Metaboxes\Watermark\Scaling']['instance'], 'setup' ], 10, 0 );
add_filter( 'hidden_meta_boxes', [ $this->objects['Khilinski\Watermark\Metaboxes\Watermark\Scaling']['instance'], 'hide' ], 10, 2 );
add_action( 'do_meta_boxes', [ $this->objects['Khilinski\Watermark\Metaboxes\Watermark\ApplyingRules']['instance'], 'setup' ], 10, 0 );
add_filter( 'hidden_meta_boxes', [ $this->objects['Khilinski\Watermark\Metaboxes\Watermark\ApplyingRules']['instance'], 'hide' ], 10, 2 );
add_action( 'wp_ajax_easy-watermark/preview_image', [ $this->objects['Khilinski\Watermark\Metaboxes\Watermark\Preview']['instance'], 'ajax_preview_image' ], 10, 0 );
add_action( 'do_meta_boxes', [ $this->objects['Khilinski\Watermark\Metaboxes\Watermark\Preview']['instance'], 'setup' ], 10, 0 );
add_filter( 'hidden_meta_boxes', [ $this->objects['Khilinski\Watermark\Metaboxes\Watermark\Preview']['instance'], 'hide' ], 10, 2 );
add_action( 'do_meta_boxes', [ $this->objects['Khilinski\Watermark\Metaboxes\Watermark\Placeholders']['instance'], 'setup' ], 10, 0 );
add_filter( 'hidden_meta_boxes', [ $this->objects['Khilinski\Watermark\Metaboxes\Watermark\Placeholders']['instance'], 'hide' ], 10, 2 );
