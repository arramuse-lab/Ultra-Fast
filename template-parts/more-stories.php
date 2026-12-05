<?php
/**
 * "More Stories" editorial showcase band displayed above the footer on single posts.
 *
 * @package xBack
 */

defined( 'ABSPATH' ) || exit;

$xback_opts = xback_get_options();
if ( empty( $xback_opts['show_more_stories'] ) ) {
	return;
}

$xback_current_id = get_queried_object_id();
$xback_stories    = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => 3,
		'post__not_in'        => $xback_current_id ? array( $xback_current_id ) : array(),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);

if ( ! $xback_stories->have_posts() ) {
	return;
}
?>
<section class="xb-more-stories" aria-labelledby="xb-more-stories-heading">
	<div class="xb-container">
		<div class="xb-section-head">
			<h2 id="xb-more-stories-heading" class="xb-section-title"><?php esc_html_e( 'More Stories', 'xback' ); ?></h2>
			<a class="xb-section-link" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/' ) ); ?>">
				<?php esc_html_e( 'View all articles', 'xback' ); ?>
			</a>
		</div>

		<div class="xb-stories-grid">
			<?php
			while ( $xback_stories->have_posts() ) :
				$xback_stories->the_post();
				$xback_story_cats = get_the_category();
				?>
				<article class="xb-story-card xb-surface">
					<?php if ( has_post_thumbnail() ) : ?>
						<a class="xb-story-media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
							<?php
							the_post_thumbnail(
								'xback-card',
								array(
									'loading'  => 'lazy',
									'decoding' => 'async',
									'class'    => 'xb-story-img',
								)
							);
							?>
						</a>
					<?php endif; ?>
					<div class="xb-story-body">
						<?php if ( ! empty( $xback_story_cats ) && ! is_wp_error( $xback_story_cats ) ) : ?>
							<span class="xb-cat-label"><?php echo esc_html( $xback_story_cats[0]->name ); ?></span>
						<?php endif; ?>
						<h3 class="xb-story-title">
							<a href="<?php the_permalink(); ?>"><?php echo esc_html( xback_get_post_title() ); ?></a>
						</h3>
						<a class="xb-card-date-link" href="<?php the_permalink(); ?>">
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
