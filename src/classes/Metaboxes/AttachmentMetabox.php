<?php
/**
 * Metabox class
 *
 * @package watermark-khilinski
 */

namespace Khilinski\Watermark\Metaboxes;

use Khilinski\Watermark\Traits\Hookable;

/**
 * Metabox class
 */
abstract class AttachmentMetabox extends Metabox {

	use Hookable;

	/**
	 * Post type
	 *
	 * @var  string
	 */
	protected $post_type = 'attachment';
}
