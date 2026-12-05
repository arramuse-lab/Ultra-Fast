<?php
/**
 * 404 Not Found template.
 *
 * @package xBack
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="xb-container xb-layout xb-layout-centered">
	<main id="xb-main" class="xb-main" role="main" tabindex="-1">
		<section class="xb-404 xb-surface">
			<p class="xb-404-code" aria-hidden="true">404</p>
			<h1 class="xb-404-title"><?php esc_html_e( 'Page Not Found', 'xback' ); ?></h1>
			<p class="xb-404-desc">
				<?php esc_html_e( 'The page you requested could not be found. It may have moved, or the link may be out of date.', 'xback' ); ?>
			</p>
			<div class="xb-404-search">
				<?php get_search_form(); ?>
			</div>
			<p>
				<a class="xb-btn xb-btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php esc_html_e( 'Return to Homepage', 'xback' ); ?>
				</a>
			</p>
		</section>
	</main>
</div>
<?php
get_footer();
