<?php
/**
 * Primary sidebar template.
 *
 * Respects Appearance -> xBack Settings sidebar position ('right', 'left', 'none').
 *
 * @package xBack
 */

defined( 'ABSPATH' ) || exit;

$xback_opts = xback_get_options();
if ( 'none' === $xback_opts['sidebar_position'] ) {
	return;
}
?>
<aside id="xb-sidebar" class="xb-sidebar" role="complementary" aria-label="<?php esc_attr_e( 'Sidebar', 'xback' ); ?>">
	<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
		<?php dynamic_sidebar( 'sidebar-1' ); ?>
	<?php else : ?>
		<section class="xb-widget xb-surface">
			<h2 class="xb-widget-title"><?php esc_html_e( 'Search', 'xback' ); ?></h2>
			<?php get_search_form(); ?>
		</section>

		<?php
		$xback_recent = new WP_Query(
			array(
				'post_type'           => 'post',
				'posts_per_page'      => 4,
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			)
		);
		if ( $xback_recent->have_posts() ) :
			?>
			<section class="xb-widget xb-surface">
				<h2 class="xb-widget-title"><?php esc_html_e( 'Recent Articles', 'xback' ); ?></h2>
				<ul class="xb-mini-list">
					<?php
					while ( $xback_recent->have_posts() ) :
						$xback_recent->the_post();
						?>
						<li class="xb-mini-item">
							<?php if ( has_post_thumbnail() ) : ?>
								<a class="xb-mini-thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
									<?php
									the_post_thumbnail(
										'xback-thumb',
										array(
											'loading'  => 'lazy',
											'decoding' => 'async',
										)
									);
									?>
								</a>
							<?php endif; ?>
							<div class="xb-mini-body">
								<a class="xb-mini-title" href="<?php the_permalink(); ?>"><?php echo esc_html( xback_get_post_title() ); ?></a>
								<time class="xb-mini-date" datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( '' ) ); ?></time>
							</div>
						</li>
					<?php endwhile; ?>
				</ul>
			</section>
			<?php
			wp_reset_postdata();
		endif;
		?>

		<?php
		$xback_cats = get_categories(
			array(
				'orderby'    => 'count',
				'order'      => 'DESC',
				'number'     => 8,
				'hide_empty' => true,
			)
		);
		if ( ! empty( $xback_cats ) ) :
			?>
			<section class="xb-widget xb-surface">
				<h2 class="xb-widget-title"><?php esc_html_e( 'Topics', 'xback' ); ?></h2>
				<ul class="xb-topic-list">
					<?php foreach ( $xback_cats as $xback_cat ) : ?>
						<li>
							<a class="xb-topic-chip" href="<?php echo esc_url( get_category_link( $xback_cat->term_id ) ); ?>">
								<span><?php echo esc_html( $xback_cat->name ); ?></span>
								<span class="xb-topic-count"><?php echo esc_html( (string) $xback_cat->count ); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</section>
		<?php endif; ?>
	<?php endif; ?>
</aside>
