<?php
/**
 * Presentational critical asset preloading for Core Web Vitals (LCP & 0.000 CLS).
 *
 * Preloads only locally bundled variable WOFF2 fonts and the above-the-fold
 * featured image. Never modifies or removes WordPress core hooks.
 *
 * @package Ultra Fast
 */

defined( 'ABSPATH' ) || exit;

/**
 * Emit priority-1 <link rel="preload"> hints for self-hosted fonts and LCP image.
 */
function ultra_fast_preload_critical_assets() {
	$fonts_uri = get_template_directory_uri() . '/assets/fonts';

	echo '<link rel="preload" href="' . esc_url( $fonts_uri . '/inter-variable-latin.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	echo '<link rel="preload" href="' . esc_url( $fonts_uri . '/manrope-variable-latin.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";

	if ( is_404() ) {
		return;
	}

	$thumb_id = 0;
	$size     = 'ultra-fast-card';

	if ( is_singular() ) {
		$post_id = get_queried_object_id();
		if ( $post_id && has_post_thumbnail( $post_id ) ) {
			$thumb_id = (int) get_post_thumbnail_id( $post_id );
			$size     = 'ultra-fast-hero';
		}
	} elseif ( is_home() || is_archive() || is_search() ) {
		global $wp_query;
		if ( ! empty( $wp_query->posts[0] ) && has_post_thumbnail( $wp_query->posts[0]->ID ) ) {
			$thumb_id = (int) get_post_thumbnail_id( $wp_query->posts[0]->ID );
			$size     = 'ultra-fast-card';
		}
	}

	if ( ! $thumb_id ) {
		return;
	}

	$img_src = wp_get_attachment_image_url( $thumb_id, $size );
	if ( ! $img_src ) {
		return;
	}

	$srcset = wp_get_attachment_image_srcset( $thumb_id, $size );
	$sizes  = wp_get_attachment_image_sizes( $thumb_id, $size );

	echo '<link rel="preload" as="image" href="' . esc_url( $img_src ) . '" fetchpriority="high"';
	if ( $srcset ) {
		echo ' imagesrcset="' . esc_attr( $srcset ) . '"';
	}
	if ( $sizes ) {
		echo ' imagesizes="' . esc_attr( $sizes ) . '"';
	}
	echo '>' . "\n";
}
add_action( 'wp_head', 'ultra_fast_preload_critical_assets', 1 );
