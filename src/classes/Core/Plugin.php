<?php
/**
 * Core plugin class
 *
 * @package watermark-khilinski
 */

namespace Khilinski\Watermark\Core;

use Khilinski\Watermark\AttachmentProcessor\AttachmentProcessorGD;
use Khilinski\Watermark\Backup\Manager as BackupManager;
use Khilinski\Watermark\Dashboard\Dashboard;
use Khilinski\Watermark\Features;
use Khilinski\Watermark\Metaboxes;
use Khilinski\Watermark\Placeholders\Defaults as DefaultPlaceholders;
use Khilinski\Watermark\Settings\Settings;
use Khilinski\Watermark\Traits\Hookable;
use Khilinski\Watermark\Watermark\Handler;
use Khilinski\Watermark\Watermark\Preview;
use Khilinski\Watermark\Watermark\Watermark;
use Khilinski\Watermark\Watermark\PostType as WatermarkPostType;
use Khilinski\Watermark\Core\Singleton;

/**
 * Main plugin class
 */
class Plugin extends Singleton {

	use Hookable;

	/**
	 * Plugin name
	 *
	 * @var string
	 */
	private $name = null;

	/**
	 * Plugin slug
	 *
	 * @var string
	 */
	private $slug = null;

	/**
	 * Plugin version
	 *
	 * @var string
	 */
	private $version = null;

	/**
	 * Watermark Handler instance
	 *
	 * @var Handler
	 */
	private $watermark_handler;

	/**
	 * Constructor
	 */
	protected function __construct() {

		$data = \get_file_data( KHW_FILE_PATH, [
			'name'    => 'Plugin Name',
			'version' => 'Version',
		], 'plugin' );

		$this->name    = $data['name'];
		// Keep the legacy option prefix so existing settings and version data remain available.
		$this->slug    = 'easy-watermark';
		$this->version = $data['version'];

		register_activation_hook( KHW_FILE_PATH, [ 'Khilinski\Watermark\Core\Installer', 'activate' ] );
		register_deactivation_hook( KHW_FILE_PATH, [ 'Khilinski\Watermark\Core\Installer', 'deactivate' ] );

		// The watermark post type must be registered on every request before admin screens load.
		// Instantiate it here so registration does not depend on deferred service setup.
		new WatermarkPostType();

		if ( ! \khw_dochooks_enabled() ) {
			add_action( 'init', [ $this, 'setup' ], 0 );
		}

		$this->hook();

		do_action( 'khilinski_watermark_loaded', $this );
		// Backward compatibility for integrations using the previous load action.
		do_action( 'ew_load', $this );

	}

	/**
	 * Creates nessesary instances
	 *
	 * @action  init 0
	 *
	 * @return  void
	 */
	public function setup() {

		// Backup settings contain translated labels; initialize only after init.
		BackupManager::get();

		new DefaultPlaceholders();

		new Features\AutoWatermarkSwitch();
		new Features\CacheBusting();
		new Features\SrcsetFilter();
		new Features\WatermarkPreview( $this );
		new Features\AttachmentOptOut();

		new Dashboard();
		new Assets( $this );

		$this->get_watermark_handler();

		Settings::get();

		$this->setup_metaboxes();

		if ( ! \khw_dochooks_enabled() ) {
			Hooks::get()->load_hooks();
		}

	}

	/**
	 * Creates metabox objects
	 *
	 * @return  void
	 */
	private function setup_metaboxes() {

		new Metaboxes\Watermark\Submitdiv();
		new Metaboxes\Watermark\WatermarkContent();
		new Metaboxes\Watermark\TextOptions();
		new Metaboxes\Watermark\Alignment();
		new Metaboxes\Watermark\Scaling();
		new Metaboxes\Watermark\ApplyingRules();
		new Metaboxes\Watermark\Preview();
		new Metaboxes\Watermark\Placeholders();

		if ( current_user_can( 'apply_watermark' ) ) {
			new Metaboxes\Attachment\Watermarks();
		}

	}

	/**
	 * Initiates plugin
	 *
	 * @action  init
	 *
	 * @return  void
	 */
	public function init() {

		add_rewrite_tag( '%easy_watermark_preview%', '([^./-]+)' );
		add_rewrite_tag( '%format%', '(jpg|png)' );
		add_rewrite_tag( '%watermark_id%', '([0-9]+)' );
		add_rewrite_tag( '%image_size%', '([^./-]+)' );

		add_rewrite_rule(
			'easy-watermark-preview/([^/.-]+)-([0-9]+)-([^/.]+)?',
			'index.php?easy_watermark_preview=$matches[1]&watermark_id=$matches[2]&image_size=$matches[3]',
			'top'
		);

		add_rewrite_rule(
			'easy-watermark-preview/([^/.-]+)-([0-9]+)?',
			'index.php?easy_watermark_preview=$matches[1]&watermark_id=$matches[2]',
			'top'
		);

		$last_version = get_option( $this->slug . '-version' );
		if ( $this->version !== $last_version ) {
			// Version has changed. Update.
			$settings = Settings::get();
			Installer::update( $last_version, $settings->get_settings() );
		}

		if ( ! get_option( 'easy-watermark-first-booted' ) ) {
			flush_rewrite_rules();
			update_option( 'easy-watermark-first-booted', true );
		}

	}

	/**
	 * Returns plugin name
	 *
	 * @return string
	 */
	public function get_name() {
		return $this->name;
	}

	/**
	 * Returns plugin slug
	 *
	 * @return string
	 */
	public function get_slug() {
		return $this->slug;
	}

	/**
	 * Returns plugin version
	 *
	 * @return string
	 */
	public function get_version() {
		return $this->version;
	}

	/**
	 * Returns plugin version
	 *
	 * @return string
	 */
	public function get_watermark_handler() {

		if ( ! $this->watermark_handler ) {
			$this->watermark_handler = new Handler();
		}

		return $this->watermark_handler;

	}

	/**
	 * Destructor
	 */
	public function __destruct() {
		$this->unhook();
	}
}
