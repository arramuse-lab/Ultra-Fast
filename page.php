<?php
/**
 * Static page template.
 *
 * @package xBack
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="xb-container xb-layout">
	<main id="xb-main" class="xb-main" role="main" tabindex="-1">
		<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( array( 'xb-single-article', 'xb-surface' ) ); ?>>
				<header class="xb-entry-header">
					<h1 class="xb-entry-title"><?php echo esc_html( xback_get_post_title() ); ?></h1>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="xb-entry-hero">
						<?php
						the_post_thumbnail(
							'xback-hero',
							array(
								'loading'       => 'eager',
								'decoding'      => 'sync',
								'fetchpriority' => 'high',
								'class'         => 'xb-hero-img',
							)
						);
						?>
					</figure>
				<?php endif; ?>

				<div class="entry-content xb-entry-content">
					<?php
					the_content();

					wp_link_pages(
						array(
							'before'      => '<nav class="xb-page-links" aria-label="' . esc_attr__( 'Page sections', 'xback' ) . '"><span class="xb-page-links-label">' . esc_html__( 'Pages:', 'xback' ) . '</span>',
							'after'       => '</nav>',
							'link_before' => '<span class="xb-page-link-num">',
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
