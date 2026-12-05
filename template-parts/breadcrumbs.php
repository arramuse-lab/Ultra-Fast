<?php
/**
 * Accessible breadcrumb navigation template part.
 *
 * @package xBack
 */

defined( 'ABSPATH' ) || exit;

$xback_opts = xback_get_options();
if ( empty( $xback_opts['show_breadcrumbs'] ) ) {
	return;
}

$xback_items = xback_get_breadcrumb_items();
if ( empty( $xback_items ) ) {
	return;
}

$xback_svg = xback_allowed_svg_tags();
?>
<nav class="xb-breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'xback' ); ?>">
	<ol class="xb-breadcrumb-list">
		<?php foreach ( $xback_items as $xback_idx => $xback_item ) : ?>
			<li class="xb-breadcrumb-item">
				<?php if ( $xback_idx > 0 ) : ?>
					<span class="xb-breadcrumb-sep" aria-hidden="true">
						<?php echo wp_kses( xback_icon_svg( 'chevron-right' ), $xback_svg ); ?>
					</span>
				<?php endif; ?>
				<?php if ( ! empty( $xback_item['current'] ) || empty( $xback_item['url'] ) ) : ?>
					<span class="xb-breadcrumb-current" aria-current="page"><?php echo esc_html( $xback_item['label'] ); ?></span>
				<?php else : ?>
					<a href="<?php echo esc_url( $xback_item['url'] ); ?>"><?php echo esc_html( $xback_item['label'] ); ?></a>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ol>
</nav>
