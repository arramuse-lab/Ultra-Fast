<?php
/**
 * Accessible search form template with declarative WebMCP attributes.
 *
 * @package xBack
 */

defined( 'ABSPATH' ) || exit;

$xback_form_id = wp_unique_id( 'xb-search-' );
$xback_svg     = xback_allowed_svg_tags();
?>
<form
	role="search"
	method="get"
	class="xb-search-form"
	action="<?php echo esc_url( home_url( '/' ) ); ?>"
	toolname="search_site_content"
	tooldescription="<?php esc_attr_e( 'Search published articles and pages on this website by keyword.', 'xback' ); ?>"
>
	<label class="screen-reader-text" for="<?php echo esc_attr( $xback_form_id ); ?>">
		<?php esc_html_e( 'Search for:', 'xback' ); ?>
	</label>
	<input
		type="search"
		id="<?php echo esc_attr( $xback_form_id ); ?>"
		class="xb-search-input"
		placeholder="<?php esc_attr_e( 'Search articles&hellip;', 'xback' ); ?>"
		value="<?php echo esc_attr( get_search_query() ); ?>"
		name="s"
		required
	/>
	<button type="submit" class="xb-search-submit" aria-label="<?php esc_attr_e( 'Submit search', 'xback' ); ?>">
		<?php echo wp_kses( xback_icon_svg( 'search' ), $xback_svg ); ?>
		<span class="xb-search-submit-text"><?php esc_html_e( 'Search', 'xback' ); ?></span>
	</button>
</form>
