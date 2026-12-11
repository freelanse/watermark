<?php
/**
 * Hooks class
 *
 * @package watermark-khilinski
 */

namespace Khilinski\Watermark\Watermark;

use Khilinski\Watermark\AttachmentProcessor;
use Khilinski\Watermark\Metaboxes\Attachment\Watermarks;
use Khilinski\Watermark\Traits\Hookable;

/**
 * Hooks class
 */
class Hooks {

	use Hookable;

	/**
	 * Watermark Handler instance
	 *
	 * @var Handler
	 */
	private $handler;

	/**
	 * Source attachment currently being edited through the REST API.
	 *
	 * WordPress 7.2 creates a new attachment for edits initiated from Gutenberg.
	 * This ID lets the metadata filter inherit the original upload decision.
	 *
	 * @var int
	 */
	private $edited_source_attachment_id = 0;

	/**
	 * Constructor
	 *
	 * @param Handler $handler Handler instance.
	 */
	public function __construct( $handler ) {

		$this->hook();

		$this->handler = $handler;

	}

	/**
	 * Cleans backup on attachment removal
	 *
	 * @action delete_attachment
	 *
	 * @param  integer $attachment_id Image attachment ID.
	 * @return void
	 */
	public function delete_attachment( $attachment_id ) {

		$has_backup = get_post_meta( $attachment_id, '_ew_has_backup', true );

		if ( '1' === $has_backup ) {
			$this->handler->clean_backup( $attachment_id );
		}

	}

	/**
	 * Detects a REST image-edit request before WordPress creates the new attachment.
	 *
	 * @filter rest_request_before_callbacks
	 *
	 * @param mixed           $response  Current response, if already set.
	 * @param array           $handler   Matched REST route handler.
	 * @param WP_REST_Request $request   REST request.
	 * @return mixed
	 */
	public function rest_request_before_callbacks( $response, $handler, $request ) {

		$this->edited_source_attachment_id = 0;

		if ( ! is_object( $request ) || ! method_exists( $request, 'get_route' ) || ! method_exists( $request, 'get_method' ) ) {
			return $response;
		}

		if ( 'POST' !== strtoupper( $request->get_method() ) ) {
			return $response;
		}

		$route = $request->get_route();

		if ( preg_match( '#^/wp/v2/media/([0-9]+)/edit/?$#', $route, $matches ) ) {
			$this->edited_source_attachment_id = absint( $matches[1] );
		}

		return $response;

	}

	/**
	 * Clears the REST image-edit context after WordPress has finished the request.
	 *
	 * @filter rest_request_after_callbacks
	 *
	 * @param mixed           $response Current response.
	 * @param array           $handler  Matched REST route handler.
	 * @param WP_REST_Request $request  REST request.
	 * @return mixed
	 */
	public function rest_request_after_callbacks( $response, $handler, $request ) {

		$this->edited_source_attachment_id = 0;

		return $response;

	}

	/**
	 * Stores the auto watermark choice made during a REST media upload.
	 *
	 * WordPress 7.2 can finalize a client-side media upload in a separate
	 * REST request. The final request may not contain the custom uploader
	 * parameter, so keep the original choice and upload mode on the attachment.
	 *
	 * @action rest_insert_attachment
	 *
	 * @param WP_Post         $attachment Attachment object.
	 * @param WP_REST_Request $request    REST request.
	 * @param bool            $creating   Whether the attachment is being created.
	 * @return void
	 */
	public function rest_insert_attachment( $attachment, $request, $creating ) {

		if ( ! $creating || ! is_object( $request ) || ! method_exists( $request, 'get_param' ) ) {
			return;
		}

		$auto_watermark = $request->get_param( 'auto_watermark' );

		if ( null !== $auto_watermark ) {
			$auto_watermark = filter_var( $auto_watermark, FILTER_VALIDATE_BOOLEAN );
			update_post_meta( $attachment->ID, '_ew_auto_watermark', $auto_watermark ? '1' : '0' );
		}

		// WordPress 7.2+ creates image sizes in the browser and finalizes them later.
		if ( false === $request->get_param( 'generate_sub_sizes' ) ) {
			update_post_meta( $attachment->ID, '_ew_client_side_upload', '1' );
		}

	}

