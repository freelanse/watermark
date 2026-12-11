<?php
/**
 * Lightweight singleton base used by plugin services.
 *
 * @package watermark-khilinski
 */

namespace Khilinski\Watermark\Core;

/**
 * Singleton base class.
 */
class Singleton {

	/**
	 * Object instances indexed by class name.
	 *
	 * @var array
	 */
	protected static $instances = array();

	/**
	 * Constructor.
	 */
	protected function __construct() {}

	/**
	 * Prevent cloning.
	 *
	 * @return void
	 */
	protected function __clone() {}

	/**
	 * Prevent unserializing singleton instances.
	 *
	 * @throws \Exception When called.
	 * @return void
	 */
	public function __wakeup() {
		throw new \Exception( 'Cannot unserialize singleton.' );
	}

	/**
	 * Retrieve the instance for the called class.
	 *
	 * @return static
	 */
	public static function get() {
		$class = get_called_class();
		$args  = func_get_args();

		if ( ! isset( self::$instances[ $class ] ) ) {
			self::$instances[ $class ] = new static( ...$args );
		}

		return self::$instances[ $class ];
	}
}
