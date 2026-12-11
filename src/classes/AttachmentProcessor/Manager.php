<?php
/**
 * AttachmentProcessor Manager
 *
 * @package watermark-khilinski
 */

namespace Khilinski\Watermark\AttachmentProcessor;

use Khilinski\Watermark\Core\Manager as AbstractManager;
use Khilinski\Watermark\Core\Singleton;
use WP_Error;

/**
 * Manager class
 */
class Manager extends AbstractManager {

	/**
	 * Parent class for created objects
	 *
	 * @var string
	 */
	protected $parent_class = 'Khilinski\Watermark\AttachmentProcessor\AttachmentProcessor';

	/**
	 * Constructor
	 */
	protected function __construct() {

		$processors = [
			'gd' => [
				'label' => __( 'GD', 'watermark-khilinski' ),
				'class' => 'Khilinski\Watermark\\AttachmentProcessor\\AttachmentProcessorGD',
			],
		];

		$this->default_classes = apply_filters( 'easy-watermark/available-processors', $processors );

		$this->error_messages = [
			/* translators: %s: class name. */
			'invalid_class'        => __( 'Attachment processor class "%s" does not exist.', 'watermark-khilinski' ),
			/* translators: %1$s: child class name, %2$s: parent class name. */
			'invalid_class_parent' => __( 'Attachment processor "%1$s" must extend %2$s.', 'watermark-khilinski' ),
			/* translators: %s: object type. */
			'invalid_type'         => __( 'Attachment processor of type "%s" cannot be created.', 'watermark-khilinski' ),
		];

		parent::__construct();
	}
}
