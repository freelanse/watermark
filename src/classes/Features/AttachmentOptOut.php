<?php
/**
 * Per-image automatic watermark exclusion.
 *
 * @package watermark-khilinski
 */

namespace Khilinski\Watermark\Features;

/**
 * Adds an opt-out setting to attachment details.
 */
class AttachmentOptOut {

	/**
	 * Attachment meta key.
	 *
	 * @var string
	 */
	const META_KEY = '_khw_skip_auto_watermark';

	/**
	 * Register attachment form callbacks.
	 */
	public function __construct() {
		add_filter( 'attachment_fields_to_edit', array( $this, 'add_attachment_field' ), 10, 2 );
		add_filter( 'attachment_fields_to_save', array( $this, 'save_attachment_field' ), 10, 2 );
	}

	/**
	 * Add the automatic watermark exclusion checkbox to image details.
	 *
	 * @param array   $form_fields Attachment form fields.
	 * @param WP_Post $post        Attachment post.
	 * @return array
	 */
	public function add_attachment_field( $form_fields, $post ) {
		if ( ! is_object( $post ) || empty( $post->ID ) || ! wp_attachment_is_image( $post->ID ) ) {
			return $form_fields;
		}

		if ( ! current_user_can( 'edit_post', $post->ID ) ) {
			return $form_fields;
		}

		$skip_auto_watermark = '1' === (string) get_post_meta( $post->ID, self::META_KEY, true );
		$field_name          = 'attachments[' . absint( $post->ID ) . '][khw_skip_auto_watermark]';
		$field_html          = sprintf(
			'<input type="hidden" name="%1$s" value="0" /><label><input type="checkbox" name="%1$s" value="1" %2$s /> %3$s</label>',
			esc_attr( $field_name ),
			checked( $skip_auto_watermark, true, false ),
			esc_html__( 'Do not apply automatic watermarks to this image', 'watermark-khilinski' )
		);

		$form_fields['khw_skip_auto_watermark'] = array(
			'label' => esc_html__( 'Automatic watermark', 'watermark-khilinski' ),
			'input' => 'html',
			'html'  => $field_html,
			'helps' => esc_html__( 'This setting is also inherited by cropped or edited copies of this image.', 'watermark-khilinski' ),
		);

		return $form_fields;
	}

	/**
	 * Save the per-image automatic watermark exclusion setting.
	 *
	 * @param array $post       Attachment data.
	 * @param array $attachment Submitted attachment fields.
	 * @return array
	 */
	public function save_attachment_field( $post, $attachment ) {
		if ( empty( $post['ID'] ) || ! is_array( $attachment ) || ! array_key_exists( 'khw_skip_auto_watermark', $attachment ) ) {
			return $post;
		}

		$attachment_id = absint( $post['ID'] );

		if ( ! current_user_can( 'edit_post', $attachment_id ) ) {
			return $post;
		}

		$skip = '1' === (string) $attachment['khw_skip_auto_watermark'];
		update_post_meta( $attachment_id, self::META_KEY, $skip ? '1' : '0' );

		return $post;
	}
}
