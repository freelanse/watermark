<?php
/**
 * Metabox class
 *
 * @package watermark-khilinski
 */

namespace Khilinski\Watermark\Metaboxes\Watermark;

use Khilinski\Watermark\Metaboxes\WatermarkMetabox;

/**
 * Metabox class
 */
class Submitdiv extends WatermarkMetabox {

	/**
	 * Inits metabox
	 *
	 * @return void
	 */
	public function init() {
		$this->id       = 'submitdiv';
		$this->title    = __( 'Save', 'watermark-khilinski' );
		$this->position = 'side';
		$this->hide     = false;
	}

	/**
	 * Metabox setup
	 *
	 * @action do_meta_boxes
	 *
	 * @return void
	 */
	public function setup() {
		remove_meta_box( 'submitdiv', 'watermark', 'side' );
		remove_meta_box( 'slugdiv', 'watermark', 'normal' );

		parent::setup();
	}
}
