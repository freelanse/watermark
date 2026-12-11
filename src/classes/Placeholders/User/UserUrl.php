<?php
/**
 * Abstract placeholder
 *
 * @package watermark-khilinski
 */

namespace Khilinski\Watermark\Placeholders\User;

use Khilinski\Watermark\Placeholders\Abstracts\UrlPlaceholder;

/**
 * Abstract placeholder
 */
class UserUrl extends UrlPlaceholder {

	/**
	 * Constructor
	 *
	 * @return void
	 */
	public function __construct() {

		$this->slug    = 'user_website';
		$this->name    = __( 'User website URL', 'watermark-khilinski' );
		$this->example = __( 'johndoe.com', 'watermark-khilinski' );

	}

	/**
	 * Resolves placeholder
	 *
	 * @param  Resolver $resolver Placeholders resolver instance.
	 * @return string
	 */
	public function resolve( $resolver ) {

		$user = wp_get_current_user();
		return $user->user_url;

	}
}
