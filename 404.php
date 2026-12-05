<?php
/**
 * 404 Not Found template.
 *
 * @package Ultra Fast
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="uf-container uf-layout uf-layout-centered">
	<main id="uf-main" class="uf-main" role="main" tabindex="-1">
		<section class="uf-404 uf-surface">
			<p class="uf-404-code" aria-hidden="true">404</p>
			<h1 class="uf-404-title"><?php esc_html_e( 'Page Not Found', 'ultra-fast' ); ?></h1>
			<p class="uf-404-desc">
				<?php esc_html_e( 'The page you requested could not be found. It may have moved, or the link may be out of date.', 'ultra-fast' ); ?>
			</p>
			<div class="uf-404-search">
				<?php get_search_form(); ?>
			</div>
			<p>
				<a class="uf-btn uf-btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php esc_html_e( 'Return to Homepage', 'ultra-fast' ); ?>
				</a>
			</p>
		</section>
	</main>
</div>
<?php
get_footer();
