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
class Alignment extends WatermarkMetabox {

	/**
	 * Inits metabox
	 *
	 * @return void
	 */
	public function init() {
		$this->id    = 'alignment';
		$this->title = __( 'Alignment', 'watermark-khilinski' );
	}
}
