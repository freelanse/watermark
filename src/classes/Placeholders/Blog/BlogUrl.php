<?php
/**
 * Abstract placeholder
 *
 * @package watermark-khilinski
 */

namespace Khilinski\Watermark\Placeholders\Blog;

use Khilinski\Watermark\Placeholders\Abstracts\UrlPlaceholder;

/**
 * Abstract placeholder
 */
class BlogUrl extends UrlPlaceholder {

	/**
	 * Constructor
	 *
	 * @return void
	 */
	public function __construct() {

		$this->slug    = 'blog_url';
		$this->name    = __( 'Blog URL', 'watermark-khilinski' );
		$this->example = __( 'http://example.com', 'watermark-khilinski' );

	}

	/**
	 * Resolves placeholder
	 *
	 * @param  Resolver $resolver Placeholders resolver instance.
	 * @return string
	 */
	public function resolve( $resolver ) {
		return home_url();
	}
}
