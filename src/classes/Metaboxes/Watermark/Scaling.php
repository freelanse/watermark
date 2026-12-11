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
class Scaling extends WatermarkMetabox {

	/**
	 * Inits metabox
	 *
	 * @return void
	 */
	public function init() {
		$this->id    = 'scaling';
		$this->title = __( 'Scaling', 'watermark-khilinski' );
	}
}
