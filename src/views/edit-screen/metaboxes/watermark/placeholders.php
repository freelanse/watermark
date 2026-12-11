<?php
/**
 * Placeholders metabox
 *
 * @package watermark-khilinski
 */

?>
<div class="placeholders-metabox">
	<input type="text" name="khw-search-placeholders" placeholder="<?php esc_attr_e( 'Search placeholders', 'watermark-khilinski' ); ?>" class="widefat khw-search-placeholders" autocomplete="off" id="khw-search-placeholders">
	<ul class="placeholders-list">
		<?php foreach ( $placeholders as $placeholder ) : ?>
			<li>
				<div class="help">
					<span class="question-mark">?</span>
					<div class="description">
						<div class="description-content">
							<label><?php esc_html_e( 'Example:', 'watermark-khilinski' ); ?></label>
							<span class="example"><?php echo esc_html( $placeholder->get_example() ); ?></span>
							<i>(<?php echo esc_html( $placeholder->get_value_type() ); ?>)</i>
						</div>
					</div>
				</div>
				<label><?php echo esc_html( $placeholder->get_name() ); ?></label>
				<code data-clipboard-text="<?php echo esc_attr( $placeholder->get_code() ); ?>"><?php echo esc_html( $placeholder->get_code() ); ?></code>
			</li>
		<?php endforeach; ?>
	</ul>
</div>
