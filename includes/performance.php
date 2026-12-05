<?php
/**
 * Opt-in WordPress head and non-singular core block CSS trimming.
 *
 * Strictly opt-in via Settings -> Ultra Fast Companion and isolated from the theme.
 *
 * @package Ultra_Fast_Companion
 */

defined( 'ABSPATH' ) || exit;

/**
 * Remove legacy emoji scripts/styles and unnecessary head tags when opted in.
 */
function ultra_fast_companion_trim_head_bloat() {
	$opts = ultra_fast_companion_get_options();
	if ( empty( $opts['perf_disable_emojis'] ) ) {
		return;
	}

	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );

	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head', 10 );
}
add_action( 'init', 'ultra_fast_companion_trim_head_bloat' );

/**
 * Dequeue unused core block CSS on non-singular front-end pages when opted in.
 */
function ultra_fast_companion_trim_non_singular_block_css() {
	if ( is_admin() || is_singular() ) {
		return;
	}

	$opts = ultra_fast_companion_get_options();
	if ( empty( $opts['perf_trim_block_css'] ) ) {
		return;
	}

	$handles = array(
		'wp-block-library',
		'wp-block-library-theme',
		'wc-blocks-style',
		'classic-theme-styles',
		'global-styles',
	);

	foreach ( $handles as $handle ) {
		wp_dequeue_style( $handle );
	}
}
add_action( 'wp_enqueue_scripts', 'ultra_fast_companion_trim_non_singular_block_css', 100 );
