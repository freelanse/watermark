<?php
/**
 * Abstract placeholder
 *
 * @package watermark-khilinski
 */

namespace Khilinski\Watermark\Placeholders\Attachment;

use Khilinski\Watermark\Placeholders\Abstracts\StringPlaceholder;

/**
 * Abstract placeholder
 */
class AttachmentTitle extends StringPlaceholder {

	/**
	 * Constructor
	 *
	 * @return void
	 */
	public function __construct() {

		$this->slug    = 'attachment_title';
		$this->name    = __( 'Attachment title', 'watermark-khilinski' );
		$this->example = __( 'Forest landscape', 'watermark-khilinski' );

	}

	/**
	 * Tells whether placeholder is valid
	 *
	 * @param  Resolver $resolver Placeholders resolver instance.
	 * @return boolean
	 */
	public function is_valid( $resolver ) {
		return (bool) $resolver->get_attachment();
	}

	/**
	 * Resolves placeholder
	 *
	 * @param  Resolver $resolver Placeholders resolver instance.
	 * @return string
	 */
	public function resolve( $resolver ) {
		return $resolver->get_attachment()->post_title;
	}
}
