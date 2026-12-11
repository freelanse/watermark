<?php
/**
 * Abstract placeholder
 *
 * @package watermark-khilinski
 */

namespace Khilinski\Watermark\Placeholders\Blog;

use Khilinski\Watermark\Placeholders\Abstracts\EmailPlaceholder;

/**
 * Abstract placeholder
 */
class AdminEmail extends EmailPlaceholder {

	/**
	 * Constructor
	 *
	 * @return void
	 */
	public function __construct() {

		$this->slug    = 'admin_email';
		$this->name    = __( 'Admin email', 'watermark-khilinski' );
		$this->example = __( 'admin@example.com', 'watermark-khilinski' );

	}

	/**
	 * Resolves placeholder
	 *
	 * @param  Resolver $resolver Placeholders resolver instance.
	 * @return string
	 */
	public function resolve( $resolver ) {
		return get_bloginfo( 'admin_email' );
	}
}
