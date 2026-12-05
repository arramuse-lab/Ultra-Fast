<?php
/**
 * Primary sidebar template.
 *
 * Respects Appearance -> Ultra Fast Settings sidebar position ('right', 'left', 'none').
 *
 * @package Ultra Fast
 */

defined( 'ABSPATH' ) || exit;

$ultra_fast_opts = ultra_fast_get_options();
if ( 'none' === $ultra_fast_opts['sidebar_position'] ) {
	return;
}
?>
<aside id="uf-sidebar" class="uf-sidebar" role="complementary" aria-label="<?php esc_attr_e( 'Sidebar', 'ultra-fast' ); ?>">
	<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
		<?php dynamic_sidebar( 'sidebar-1' ); ?>
	<?php else : ?>
		<section class="uf-widget uf-surface">
			<h2 class="uf-widget-title"><?php esc_html_e( 'Search', 'ultra-fast' ); ?></h2>
			<?php get_search_form(); ?>
		</section>

		<?php
		$ultra_fast_recent = new WP_Query(
			array(
				'post_type'           => 'post',
				'posts_per_page'      => 4,
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			)
		);
		if ( $ultra_fast_recent->have_posts() ) :
			?>
			<section class="uf-widget uf-surface">
				<h2 class="uf-widget-title"><?php esc_html_e( 'Recent Articles', 'ultra-fast' ); ?></h2>
				<ul class="uf-mini-list">
					<?php
					while ( $ultra_fast_recent->have_posts() ) :
						$ultra_fast_recent->the_post();
						?>
						<li class="uf-mini-item">
							<?php if ( has_post_thumbnail() ) : ?>
								<a class="uf-mini-thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
									<?php
									the_post_thumbnail(
										'ultra-fast-thumb',
										array(
											'loading'  => 'lazy',
											'decoding' => 'async',
										)
									);
									?>
								</a>
							<?php endif; ?>
							<div class="uf-mini-body">
								<a class="uf-mini-title" href="<?php the_permalink(); ?>"><?php echo esc_html( ultra_fast_get_post_title() ); ?></a>
								<time class="uf-mini-date" datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( '' ) ); ?></time>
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
		$ultra_fast_cats = get_categories(
			array(
				'orderby'    => 'count',
				'order'      => 'DESC',
				'number'     => 8,
				'hide_empty' => true,
			)
		);
		if ( ! empty( $ultra_fast_cats ) ) :
			?>
			<section class="uf-widget uf-surface">
				<h2 class="uf-widget-title"><?php esc_html_e( 'Topics', 'ultra-fast' ); ?></h2>
				<ul class="uf-topic-list">
					<?php foreach ( $ultra_fast_cats as $ultra_fast_cat ) : ?>
						<li>
							<a class="uf-topic-chip" href="<?php echo esc_url( get_category_link( $ultra_fast_cat->term_id ) ); ?>">
								<span><?php echo esc_html( $ultra_fast_cat->name ); ?></span>
								<span class="uf-topic-count"><?php echo esc_html( (string) $ultra_fast_cat->count ); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</section>
		<?php endif; ?>
	<?php endif; ?>

	<?php
	$ultra_fast_sidebar_socials = ultra_fast_get_social_links();
	if ( ! empty( $ultra_fast_opts['show_contact_widget'] ) && ( ultra_fast_has_contact_info() || ! empty( $ultra_fast_sidebar_socials ) ) ) :
		?>
		<section class="uf-widget uf-surface uf-sidebar-contact">
			<h2 class="uf-widget-title"><?php esc_html_e( 'Contact &amp; Follow', 'ultra-fast' ); ?></h2>
			<?php ultra_fast_render_contact_details( true ); ?>
			<?php if ( ! empty( $ultra_fast_sidebar_socials ) ) : ?>
				<div class="uf-sidebar-social">
					<?php ultra_fast_render_social_menu(); ?>
				</div>
			<?php endif; ?>
		</section>
	<?php endif; ?>
</aside>