	/**
	 * Applies watermarks after upload.
	 *
	 * @filter wp_generate_attachment_metadata
	 *
	 * @param  array   $metadata      Attachment metadata.
	 * @param  integer $attachment_id Attachment ID.
	 * @param  string  $context       Metadata context: create or update.
	 * @return array
	 */
	public function wp_generate_attachment_metadata( $metadata, $attachment_id, $context = 'create' ) {

		$auto_watermark = null;

		// phpcs:disable WordPress.Security.NonceVerification.Recommended
		if ( isset( $_REQUEST['auto_watermark'] ) && is_scalar( $_REQUEST['auto_watermark'] ) ) {
			$auto_watermark = filter_var( wp_unslash( $_REQUEST['auto_watermark'] ), FILTER_VALIDATE_BOOLEAN );
			update_post_meta( $attachment_id, '_ew_auto_watermark', $auto_watermark ? '1' : '0' );
		}
		// phpcs:enable

		// Gutenberg image edits in WordPress 7.2 create a new attachment.
		// Inherit the explicit choice from the image being edited before deciding
		// whether to apply a watermark to the generated attachment.
		if (
			$this->edited_source_attachment_id > 0
			&& $this->edited_source_attachment_id !== (int) $attachment_id
		) {
			$source_choice = get_post_meta( $this->edited_source_attachment_id, '_ew_auto_watermark', true );
			$source_skip   = get_post_meta( $this->edited_source_attachment_id, '_khw_skip_auto_watermark', true );

			if ( '1' === (string) $source_choice || '0' === (string) $source_choice ) {
				$auto_watermark = '1' === (string) $source_choice;
				update_post_meta( $attachment_id, '_ew_auto_watermark', (string) $source_choice );
			}

			if ( '1' === (string) $source_skip ) {
				update_post_meta( $attachment_id, '_khw_skip_auto_watermark', '1' );
			}
		}

		// A per-image exclusion always wins over global and upload-level settings.
		if ( '1' === (string) get_post_meta( $attachment_id, '_khw_skip_auto_watermark', true ) ) {
			if ( 'update' === $context ) {
				delete_post_meta( $attachment_id, '_ew_client_side_upload' );
			}

			return $metadata;
		}

		// Reuse the choice from the initial request when WordPress finalizes the upload.
		if ( null === $auto_watermark ) {
			$saved_choice = get_post_meta( $attachment_id, '_ew_auto_watermark', true );

			if ( '1' === (string) $saved_choice || '0' === (string) $saved_choice ) {
				$auto_watermark = '1' === (string) $saved_choice;
			}
		}

		// Keep the original Khilinski Watermark behavior for upload sources without a choice.
		if ( null === $auto_watermark ) {
			$auto_watermark = true;
		}

		$auto_watermark = (bool) apply_filters( 'watermark-khilinski/should_apply_auto_watermark', $auto_watermark, $attachment_id, $metadata, $context );

		if ( ! $auto_watermark ) {
			if ( 'update' === $context ) {
				delete_post_meta( $attachment_id, '_ew_client_side_upload' );
			}

			return $metadata;
		}

		// Do not watermark the original before browser-generated sizes are finalized.
		$is_client_side_upload = '1' === get_post_meta( $attachment_id, '_ew_client_side_upload', true );

		if ( $is_client_side_upload && 'create' === $context ) {
			return $metadata;
		}

		$all_watermarks = $this->handler->get_watermarks();

		$watermarks = [];

		foreach ( $all_watermarks as $watermark ) {
			if ( ! $watermark->auto_add ) {
				continue;
			}

			if ( ! $watermark->auto_add_all && ! current_user_can( 'apply_watermark' ) ) {
				continue;
			}

			$mime_type = get_post_mime_type( $attachment_id );

			if ( ! in_array( $mime_type, $watermark->image_types, true ) ) {
				continue;
			}

			$attachment = get_post( $attachment_id );

			if ( $attachment->post_parent > 0 ) {
				$post_type = get_post_type( $attachment->post_parent );
			} else {
				$post_type = 'unattached';
			}

			if ( ! in_array( $post_type, $watermark->post_types, true ) ) {
				continue;
			}

			$watermarks[] = $watermark;
		}

		$this->handler->apply_watermarks( $attachment_id, $watermarks, $metadata );

		if ( 'update' === $context ) {
			delete_post_meta( $attachment_id, '_ew_client_side_upload' );
		}

		return $metadata;

	}

	/**
	 * Filters the attachment data prepared for JavaScript.
	 *
	 * @filter wp_prepare_attachment_for_js
	 *
	 * @param array       $response   Array of prepared attachment data.
	 * @param WP_Post     $attachment Attachment object.
	 * @param array|false $meta       Array of attachment meta data, or false if there is none.
	 */
	public function wp_prepare_attachment_for_js( $response, $attachment, $meta ) {
		$response['nonces']['watermark'] = wp_create_nonce( 'watermark' );
		$response['usedAsWatermark']     = get_post_meta( $attachment->ID, '_ew_used_as_watermark', true ) ? true : false;
		$response['hasBackup']           = get_post_meta( $attachment->ID, '_ew_has_backup', true ) ? true : false;

		return $response;
	}

	/**
	 * Adds bulk actions
	 *
	 * @filter bulk_actions-upload
	 *
	 * @param array $bulk_actions Bulk actions.
	 * @return array
	 */
	public function bulk_actions( $bulk_actions ) {
		$bulk_actions['watermark'] = __( 'Watermark', 'watermark-khilinski' );
		$bulk_actions['restore']   = __( 'Restore original images', 'watermark-khilinski' );

		return $bulk_actions;
	}

	/**
	 * Destructor
	 */
	public function __destruct() {
		$this->unhook();
	}
}
