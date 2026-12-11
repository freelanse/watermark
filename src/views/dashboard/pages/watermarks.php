<?php
/**
 * Watermarks page content
 *
 * @package watermark-khilinski
 */

use Khilinski\Watermark\Features\WatermarkPreview;

?>
<div class="watermarks khw-grid">
	<?php foreach ( $watermarks as $watermark ) : ?>
		<div class="postbox item">
			<div class="inside">
				<?php /* translators: watermark name */ ?>
				<h3>
					<?php if ( current_user_can( 'edit_others_watermarks' ) || get_current_user_id() === (int) $watermark->post_author ) : ?>
						<?php /* translators: %s is watermark title */ ?>
						<a href="<?php echo esc_url( get_edit_post_link( $watermark->ID ) ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Edit “%s”', 'watermark-khilinski' ), $watermark->post_title ) ); ?>"><?php echo esc_html( $watermark->post_title ); ?></a>
					<?php else : ?>
						<?php echo esc_html( $watermark->post_title ); ?>
					<?php endif; ?>
				</h3>
				<div class="watermark-preview">
					<?php if ( 'image' === $watermark->type ) : ?>
						<?php $opacity = $watermark->opacity / 100; ?>
						<div class="image-wrap" style="opacity: <?php echo esc_attr( $opacity ); ?>">
							<?php echo wp_get_attachment_image( $watermark->attachment_id, 'full' ); ?>
						</div>
					<?php else : ?>
						<img src="<?php echo esc_url( WatermarkPreview::get_url( 'text', $watermark->ID ) ); ?>" />
					<?php endif; ?>
				</div>
				<div class="row-actions">
					<?php if ( current_user_can( 'edit_others_watermarks' ) || get_current_user_id() === (int) $watermark->post_author ) : ?>
						<?php /* translators: watermark name */ ?>
						<span class="edit"><a href="<?php echo esc_url( get_edit_post_link( $watermark->ID ) ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Edit “%s”', 'watermark-khilinski' ), $watermark->post_title ) ); ?>"><?php esc_html_e( 'Edit', 'watermark-khilinski' ); ?></a> | </span>
					<?php endif; ?>
					<?php if ( current_user_can( 'delete_others_watermarks' ) || get_current_user_id() === (int) $watermark->post_author ) : ?>
						<?php /* translators: watermark name */ ?>
						<span class="delete"><a href="<?php echo esc_url( get_delete_post_link( $watermark->ID, '', true ) ); ?>" class="submitdelete" data-watermark-name="<?php echo esc_attr( $watermark->post_title ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Permanently Delete “%s”', 'watermark-khilinski' ), $watermark->post_title ) ); ?>"><?php esc_html_e( 'Delete Permanently', 'watermark-khilinski' ); ?></a></span>
					<?php endif; ?>
				</div>
			</div>
		</div>
	<?php endforeach; ?>

	<?php if ( 2 > $watermarks_count && current_user_can( 'edit_watermarks' ) ) : ?>
		<div class="postbox item">
			<div class="inside">
				<a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=watermark' ) ); ?>" class="button button-primary button-hero"><?php esc_html_e( 'Add New Watermark', 'watermark-khilinski' ); ?></a>
			</div>
		</div>
	<?php endif; ?>
</div>
