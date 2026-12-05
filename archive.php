<?php
/**
 * Archive template (categories, tags, taxonomies, date, and author archives).
 *
 * @package Ultra Fast
 */

defined( 'ABSPATH' ) || exit;

get_header();

$ultra_fast_idx = 0;
?>
<div class="uf-container uf-layout">
	<main id="uf-main" class="uf-main" role="main" tabindex="-1">
		<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

		<header class="uf-archive-header uf-surface">
			<?php the_archive_title( '<h1 class="uf-archive-title">', '</h1>' ); ?>
			<?php the_archive_description( '<div class="uf-archive-desc">', '</div>' ); ?>
		</header>

		<?php if ( have_posts() ) : ?>
			<div class="uf-post-stream">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part(
						'template-parts/post-card',
						null,
						array(
							'is_lcp' => ( 0 === $ultra_fast_idx ),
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
				<h2 class="uf-empty-title"><?php esc_html_e( 'No articles in this archive', 'ultra-fast' ); ?></h2>
				<p><?php esc_html_e( 'Try another topic or search for a keyword below.', 'ultra-fast' ); ?></p>
				<?php get_search_form(); ?>
			</section>
		<?php endif; ?>
	</main>

	<?php get_sidebar(); ?>
</div>
<?php
get_footer();
