<?php
/**
 * Accessible Featured Articles slideshow template part.
 *
 * Displays sticky posts first (backfilled with recent posts up to 4 slides)
 * with GPU-accelerated horizontal transitions, pause/play control, keyboard
 * arrows, touch swipe, and prefers-reduced-motion support.
 *
 * @package Ultra_Fast
 */

defined( 'ABSPATH' ) || exit;

$ultra_fast_opts = ultra_fast_get_options();
if ( empty( $ultra_fast_opts['show_featured_slider'] ) ) {
	return;
}

$ultra_fast_sticky = get_option( 'sticky_posts', array() );
$ultra_fast_sticky = is_array( $ultra_fast_sticky ) ? array_values( array_filter( array_map( 'absint', $ultra_fast_sticky ) ) ) : array();
$ultra_fast_ids    = array();

if ( ! empty( $ultra_fast_sticky ) ) {
	$ultra_fast_sticky_q = new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'post__in'            => $ultra_fast_sticky,
			'posts_per_page'      => 4,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
			'fields'              => 'ids',
		)
	);
	$ultra_fast_ids      = $ultra_fast_sticky_q->posts;
}

if ( count( $ultra_fast_ids ) < 4 ) {
	$ultra_fast_fill_q = new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'post__not_in'        => $ultra_fast_ids,
			'posts_per_page'      => 4 - count( $ultra_fast_ids ),
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
			'fields'              => 'ids',
		)
	);
	$ultra_fast_ids    = array_merge( $ultra_fast_ids, $ultra_fast_fill_q->posts );
}

if ( empty( $ultra_fast_ids ) ) {
	return;
}

$ultra_fast_slides = new WP_Query(
	array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'post__in'            => $ultra_fast_ids,
		'orderby'             => 'post__in',
		'posts_per_page'      => count( $ultra_fast_ids ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);

if ( ! $ultra_fast_slides->have_posts() ) {
	return;
}

$ultra_fast_svg         = ultra_fast_allowed_svg_tags();
$ultra_fast_slide_count = $ultra_fast_slides->post_count;
$ultra_fast_slide_idx   = 0;
?>
<section
	class="uf-featured-slider uf-surface"
	aria-roledescription="<?php esc_attr_e( 'carousel', 'ultra-fast' ); ?>"
	aria-label="<?php esc_attr_e( 'Featured Articles', 'ultra-fast' ); ?>"
	data-uf-slider
	data-autoplay="5500"
>
	<div class="uf-slider-viewport">
		<div class="uf-slider-track" data-uf-track>
			<?php
			while ( $ultra_fast_slides->have_posts() ) :
				$ultra_fast_slides->the_post();
				$ultra_fast_slide_cats = get_the_category();
				$ultra_fast_is_first   = ( 0 === $ultra_fast_slide_idx );
				$ultra_fast_img_attrs  = $ultra_fast_is_first
					? array(
						'loading'       => 'eager',
						'decoding'      => 'sync',
						'fetchpriority' => 'high',
						'class'         => 'uf-slide-img',
					)
					: array(
						'loading'  => 'lazy',
						'decoding' => 'async',
						'class'    => 'uf-slide-img',
					);
				?>
				<article
					class="uf-slide<?php echo has_post_thumbnail() ? '' : ' uf-slide-no-media'; ?>"
					role="group"
					aria-roledescription="<?php esc_attr_e( 'slide', 'ultra-fast' ); ?>"
					aria-label="<?php echo esc_attr( sprintf( /* translators: 1: slide number, 2: total slides */ __( '%1$d of %2$d', 'ultra-fast' ), $ultra_fast_slide_idx + 1, $ultra_fast_slide_count ) ); ?>"
					data-uf-slide
				>
					<?php if ( has_post_thumbnail() ) : ?>
						<a class="uf-slide-media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
							<?php the_post_thumbnail( 'ultra-fast-card', $ultra_fast_img_attrs ); ?>
						</a>
					<?php endif; ?>

					<div class="uf-slide-body">
						<div class="uf-card-meta-top">
							<span class="uf-badge uf-badge-sticky"><?php esc_html_e( 'Featured', 'ultra-fast' ); ?></span>
							<?php if ( ! empty( $ultra_fast_slide_cats ) && ! is_wp_error( $ultra_fast_slide_cats ) ) : ?>
								<a class="uf-cat-link" href="<?php echo esc_url( get_category_link( $ultra_fast_slide_cats[0]->term_id ) ); ?>">
									<?php echo esc_html( $ultra_fast_slide_cats[0]->name ); ?>
								</a>
							<?php endif; ?>
						</div>

						<h2 class="uf-slide-title">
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
								<?php esc_html_e( 'Read story', 'ultra-fast' ); ?>
							</a>
						</footer>
					</div>
				</article>
				<?php
				++$ultra_fast_slide_idx;
			endwhile;
			?>
		</div>
	</div>

	<?php if ( $ultra_fast_slide_count > 1 ) : ?>
		<div class="uf-slider-controls">
			<div class="uf-slider-dots" role="tablist" aria-label="<?php esc_attr_e( 'Choose a featured slide', 'ultra-fast' ); ?>">
				<?php for ( $ultra_fast_d = 0; $ultra_fast_d < $ultra_fast_slide_count; $ultra_fast_d++ ) : ?>
					<button
						type="button"
						class="uf-slider-dot<?php echo ( 0 === $ultra_fast_d ) ? ' is-active' : ''; ?>"
						data-uf-dot="<?php echo esc_attr( (string) $ultra_fast_d ); ?>"
						aria-label="<?php echo esc_attr( sprintf( /* translators: %d: slide number */ __( 'Show slide %d', 'ultra-fast' ), $ultra_fast_d + 1 ) ); ?>"
						aria-current="<?php echo ( 0 === $ultra_fast_d ) ? 'true' : 'false'; ?>"
					></button>
				<?php endfor; ?>
			</div>

			<div class="uf-slider-buttons">
				<button
					type="button"
					class="uf-slider-btn uf-slider-pause"
					data-uf-pause
					aria-pressed="false"
					aria-label="<?php esc_attr_e( 'Pause featured slideshow', 'ultra-fast' ); ?>"
				>
					<span data-uf-pause-label><?php esc_html_e( 'Pause', 'ultra-fast' ); ?></span>
				</button>
				<button
					type="button"
					class="uf-slider-btn"
					data-uf-prev
					aria-label="<?php esc_attr_e( 'Previous featured article', 'ultra-fast' ); ?>"
				>
					<?php echo wp_kses( ultra_fast_icon_svg( 'arrow-left' ), $ultra_fast_svg ); ?>
				</button>
				<button
					type="button"
					class="uf-slider-btn"
					data-uf-next
					aria-label="<?php esc_attr_e( 'Next featured article', 'ultra-fast' ); ?>"
				>
					<?php echo wp_kses( ultra_fast_icon_svg( 'arrow-right' ), $ultra_fast_svg ); ?>
				</button>
			</div>
		</div>
		<div class="uf-slider-progress" aria-hidden="true">
			<span class="uf-slider-progress-bar" data-uf-progress></span>
		</div>
	<?php endif; ?>
</section>
<?php
wp_reset_postdata();
