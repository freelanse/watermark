<?php
/**
 * Abstract placeholder
 *
 * @package watermark-khilinski
 */

namespace Khilinski\Watermark\Placeholders\User;

use Khilinski\Watermark\Placeholders\Abstracts\StringPlaceholder;

/**
 * Abstract placeholder
 */
class UserRole extends StringPlaceholder {

	/**
	 * Constructor
	 *
	 * @return void
	 */
	public function __construct() {

		$this->slug    = 'user_role';
		$this->name    = __( 'User role', 'watermark-khilinski' );
		$this->example = __( 'Subscriber', 'watermark-khilinski' );

	}

	/**
	 * Resolves placeholder
	 *
	 * @param  Resolver $resolver Placeholders resolver instance.
	 * @return string
	 */
	public function resolve( $resolver ) {

		$user = wp_get_current_user();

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
