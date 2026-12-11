<?php
/**
 * Image helper
 *
 * @package watermark-khilinski
 */

namespace Khilinski\Watermark\Helpers;

/**
 * Image helper
 */
class Image {
	/**
	 * Returns all registered image sizes
	 *
	 * @return array
	 */
	public static function get_available_sizes() {
		global $_wp_additional_image_sizes;

		$size_names = apply_filters( 'image_size_names_choose', [
			'thumbnail'    => __( 'Thumbnail', 'watermark-khilinski' ),
			'medium'       => __( 'Medium', 'watermark-khilinski' ),
			'medium_large' => __( 'Intermediate', 'watermark-khilinski' ),
			'large'        => __( 'Large', 'watermark-khilinski' ),
			'full'         => __( 'Full Size', 'watermark-khilinski' ),
		] );

		$available_sizes = get_intermediate_image_sizes();
		array_push( $available_sizes, 'full' );

		$sizes = [];
		foreach ( $available_sizes as $size ) {
			if ( array_key_exists( $size, $size_names ) ) {
				$sizes[ $size ] = $size_names[ $size ];
			} else {
				$sizes[ $size ] = $size;
			}
		}

		return $sizes;
	}

	/**
	 * Returns available mime types
	 *
	 * @return array
	 */
	public static function get_available_mime_types() {
		$types = [
			'image/jpeg' => 'JPEG',
			'image/png'  => 'PNG',
			'image/gif'  => 'GIF',
		];

		if ( function_exists( 'imagecreatefromwebp' ) && function_exists( 'imagewebp' ) ) {
			$types['image/webp'] = 'WebP';
		}

		if ( function_exists( 'imagecreatefromavif' ) && function_exists( 'imageavif' ) ) {
			$types['image/avif'] = 'AVIF';
		}

		return $types;
	}
}
