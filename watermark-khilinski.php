<?php
/**
 * Plugin Name: Khilinski Watermark
 * Plugin URI: https://khilinski.com
 * Description: Водяные знаки для WordPress / Image and text watermarks for WordPress. Automatic uploads, bulk tools and safe image editing.
 * Version: 2.0.3
 * Requires at least: 5.8
 * Requires PHP: 7.0
 * Author: khilinski
 * Author URI: https://khilinski.com
 * Text Domain: watermark-khilinski
 * Domain Path: /languages
 * License: GPL-3.0-or-later
 *
 * @package watermark-khilinski
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'KHW_FILE_PATH', __FILE__ );
define( 'KHW_DIR_PATH', plugin_dir_path( __FILE__ ) );
define( 'KHW_DIR_URL', plugin_dir_url( __FILE__ ) );

require_once KHW_DIR_PATH . 'src/bootstrap.php';
