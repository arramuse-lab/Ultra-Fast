<?php
/**
 * Static page template.
 *
 * @package Ultra Fast
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="uf-container uf-layout">
	<main id="uf-main" class="uf-main" role="main" tabindex="-1">
		<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( array( 'uf-single-article', 'uf-surface' ) ); ?>>
				<header class="uf-entry-header">
					<h1 class="uf-entry-title"><?php echo esc_html( ultra_fast_get_post_title() ); ?></h1>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="uf-entry-hero">
						<?php
						the_post_thumbnail(
							'ultra-fast-hero',
							array(
								'loading'       => 'eager',
								'decoding'      => 'sync',
								'fetchpriority' => 'high',
								'class'         => 'uf-hero-img',
							)
						);
						?>
					</figure>
				<?php endif; ?>

				<div class="entry-content uf-entry-content">
					<?php
					the_content();

					wp_link_pages(
						array(
							'before'      => '<nav class="uf-page-links" aria-label="' . esc_attr__( 'Page sections', 'ultra-fast' ) . '"><span class="uf-page-links-label">' . esc_html__( 'Pages:', 'ultra-fast' ) . '</span>',
							'after'       => '</nav>',
							'link_before' => '<span class="uf-page-link-num">',
							'link_after'  => '</span>',
						)
					);
					?>
				</div>
			</article>

			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
		endwhile;
		?>
	</main>

	<?php get_sidebar(); ?>
</div>
<?php
get_footer();
