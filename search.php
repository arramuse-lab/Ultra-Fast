<?php
/**
 * Search results template.
 *
 * @package Ultra Fast
 */

defined( 'ABSPATH' ) || exit;

get_header();

$ultra_fast_idx   = 0;
$ultra_fast_query = get_search_query();
?>
<div class="uf-container uf-layout">
	<main id="uf-main" class="uf-main" role="main" tabindex="-1">
		<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

		<header class="uf-archive-header uf-surface">
			<h1 class="uf-archive-title">
				<?php
				printf(
					/* translators: %s: search query */
					esc_html__( 'Search Results for &ldquo;%s&rdquo;', 'ultra-fast' ),
					esc_html( $ultra_fast_query )
				);
				?>
			</h1>
			<div class="uf-search-header-form">
				<?php get_search_form(); ?>
			</div>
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
				<h2 class="uf-empty-title"><?php esc_html_e( 'No matching results found', 'ultra-fast' ); ?></h2>
				<p><?php esc_html_e( 'Try refining your keywords or return to the homepage to explore recent articles.', 'ultra-fast' ); ?></p>
				<p>
					<a class="uf-btn uf-btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<?php esc_html_e( 'Back to Homepage', 'ultra-fast' ); ?>
					</a>
				</p>
			</section>
		<?php endif; ?>
	</main>

	<?php get_sidebar(); ?>
</div>
<?php
get_footer();
