<?php
/**
 * "More Stories" editorial showcase band displayed above the footer on single posts.
 *
 * @package Ultra Fast
 */

defined( 'ABSPATH' ) || exit;

$ultra_fast_opts = ultra_fast_get_options();
if ( empty( $ultra_fast_opts['show_more_stories'] ) ) {
	return;
}

$ultra_fast_current_id = get_queried_object_id();
$ultra_fast_stories    = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => 3,
		'post__not_in'        => $ultra_fast_current_id ? array( $ultra_fast_current_id ) : array(),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);

if ( ! $ultra_fast_stories->have_posts() ) {
	return;
}
?>
<section class="uf-more-stories" aria-labelledby="uf-more-stories-heading">
	<div class="uf-container">
		<div class="uf-section-head">
			<h2 id="uf-more-stories-heading" class="uf-section-title"><?php esc_html_e( 'More Stories', 'ultra-fast' ); ?></h2>
			<a class="uf-section-link" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/' ) ); ?>">
				<?php esc_html_e( 'View all articles', 'ultra-fast' ); ?>
			</a>
		</div>

		<div class="uf-stories-grid">
			<?php
			while ( $ultra_fast_stories->have_posts() ) :
				$ultra_fast_stories->the_post();
				$ultra_fast_story_cats = get_the_category();
				?>
				<article class="uf-story-card uf-surface">
					<?php if ( has_post_thumbnail() ) : ?>
						<a class="uf-story-media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
							<?php
							the_post_thumbnail(
								'ultra-fast-card',
								array(
									'loading'  => 'lazy',
									'decoding' => 'async',
									'class'    => 'uf-story-img',
								)
							);
							?>
						</a>
					<?php endif; ?>
					<div class="uf-story-body">
						<?php if ( ! empty( $ultra_fast_story_cats ) && ! is_wp_error( $ultra_fast_story_cats ) ) : ?>
							<span class="uf-cat-label"><?php echo esc_html( $ultra_fast_story_cats[0]->name ); ?></span>
						<?php endif; ?>
						<h3 class="uf-story-title">
							<a href="<?php the_permalink(); ?>"><?php echo esc_html( ultra_fast_get_post_title() ); ?></a>
						</h3>
						<a class="uf-card-date-link" href="<?php the_permalink(); ?>">
							<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
								<?php echo esc_html( get_the_date( '' ) ); ?>
							</time>
						</a>
					</div>
				</article>
			<?php endwhile; ?>
		</div>
	</div>
</section>
<?php
wp_reset_postdata();
