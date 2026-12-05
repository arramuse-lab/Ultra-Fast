<?php
/**
 * Archive template (categories, tags, taxonomies, date, and author archives).
 *
 * @package xBack
 */

defined( 'ABSPATH' ) || exit;

get_header();

$xback_idx = 0;
?>
<div class="xb-container xb-layout">
	<main id="xb-main" class="xb-main" role="main" tabindex="-1">
		<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

		<header class="xb-archive-header xb-surface">
			<?php the_archive_title( '<h1 class="xb-archive-title">', '</h1>' ); ?>
			<?php the_archive_description( '<div class="xb-archive-desc">', '</div>' ); ?>
		</header>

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
				<h2 class="xb-empty-title"><?php esc_html_e( 'No articles in this archive', 'xback' ); ?></h2>
				<p><?php esc_html_e( 'Try another topic or search for a keyword below.', 'xback' ); ?></p>
				<?php get_search_form(); ?>
			</section>
		<?php endif; ?>
	</main>

	<?php get_sidebar(); ?>
</div>
<?php
get_footer();
