<?php
/**
 * Small compatibility helpers.
 *
 * @package watermark-khilinski
 */

/**
 * Checks whether DocHooks are available in the runtime.
 *
 * @return bool
 */
function khw_dochooks_enabled() {
	if ( ! class_exists( 'KhilinskiWatermarkDocHookTest' ) ) {
		/**
		 * Runtime test class for DocHooks.
		 */
		class KhilinskiWatermarkDocHookTest {
			/**
			 * Test method.
			 *
			 * @action test 10
			 * @return void
			 */
			public function test_method() {}
		}
	}

	$reflector = new ReflectionObject( new KhilinskiWatermarkDocHookTest() );

	foreach ( $reflector->getMethods() as $method ) {
		$doc = $method->getDocComment();
		return (bool) strpos( $doc, '@action' );
	}

	return false;
}

/**
 * Returns the number of published watermark posts safely.
 *
 * The count can be requested while WordPress is still initializing or if
 * another plugin interferes with post type registration. Avoid assuming
 * that wp_count_posts() always contains a publish property.
 *
 * @return int
 */
function khw_get_watermarks_count() {
	if ( ! post_type_exists( 'watermark' ) ) {
		return 0;
	}

	$counts = wp_count_posts( 'watermark' );

	if ( ! is_object( $counts ) || ! isset( $counts->publish ) ) {
		return 0;
	}

	return (int) $counts->publish;
}

