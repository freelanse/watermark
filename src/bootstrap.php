<?php
/**
 * Plugin bootstrap.
 *
 * @package watermark-khilinski
 */

namespace Khilinski\Watermark;

use Khilinski\Watermark\Core\Plugin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Display a startup error without exposing server paths.
 *
 * @param array $messages Error messages.
 * @return void
 */
$khw_error = function( $messages ) {
	add_action(
		'admin_notices',
		function() use ( $messages ) {
			// This callback runs after init, so translation lookup is safe on WP 6.7+.
			$translated = array_map(
				function( $message ) {
					return __( $message, 'watermark-khilinski' );
				},
				$messages
			);

			echo '<div class="notice notice-error"><p>' . esc_html( implode( ' ', $translated ) ) . '</p></div>';
		}
	);
};

/**
 * Register the plugin's PSR-4 autoloader.
 *
 * @param string $class Class name.
 * @return void
 */
spl_autoload_register(
	function( $class ) {
		$prefix   = 'Khilinski\\Watermark\\';
		$base_dir = KHW_DIR_PATH . 'src/classes/';
		$length   = strlen( $prefix );

		if ( 0 !== strncmp( $prefix, $class, $length ) ) {
			return;
		}

		$relative_class = substr( $class, $length );
		$file           = $base_dir . str_replace( '\\', '/', $relative_class ) . '.php';

		if ( is_readable( $file ) ) {
			require_once $file;
		}
	}
);

require_once KHW_DIR_PATH . 'src/inc/functions.php';

// Keep the stored data compatible with sites upgrading from earlier releases.
$requirements = array();

if ( version_compare( PHP_VERSION, '7.0.0', '<' ) ) {
	$requirements[] = 'Khilinski Watermark requires PHP 7.0 or newer.';
}

if ( version_compare( get_bloginfo( 'version' ), '5.8', '<' ) ) {
	$requirements[] = 'Khilinski Watermark requires WordPress 5.8 or newer.';
}

if ( ! extension_loaded( 'gd' ) || ! function_exists( 'gd_info' ) ) {
	$requirements[] = 'The PHP GD extension must be installed and enabled.';
}

if ( ! empty( $requirements ) ) {
	$khw_error( $requirements );
	return;
}

add_action(
	'init',
	function() {
		load_plugin_textdomain(
			'watermark-khilinski',
			false,
			dirname( plugin_basename( KHW_FILE_PATH ) ) . '/languages'
		);
	},
	0
);

Plugin::get();
