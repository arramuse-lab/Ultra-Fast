<?php
/**
 * Accessible search form template with declarative WebMCP attributes.
 *
 * @package Ultra Fast
 */

defined( 'ABSPATH' ) || exit;

$ultra_fast_form_id = wp_unique_id( 'uf-search-' );
$ultra_fast_svg     = ultra_fast_allowed_svg_tags();
?>
<form
	role="search"
	method="get"
	class="uf-search-form"
	action="<?php echo esc_url( home_url( '/' ) ); ?>"
	toolname="search_site_content"
	tooldescription="<?php esc_attr_e( 'Search published articles and pages on this website by keyword.', 'ultra-fast' ); ?>"
>
	<label class="screen-reader-text" for="<?php echo esc_attr( $ultra_fast_form_id ); ?>">
		<?php esc_html_e( 'Search for:', 'ultra-fast' ); ?>
	</label>
	<input
		type="search"
		id="<?php echo esc_attr( $ultra_fast_form_id ); ?>"
		class="uf-search-input"
		placeholder="<?php esc_attr_e( 'Search articles&hellip;', 'ultra-fast' ); ?>"
		value="<?php echo esc_attr( get_search_query() ); ?>"
		name="s"
		required
	/>
	<button type="submit" class="uf-search-submit" aria-label="<?php esc_attr_e( 'Submit search', 'ultra-fast' ); ?>">
		<?php echo wp_kses( ultra_fast_icon_svg( 'search' ), $ultra_fast_svg ); ?>
		<span class="uf-search-submit-text"><?php esc_html_e( 'Search', 'ultra-fast' ); ?></span>
	</button>
</form>
