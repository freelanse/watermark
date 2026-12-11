<?php
/**
 * Applying rules metabox
 *
 * @package watermark-khilinski
 */

?>
<div class="applying-rules-metabox">
	<table class="form-table">
		<tbody>
			<tr valign="top">
				<th scope="row"><?php esc_html_e( 'Image sizes', 'watermark-khilinski' ); ?></th>
				<td>
					<ul>
						<?php foreach ( $available_image_sizes as $size => $label ) : ?>
							<li>
								<label for="image-size-<?php echo esc_attr( $size ); ?>">
									<input id="image-size-<?php echo esc_attr( $size ); ?>" type="checkbox" name="watermark[image_sizes][]" value="<?php echo esc_attr( $size ); ?>" <?php checked( in_array( $size, $image_sizes, true ) ); ?> /> <?php echo esc_html( $label ); ?>
								</label>
							</li>
						<?php endforeach; ?>
					</ul>
					<p class="description"><?php esc_html_e( 'Select which image sizes should be watermarked', 'watermark-khilinski' ); ?></p>
				</td>
			</tr>
		</tbody>
	</table>
	<h3><?php esc_html_e( 'Auto Watermark', 'watermark-khilinski' ); ?></h3>
	<p><?php esc_html_e( 'Auto Watermark option allows to apply watermark automatically during image upload. Below you can configure this behavior.', 'watermark-khilinski' ); ?></p>
	<table class="form-table">
		<tbody>
			<tr valign="top">
				<th scope="row"><?php esc_html_e( 'Auto Watermark', 'watermark-khilinski' ); ?></th>
				<td>
					<label for="watermark-autoadd">
						<input id="watermark-autoadd" name="watermark[auto_add]" type="checkbox" value="1" <?php checked( $auto_add ); ?> /> <?php esc_html_e( 'Automatically apply this watermark during image upload', 'watermark-khilinski' ); ?>
					</label>
				</td>
			</tr>
			<tr valign="top" class="hidden">
				<th scope="row"><?php esc_html_e( 'Image types', 'watermark-khilinski' ); ?></th>
				<td>
					<ul>
						<?php foreach ( $available_mime_types as $type => $label ) : ?>
							<li>
								<label for="image-type-<?php echo esc_attr( $type ); ?>">
									<input id="image-type-<?php echo esc_attr( $type ); ?>" type="checkbox" name="watermark[image_types][]" value="<?php echo esc_attr( $type ); ?>" <?php checked( in_array( $type, $image_types, true ) ); ?> /> <?php echo esc_html( $label ); ?>
								</label>
							</li>
						<?php endforeach; ?>
					</ul>
					<p class="description"><?php esc_html_e( 'Select which image types should be automatically watermarked', 'watermark-khilinski' ); ?></p>
				</td>
			</tr>
			<tr valign="top" class="hidden">
				<th scope="row"><?php esc_html_e( 'Post types', 'watermark-khilinski' ); ?></th>
				<td>
					<ul>
						<li>
							<label for="post-type-unattached">
								<input class="khw-post-type" id="post-type-unattached" type="checkbox" name="watermark[post_types][]" value="unattached" <?php checked( in_array( 'unattached', $post_types, true ) ); ?> /> <?php esc_html_e( 'Unattached Images', 'watermark-khilinski' ); ?>
								<span class="description">(<?php esc_html_e( 'uploaded through the media library page', 'watermark-khilinski' ); ?>)</span>
							</label>
						</li>
						<?php foreach ( $available_post_types as $post_type => $params ) : ?>
							<?php if ( post_type_supports( $post_type, 'editor' ) || post_type_supports( $post_type, 'thumbnail' ) ) : ?>
								<li>
									<label for="post-type-<?php echo esc_attr( $post_type ); ?>">
										<input class="khw-post-type" id="post-type-<?php echo esc_attr( $post_type ); ?>" type="checkbox" name="watermark[post_types][]" value="<?php echo esc_attr( $post_type ); ?>" <?php checked( in_array( $post_type, $post_types, true ) ); ?> /> <?php echo esc_html( $params->labels->name ); ?>
									</label>
								</li>
							<?php endif; ?>
						<?php endforeach; ?>
					</ul>
					<p class="description"><?php esc_html_e( 'Select what post type attachments should be automatically watermarked', 'watermark-khilinski' ); ?></p>
				</td>
			</tr>
			<tr valign="top">
				<th scope="row"><?php esc_html_e( 'Allow for all users', 'watermark-khilinski' ); ?></th>
				<td>
					<label for="watermark-autoadd-all">
						<input id="watermark-autoadd-all" name="watermark[auto_add_all]" type="checkbox" value="1" <?php checked( '1', $auto_add_all ); ?> /> <?php esc_html_e( 'Check this to enable Auto Watermark for all users', 'watermark-khilinski' ); ?>
					</label>
					<p class="description"><?php esc_html_e( 'If unchecked, Auto Watermark function will depend on the role settings.', 'watermark-khilinski' ); ?></p>
				</td>
			</tr>
		</tbody>
	</table>
</div>
