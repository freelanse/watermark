<?php
/**
 * Dashboard page wrap
 *
 * @package watermark-khilinski
 */

$base_url = admin_url( 'tools.php?page=watermark-khilinski' );

?>
<div class="wrap khw-wrap">
	<h1><?php esc_html_e( 'Khilinski Watermark', 'watermark-khilinski' ); ?></h1>
	<hr class="wp-header-end" />

	<?php if ( count( $tabs ) ) : ?>
		<h2 class="nav-tab-wrapper">
		<?php foreach ( $tabs as $tab => $data ) : ?>
			<a class="nav-tab<?php echo ( $tab === $current_tab ) ? ' nav-tab-active' : null; ?>" data-tab="<?php echo esc_attr( $tab ); ?>" href="<?php echo esc_url( add_query_arg( [ 'tab' => $tab ], $base_url ) ); ?>"><?php echo esc_html( $data['title'] ); ?></a>
		<?php endforeach; ?>
		</h2>
	<?php endif; ?>

	<?php echo $content // phpcs:ignore ?>
	<?php do_action( "easy-watermark/dashboard/{$current_tab}/content" ); ?>
	<?php do_action( 'easy-watermark/dashboard/content', $current_tab ); ?>

</div>
