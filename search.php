<?php
/**
 * Search results template.
 *
 * @package xBack
 */

defined( 'ABSPATH' ) || exit;

get_header();

$xback_idx   = 0;
$xback_query = get_search_query();
?>
<div class="xb-container xb-layout">
	<main id="xb-main" class="xb-main" role="main" tabindex="-1">
		<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

		<header class="xb-archive-header xb-surface">
			<h1 class="xb-archive-title">
				<?php
				printf(
					/* translators: %s: search query */
					esc_html__( 'Search Results for &ldquo;%s&rdquo;', 'xback' ),
					esc_html( $xback_query )
				);
				?>
			</h1>
			<div class="xb-search-header-form">
				<?php get_search_form(); ?>
			</div>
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
				<h2 class="xb-empty-title"><?php esc_html_e( 'No matching results found', 'xback' ); ?></h2>
				<p><?php esc_html_e( 'Try refining your keywords or return to the homepage to explore recent articles.', 'xback' ); ?></p>
				<p>
					<a class="xb-btn xb-btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<?php esc_html_e( 'Back to Homepage', 'xback' ); ?>
					</a>
				</p>
			</section>
		<?php endif; ?>
	</main>

	<?php get_sidebar(); ?>
</div>
<?php
get_footer();
