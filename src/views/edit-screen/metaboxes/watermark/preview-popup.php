<?php
/**
 * Preview metabox popup
 *
 * @package watermark-khilinski
 */

?>
<div class="khw-preview-popup">
	<div tabindex="0" class="media-modal">
		<button type="button" class="media-modal-close"><span class="media-modal-icon"><span class="screen-reader-text"><?php esc_html_e( 'Close media panel', 'watermark-khilinski' ); ?></span></span></button>
		<div class="media-modal-content">
			<div class="media-frame mode-select hide-menu">
				<div class="media-frame-title"><h1><?php esc_html_e( 'Watermark preview', 'watermark-khilinski' ); ?></h1></div>

				<div class="media-frame-content" data-columns="10">
					<?php foreach ( $images as $src => $label ) : ?>
						<h2><?php echo esc_html( $label ); ?></h2>
						<img src="<?php echo esc_attr( $src ); ?>" />
					<?php endforeach; ?>
				</div>

			</div>
		</div>
	</div>
	<div class="media-modal-backdrop"></div>
</div>
