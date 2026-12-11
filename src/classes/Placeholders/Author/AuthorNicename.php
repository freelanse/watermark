<?php
/**
 * Abstract placeholder
 *
 * @package watermark-khilinski
 */

namespace Khilinski\Watermark\Placeholders\Author;

use Khilinski\Watermark\Placeholders\Abstracts\StringPlaceholder;

/**
 * Abstract placeholder
 */
class AuthorNicename extends StringPlaceholder {

	/**
	 * Constructor
	 *
	 * @return void
	 */
	public function __construct() {

		$this->slug    = 'author_nicename';
		$this->name    = __( 'Author nicename', 'watermark-khilinski' );
		$this->example = __( 'Johhnie', 'watermark-khilinski' );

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

		$user = get_user_by( 'id', $resolver->get_attachment()->post_author );
		return $user->user_nicename;

	}
}
