<?php
/**
 * LCP-aware editorial post card template part.
 *
 * @package xBack
 */

defined( 'ABSPATH' ) || exit;

$xback_is_lcp    = ! empty( $args['is_lcp'] );
$xback_is_sticky = is_sticky() && is_home() && ! is_paged();
$xback_cats      = get_the_category();
$xback_thumb_att = $xback_is_lcp
	? array(
		'loading'       => 'eager',
		'decoding'      => 'sync',
		'fetchpriority' => 'high',
		'class'         => 'xb-card-img',
	)
	: array(
		'loading'  => 'lazy',
		'decoding' => 'async',
		'class'    => 'xb-card-img',
	);

$xback_card_classes = array( 'xb-card', 'xb-surface' );
if ( $xback_is_lcp ) {
	$xback_card_classes[] = 'xb-card-lead';
}
if ( ! has_post_thumbnail() ) {
	$xback_card_classes[] = 'xb-card-no-media';
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( $xback_card_classes ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="xb-card-media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php the_post_thumbnail( 'xback-card', $xback_thumb_att ); ?>
		</a>
	<?php endif; ?>

	<div class="xb-card-body">
		<div class="xb-card-meta-top">
			<?php if ( $xback_is_sticky ) : ?>
				<span class="xb-badge xb-badge-sticky"><?php esc_html_e( 'Featured', 'xback' ); ?></span>
			<?php endif; ?>

			<?php if ( ! empty( $xback_cats ) && ! is_wp_error( $xback_cats ) ) : ?>
				<a class="xb-cat-link" href="<?php echo esc_url( get_category_link( $xback_cats[0]->term_id ) ); ?>">
					<?php echo esc_html( $xback_cats[0]->name ); ?>
				</a>
			<?php endif; ?>
		</div>

		<h2 class="xb-card-title">
			<a href="<?php the_permalink(); ?>"><?php echo esc_html( xback_get_post_title() ); ?></a>
		</h2>

		<div class="xb-card-excerpt">
			<?php the_excerpt(); ?>
		</div>

		<footer class="xb-card-footer">
			<div class="xb-card-meta">
				<a class="xb-card-date-link" href="<?php the_permalink(); ?>">
					<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
						<?php echo esc_html( get_the_date( '' ) ); ?>
					</time>
				</a>
				<span class="xb-meta-dot" aria-hidden="true">&middot;</span>
				<span class="xb-reading-time"><?php echo esc_html( xback_estimate_reading_time() ); ?></span>
			</div>

			<a class="xb-read-more" href="<?php the_permalink(); ?>">
				<?php esc_html_e( 'Read article', 'xback' ); ?>
			</a>
		</footer>
	</div>
</article>
