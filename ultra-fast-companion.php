<?php
/**
 * Plugin Name:       Ultra Fast Companion
 * Plugin URI:        https://github.com/arramuse-lab/Ultra-Fast
 * Description:       Optional theme-agnostic companion plugin providing Technical SEO, connected Schema.org @graph JSON-LD with 5-plugin Auto-Yield, WooCommerce MerchantReturnPolicy, dynamic /llms.txt for AI crawlers, and opt-in head/CSS trimming.
 * Version:           1.0.0
 * Requires at least: 6.4
 * Requires PHP:      7.4
 * Author:            Arramuse Lab
 * Author URI:        https://github.com/arramuse-lab
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       ultra-fast-companion
 * Domain Path:       /languages
 *
 * @package Ultra_Fast_Companion
 */

defined( 'ABSPATH' ) || exit;

define( 'ULTRA_FAST_COMPANION_VERSION', '1.0.0' );
define( 'ULTRA_FAST_COMPANION_FILE', __FILE__ );
define( 'ULTRA_FAST_COMPANION_DIR', plugin_dir_path( __FILE__ ) );

/**
 * Load companion plugin textdomain.
 */
function ultra_fast_companion_load_textdomain() {
	load_plugin_textdomain(
		'ultra-fast-companion',
		false,
		dirname( plugin_basename( ULTRA_FAST_COMPANION_FILE ) ) . '/languages'
	);
}
add_action( 'init', 'ultra_fast_companion_load_textdomain' );

require_once ULTRA_FAST_COMPANION_DIR . 'includes/settings.php';
require_once ULTRA_FAST_COMPANION_DIR . 'includes/seo.php';
require_once ULTRA_FAST_COMPANION_DIR . 'includes/agentic.php';
require_once ULTRA_FAST_COMPANION_DIR . 'includes/performance.php';

/**
 * Add direct Settings link to the Plugins list table.
 *
 * @param array<int, string> $links Existing plugin action links.
 * @return array<int, string>
 */
function ultra_fast_companion_action_links( $links ) {
	$settings_link = '<a href="' . esc_url( admin_url( 'options-general.php?page=ultra-fast-companion' ) ) . '">' . esc_html__( 'Settings', 'ultra-fast-companion' ) . '</a>';
	array_unshift( $links, $settings_link );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( ULTRA_FAST_COMPANION_FILE ), 'ultra_fast_companion_action_links' );
