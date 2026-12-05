<?php
/**
 * Accessible breadcrumb navigation template part.
 *
 * @package Ultra Fast
 */

defined( 'ABSPATH' ) || exit;

$ultra_fast_opts = ultra_fast_get_options();
if ( empty( $ultra_fast_opts['show_breadcrumbs'] ) ) {
	return;
}

$ultra_fast_items = ultra_fast_get_breadcrumb_items();
if ( empty( $ultra_fast_items ) ) {
	return;
}

$ultra_fast_svg = ultra_fast_allowed_svg_tags();
?>
<nav class="uf-breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'ultra-fast' ); ?>">
	<ol class="uf-breadcrumb-list">
		<?php foreach ( $ultra_fast_items as $ultra_fast_idx => $ultra_fast_item ) : ?>
			<li class="uf-breadcrumb-item">
				<?php if ( $ultra_fast_idx > 0 ) : ?>
					<span class="uf-breadcrumb-sep" aria-hidden="true">
						<?php echo wp_kses( ultra_fast_icon_svg( 'chevron-right' ), $ultra_fast_svg ); ?>
					</span>
				<?php endif; ?>
				<?php if ( ! empty( $ultra_fast_item['current'] ) || empty( $ultra_fast_item['url'] ) ) : ?>
					<span class="uf-breadcrumb-current" aria-current="page"><?php echo esc_html( $ultra_fast_item['label'] ); ?></span>
				<?php else : ?>
					<a href="<?php echo esc_url( $ultra_fast_item['url'] ); ?>"><?php echo esc_html( $ultra_fast_item['label'] ); ?></a>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ol>
</nav>
