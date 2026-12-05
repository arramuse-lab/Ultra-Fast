<?php
/**
 * Ultra Fast theme bootstrap.
 *
 * Keeps functions.php strictly thin by delegating all theme modules to inc/.
 *
 * @package Ultra Fast
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'ULTRA_FAST_VERSION' ) ) {
	define( 'ULTRA_FAST_VERSION', wp_get_theme( get_template() )->get( 'Version' ) );
}

require_once get_template_directory() . '/inc/settings.php';
require_once get_template_directory() . '/inc/setup.php';
require_once get_template_directory() . '/inc/breadcrumbs.php';
require_once get_template_directory() . '/inc/performance.php';
require_once get_template_directory() . '/inc/block-styles-patterns.php';
require_once get_template_directory() . '/inc/admin-notice.php';
