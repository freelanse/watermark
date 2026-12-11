<?php
/**
 * Settings class
 *
 * @package watermark-khilinski
 */

namespace Khilinski\Watermark\Dashboard;

use Khilinski\Watermark\Core\View;
use Khilinski\Watermark\Settings\Settings as SettingsAPI;

/**
 * Settings class
 */
class Settings extends Page {

	/**
	 * Constructor
	 */
	public function __construct() {
		$this->permission = 'manage_options';
		parent::__construct( __( 'Settings', 'watermark-khilinski' ), 'settings', 80 );
	}

	/**
	 * Prepares arguments for view
	 *
	 * @filter easy-watermark/dashboard/settings/view-args
	 *
	 * @param  array $args View args.
	 * @return array
	 */
	public function view_args( $args ) {
		return [
			'sections' => SettingsAPI::get()->get_sections(),
		];
	}
}
