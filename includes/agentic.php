<?php
/**
 * Dynamic /llms.txt Markdown endpoint for Agentic Browsing and LLM crawlers.
 *
 * Automatically yields if a physical llms.txt file exists in ABSPATH.
 *
 * @package Ultra_Fast_Companion
 */

defined( 'ABSPATH' ) || exit;

/**
 * Intercept /llms.txt requests cleanly on parse_request priority 1.
 */
function ultra_fast_companion_serve_llms_txt() {
	$opts = ultra_fast_companion_get_options();
	if ( empty( $opts['llms_enabled'] ) ) {
		return;
	}

	if ( file_exists( ABSPATH . 'llms.txt' ) ) {
		return;
	}

	$raw_uri  = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
	$req_path = (string) wp_parse_url( $raw_uri, PHP_URL_PATH );
	$base     = trailingslashit( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ) );
	$target   = $base . 'llms.txt';

	if ( $req_path !== $target ) {
		return;
	}

	status_header( 200 );
	header( 'Content-Type: text/plain; charset=utf-8' );
	header( 'X-Robots-Tag: noindex' );
	header( 'Cache-Control: public, max-age=3600' );

	$site_name = wp_strip_all_tags( get_bloginfo( 'name' ) );
	$site_desc = wp_strip_all_tags( get_bloginfo( 'description' ) );

	$lines   = array();
	$lines[] = '# ' . $site_name;
	$lines[] = '';
	if ( '' !== $site_desc ) {
		$lines[] = '> ' . $site_desc;
		$lines[] = '';
	}

	$pages = get_pages(
		array(
			'number'      => 10,
			'sort_column' => 'menu_order,post_title',
			'post_status' => 'publish',
		)
	);
	if ( ! empty( $pages ) ) {
		$lines[] = '## Core Pages';
		$lines[] = '';
		foreach ( $pages as $page ) {
			$summary = ultra_fast_companion_trim_description( $page->post_excerpt ? $page->post_excerpt : $page->post_content, 110 );
			$line    = '- [' . wp_strip_all_tags( get_the_title( $page->ID ) ) . '](' . get_permalink( $page->ID ) . ')';
			if ( '' !== $summary ) {
				$line .= ': ' . $summary;
			}
			$lines[] = $line;
		}
		$lines[] = '';
	}

	$categories = get_categories(
		array(
			'orderby'    => 'count',
			'order'      => 'DESC',
			'number'     => 12,
			'hide_empty' => true,
		)
	);
	if ( ! empty( $categories ) ) {
		$lines[] = '## Categories';
		$lines[] = '';
		foreach ( $categories as $cat ) {
			$link = get_category_link( $cat->term_id );
			if ( ! is_wp_error( $link ) ) {
				$lines[] = '- [' . $cat->name . '](' . $link . ')';
			}
		}
		$lines[] = '';
	}

	$posts = get_posts(
		array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => 20,
			'no_found_rows'  => true,
		)
	);
	if ( ! empty( $posts ) ) {
		$lines[] = '## Recent Articles';
		$lines[] = '';
		foreach ( $posts as $post ) {
			$summary = ultra_fast_companion_trim_description( $post->post_excerpt ? $post->post_excerpt : $post->post_content, 120 );
			$line    = '- [' . wp_strip_all_tags( get_the_title( $post->ID ) ) . '](' . get_permalink( $post->ID ) . ')';
			if ( '' !== $summary ) {
				$line .= ': ' . $summary;
			}
			$lines[] = $line;
		}
		$lines[] = '';
	}

	echo implode( "\n", $lines ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Plain text Markdown endpoint.
	exit;
}
add_action( 'parse_request', 'ultra_fast_companion_serve_llms_txt', 1 );
