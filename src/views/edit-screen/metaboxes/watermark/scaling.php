<?php
/**
 * Scaling metabox
 *
 * @package watermark-khilinski
 */

?>
<div class="scaling-metabox">
	<table class="form-table">
		<tbody>
			<tr valign="top">
				<th scope="row"><?php esc_html_e( 'Scaling mode', 'watermark-khilinski' ); ?></th>
				<td>
					<select name="watermark[scaling_mode]" id="watermark-scaling-mode">
						<option value="none" <?php selected( 'none', $scaling_mode ); ?>><?php esc_html_e( 'None', 'watermark-khilinski' ); ?></option>
						<option value="cover" <?php selected( 'cover', $scaling_mode ); ?>><?php esc_html_e( 'Cover', 'watermark-khilinski' ); ?></option>
						<option value="contain" <?php selected( 'contain', $scaling_mode ); ?>><?php esc_html_e( 'Contain', 'watermark-khilinski' ); ?></option>
						<option value="fit_to_width" <?php selected( 'fit_to_width', $scaling_mode ); ?>><?php esc_html_e( 'Fit to width', 'watermark-khilinski' ); ?></option>
						<option value="fit_to_height" <?php selected( 'fit_to_height', $scaling_mode ); ?>><?php esc_html_e( 'Fit to height', 'watermark-khilinski' ); ?></option>
					</select>
				</td>
			</tr>
			<tr valign="top" class="hidden show-for-all">
				<th scope="row"><?php esc_html_e( 'Scale down only', 'watermark-khilinski' ); ?></th>
				<td>
					<label for="scale-down-only">
						<input type="checkbox" id="scale-down-only" name="watermark[scale_down_only]" <?php checked( $scale_down_only ); ?> value="1" /> <?php esc_html_e( 'Check this option to scale watermark only if watermark image is larger than the image being watermarked.', 'watermark-khilinski' ); ?>
					</label>
					<p class="description"><?php esc_html_e( 'Note: if this option is not checked watermark image will also get scaled up on bigger images which might result in loss of quality/redability.', 'watermark-khilinski' ); ?></p>
				</td>
			</tr>
			<tr valign="top" class="hidden show-for-fit">
				<th scope="row"><?php esc_html_e( 'Scale', 'watermark-khilinski' ); ?></th>
				<td>
					<div class="form-field">
						<input size="3" type="number" name="watermark[scale]" value="<?php echo esc_attr( $scale ); ?>" />
						<div class="form-field-append">
							<span class="form-field-text"> %</span>
						</div>
					</div>
				</td>
			</tr>
		</tbody>
	</table>
</div>
