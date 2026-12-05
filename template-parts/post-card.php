<?php
/**
 * LCP-aware editorial post card template part.
 *
 * @package Ultra Fast
 */

defined( 'ABSPATH' ) || exit;

$ultra_fast_is_lcp    = ! empty( $args['is_lcp'] );
$ultra_fast_is_sticky = is_sticky() && is_home() && ! is_paged();
$ultra_fast_cats      = get_the_category();
$ultra_fast_thumb_att = $ultra_fast_is_lcp
	? array(
		'loading'       => 'eager',
		'decoding'      => 'sync',
		'fetchpriority' => 'high',
		'class'         => 'uf-card-img',
	)
	: array(
		'loading'  => 'lazy',
		'decoding' => 'async',
		'class'    => 'uf-card-img',
	);

$ultra_fast_card_classes = array( 'uf-card', 'uf-surface' );
if ( $ultra_fast_is_lcp ) {
	$ultra_fast_card_classes[] = 'uf-card-lead';
}
if ( ! has_post_thumbnail() ) {
	$ultra_fast_card_classes[] = 'uf-card-no-media';
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( $ultra_fast_card_classes ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="uf-card-media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php the_post_thumbnail( 'ultra-fast-card', $ultra_fast_thumb_att ); ?>
		</a>
	<?php endif; ?>

	<div class="uf-card-body">
		<div class="uf-card-meta-top">
			<?php if ( $ultra_fast_is_sticky ) : ?>
				<span class="uf-badge uf-badge-sticky"><?php esc_html_e( 'Featured', 'ultra-fast' ); ?></span>
			<?php endif; ?>

			<?php if ( ! empty( $ultra_fast_cats ) && ! is_wp_error( $ultra_fast_cats ) ) : ?>
				<a class="uf-cat-link" href="<?php echo esc_url( get_category_link( $ultra_fast_cats[0]->term_id ) ); ?>">
					<?php echo esc_html( $ultra_fast_cats[0]->name ); ?>
				</a>
			<?php endif; ?>
		</div>

		<h2 class="uf-card-title">
			<a href="<?php the_permalink(); ?>"><?php echo esc_html( ultra_fast_get_post_title() ); ?></a>
		</h2>

		<div class="uf-card-excerpt">
			<?php the_excerpt(); ?>
		</div>

		<footer class="uf-card-footer">
			<div class="uf-card-meta">
				<a class="uf-card-date-link" href="<?php the_permalink(); ?>">
					<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
						<?php echo esc_html( get_the_date( '' ) ); ?>
					</time>
				</a>
				<span class="uf-meta-dot" aria-hidden="true">&middot;</span>
				<span class="uf-reading-time"><?php echo esc_html( ultra_fast_estimate_reading_time() ); ?></span>
			</div>

			<a class="uf-read-more" href="<?php the_permalink(); ?>">
				<?php esc_html_e( 'Read article', 'ultra-fast' ); ?>
			</a>
		</footer>
	</div>
</article>
