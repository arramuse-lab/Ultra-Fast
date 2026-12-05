<?php
/**
 * Main index and blog listing template.
 *
 * @package Ultra Fast
 */

defined( 'ABSPATH' ) || exit;

get_header();

$ultra_fast_is_home_h1 = ( is_front_page() && is_home() && ! is_paged() );
$ultra_fast_idx        = 0;
?>
<div class="uf-container uf-layout">
	<main id="uf-main" class="uf-main" role="main" tabindex="-1">
		<?php if ( ! $ultra_fast_is_home_h1 ) : ?>
			<?php get_template_part( 'template-parts/breadcrumbs' ); ?>
			<header class="uf-archive-header uf-surface">
				<h1 class="uf-archive-title">
					<?php
					if ( is_home() && ! is_front_page() ) {
						single_post_title();
					} else {
						esc_html_e( 'Latest Articles', 'ultra-fast' );
					}
					?>
				</h1>
				<?php if ( is_paged() ) : ?>
					<p class="uf-archive-desc">
						<?php
						printf(
							/* translators: %d: current archive page number */
							esc_html__( 'Page %d', 'ultra-fast' ),
							(int) max( 1, get_query_var( 'paged' ) )
						);
						?>
					</p>
				<?php endif; ?>
			</header>
		<?php else : ?>
			<h2 class="screen-reader-text"><?php esc_html_e( 'Latest Articles', 'ultra-fast' ); ?></h2>
			<?php get_template_part( 'template-parts/featured-slideshow' ); ?>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<?php $ultra_fast_has_slider = $ultra_fast_is_home_h1 && ! empty( ultra_fast_get_options()['show_featured_slider'] ); ?>
			<div class="uf-post-stream">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part(
						'template-parts/post-card',
						null,
						array(
							'is_lcp' => ( ! $ultra_fast_has_slider && 0 === $ultra_fast_idx ),
						)
					);
					++$ultra_fast_idx;
				endwhile;
				?>
			</div>

			<?php
			the_posts_pagination(
				array(
					'mid_size'  => 2,
					'prev_text' => esc_html__( 'Previous', 'ultra-fast' ),
					'next_text' => esc_html__( 'Next', 'ultra-fast' ),
				)
			);
			?>
		<?php else : ?>
			<section class="uf-empty-state uf-surface">
				<h2 class="uf-empty-title"><?php esc_html_e( 'Nothing published yet', 'ultra-fast' ); ?></h2>
				<p><?php esc_html_e( 'New articles will appear here once published. Try searching the archive below.', 'ultra-fast' ); ?></p>
				<?php get_search_form(); ?>
			</section>
		<?php endif; ?>
	</main>

	<?php get_sidebar(); ?>
</div>
<?php
get_footer();
