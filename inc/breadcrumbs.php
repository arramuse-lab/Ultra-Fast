<?php
/**
 * Presentational breadcrumb trail builder.
 *
 * Strictly presentational markup helper; structured BreadcrumbList JSON-LD
 * belongs in an SEO plugin or the optional Ultra Fast Companion plugin.
 *
 * @package Ultra Fast
 */

defined( 'ABSPATH' ) || exit;

/**
 * Build an ordered array of breadcrumb items for the current view.
 *
 * Returns an empty array on the front page and 404 pages.
 *
 * @return array<int, array<string, mixed>>
 */
function ultra_fast_get_breadcrumb_items() {
	if ( is_front_page() || is_404() ) {
		return array();
	}

	$items = array(
		array(
			'label'   => __( 'Home', 'ultra-fast' ),
			'url'     => home_url( '/' ),
			'current' => false,
		),
	);

	if ( is_home() ) {
		$blog_page_id = (int) get_option( 'page_for_posts' );
		$items[]      = array(
			'label'   => $blog_page_id ? ultra_fast_get_post_title( $blog_page_id ) : __( 'Articles', 'ultra-fast' ),
			'url'     => '',
			'current' => true,
		);
		return $items;
	}

	if ( is_singular( 'post' ) ) {
		$categories = get_the_category();
		if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) {
			$primary   = $categories[0];
			$ancestors = array_reverse( get_ancestors( $primary->term_id, 'category' ) );
			foreach ( $ancestors as $ancestor_id ) {
				$ancestor = get_term( $ancestor_id, 'category' );
				if ( $ancestor && ! is_wp_error( $ancestor ) ) {
					$items[] = array(
						'label'   => $ancestor->name,
						'url'     => get_term_link( $ancestor ),
						'current' => false,
					);
				}
			}
			$items[] = array(
				'label'   => $primary->name,
				'url'     => get_term_link( $primary ),
				'current' => false,
			);
		}
		$items[] = array(
			'label'   => ultra_fast_get_post_title(),
			'url'     => '',
			'current' => true,
		);
		return $items;
	}

	if ( is_page() ) {
		$post_id   = get_queried_object_id();
		$ancestors = array_reverse( get_post_ancestors( $post_id ) );
		foreach ( $ancestors as $ancestor_id ) {
			$items[] = array(
				'label'   => ultra_fast_get_post_title( $ancestor_id ),
				'url'     => get_permalink( $ancestor_id ),
				'current' => false,
			);
		}
		$items[] = array(
			'label'   => ultra_fast_get_post_title( $post_id ),
			'url'     => '',
			'current' => true,
		);
		return $items;
	}

	if ( is_singular() ) {
		$post_type = get_post_type();
		$pto       = $post_type ? get_post_type_object( $post_type ) : null;
		if ( $pto && ! empty( $pto->has_archive ) ) {
			$items[] = array(
				'label'   => $pto->labels->name,
				'url'     => get_post_type_archive_link( $post_type ),
				'current' => false,
			);
		}
		$items[] = array(
			'label'   => ultra_fast_get_post_title(),
			'url'     => '',
			'current' => true,
		);
		return $items;
	}

	if ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			$ancestors = array_reverse( get_ancestors( $term->term_id, $term->taxonomy ) );
			foreach ( $ancestors as $ancestor_id ) {
				$ancestor = get_term( $ancestor_id, $term->taxonomy );
				if ( $ancestor && ! is_wp_error( $ancestor ) ) {
					$items[] = array(
						'label'   => $ancestor->name,
						'url'     => get_term_link( $ancestor ),
						'current' => false,
					);
				}
			}
			$items[] = array(
				'label'   => $term->name,
				'url'     => '',
				'current' => true,
			);
		}
		return $items;
	}

	if ( is_post_type_archive() ) {
		$items[] = array(
			'label'   => post_type_archive_title( '', false ),
			'url'     => '',
			'current' => true,
		);
		return $items;
	}

	if ( is_author() ) {
		$items[] = array(
			'label'   => get_the_author(),
			'url'     => '',
			'current' => true,
		);
		return $items;
	}

	if ( is_search() ) {
		$items[] = array(
			/* translators: %s: search query string */
			'label'   => sprintf( __( 'Search: %s', 'ultra-fast' ), get_search_query() ),
			'url'     => '',
			'current' => true,
		);
		return $items;
	}

	if ( is_archive() ) {
		$items[] = array(
			'label'   => wp_strip_all_tags( get_the_archive_title() ),
			'url'     => '',
			'current' => true,
		);
		return $items;
	}

	return $items;
}
