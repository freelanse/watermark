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
class AuthorRole extends StringPlaceholder {

	/**
	 * Constructor
	 *
	 * @return void
	 */
	public function __construct() {

		$this->slug    = 'author_role';
		$this->name    = __( 'Author role', 'watermark-khilinski' );
		$this->example = __( 'Subscriber', 'watermark-khilinski' );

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

		$roles = array_map(
			function ( $role ) {
				$role_object = get_role( $role );
				return translate_user_role( ucfirst( $role_object->name ) );
			},
			$user->roles
		);

		return implode( ', ', $roles );

	}
}
