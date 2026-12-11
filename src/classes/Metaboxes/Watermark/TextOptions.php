<?php
/**
 * Metabox class
 *
 * @package watermark-khilinski
 */

namespace Khilinski\Watermark\Metaboxes\Watermark;

use Khilinski\Watermark\Core\View;
use Khilinski\Watermark\Helpers\Text;
use Khilinski\Watermark\Metaboxes\WatermarkMetabox;
use Khilinski\Watermark\Watermark\Watermark;

/**
 * Metabox class
 */
class TextOptions extends WatermarkMetabox {

	/**
	 * Inits metabox
	 *
	 * @return void
	 */
	public function init() {
		$this->id    = 'text-options';
		$this->title = __( 'Text Options', 'watermark-khilinski' );
	}

	/**
	 * Prepares params for metabox view
	 *
	 * @param  array  $params Params.
	 * @param  object $post Current post.
	 * @return array
	 */
	public function prepare_params( $params, $post ) {
		$watermark = Watermark::get( $post );

		$params['available_fonts'] = Text::get_available_fonts();

		return array_merge( $params, $watermark->get_params() );
	}
}
