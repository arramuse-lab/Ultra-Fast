<?php
/**
 * Main index and blog listing template.
 *
 * @package xBack
 */

defined( 'ABSPATH' ) || exit;

get_header();

$xback_is_home_h1 = ( is_front_page() && is_home() && ! is_paged() );
$xback_idx        = 0;
?>
<div class="xb-container xb-layout">
	<main id="xb-main" class="xb-main" role="main" tabindex="-1">
		<?php if ( ! $xback_is_home_h1 ) : ?>
			<?php get_template_part( 'template-parts/breadcrumbs' ); ?>
			<header class="xb-archive-header xb-surface">
				<h1 class="xb-archive-title">
					<?php
					if ( is_home() && ! is_front_page() ) {
						single_post_title();
					} else {
						esc_html_e( 'Latest Articles', 'xback' );
					}
					?>
				</h1>
				<?php if ( is_paged() ) : ?>
					<p class="xb-archive-desc">
						<?php
						printf(
							/* translators: %d: current archive page number */
							esc_html__( 'Page %d', 'xback' ),
							(int) max( 1, get_query_var( 'paged' ) )
						);
						?>
					</p>
				<?php endif; ?>
			</header>
		<?php else : ?>
			<h2 class="screen-reader-text"><?php esc_html_e( 'Latest Articles', 'xback' ); ?></h2>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<div class="xb-post-stream">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part(
						'template-parts/post-card',
						null,
						array(
							'is_lcp' => ( 0 === $xback_idx ),
						)
					);
					++$xback_idx;
				endwhile;
				?>
			</div>

			<?php
			the_posts_pagination(
				array(
					'mid_size'  => 2,
					'prev_text' => esc_html__( 'Previous', 'xback' ),
					'next_text' => esc_html__( 'Next', 'xback' ),
				)
			);
			?>
		<?php else : ?>
			<section class="xb-empty-state xb-surface">
				<h2 class="xb-empty-title"><?php esc_html_e( 'Nothing published yet', 'xback' ); ?></h2>
				<p><?php esc_html_e( 'New articles will appear here once published. Try searching the archive below.', 'xback' ); ?></p>
				<?php get_search_form(); ?>
			</section>
		<?php endif; ?>
	</main>

	<?php get_sidebar(); ?>
</div>
<?php
get_footer();
