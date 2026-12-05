<?php
/**
 * Technical SEO, 5-Plugin Auto-Yield, Connected Schema.org @graph JSON-LD, and WooCommerce enrichment.
 *
 * @package Ultra_Fast_Companion
 */

defined( 'ABSPATH' ) || exit;

/**
 * Detect whether any of the 5 major WordPress.org SEO plugins is active.
 *
 * @return bool
 */
function ultra_fast_companion_has_seo_plugin() {
	$detected = (
		defined( 'WPSEO_VERSION' ) || class_exists( 'WPSEO_Frontend', false ) ||
		defined( 'RANK_MATH_VERSION' ) || class_exists( 'RankMath', false ) ||
		defined( 'AIOSEO_VERSION' ) || function_exists( 'aioseo' ) ||
		defined( 'SEOPRESS_VERSION' ) || function_exists( 'seopress_init' ) ||
		defined( 'THE_SEO_FRAMEWORK_VERSION' ) || function_exists( 'the_seo_framework' )
	);

	return (bool) apply_filters( 'ultra_fast_companion_has_seo_plugin', $detected );
}

/**
 * Determine whether companion SEO output should run.
 *
 * @return bool
 */
function ultra_fast_companion_seo_is_enabled() {
	$opts    = ultra_fast_companion_get_options();
	$enabled = ! empty( $opts['seo_enabled'] ) && ! ultra_fast_companion_has_seo_plugin();

	return (bool) apply_filters( 'ultra_fast_companion_enable_seo', $enabled );
}

/**
 * Trim rich text cleanly on word boundaries to ~160 characters.
 *
 * @param string $raw Raw post or term content.
 * @param int    $max Maximum character count.
 * @return string
 */
function ultra_fast_companion_trim_description( $raw, $max = 160 ) {
	$text = strip_shortcodes( (string) $raw );
	if ( function_exists( 'excerpt_remove_blocks' ) ) {
		$text = excerpt_remove_blocks( $text );
	}
	$text = wp_strip_all_tags( $text );
	$text = html_entity_decode( $text, ENT_QUOTES, 'UTF-8' );
	$text = trim( (string) preg_replace( '/\s+/u', ' ', $text ) );

	$len = function_exists( 'mb_strlen' ) ? mb_strlen( $text, 'UTF-8' ) : strlen( $text );
	if ( $len <= $max ) {
		return $text;
	}

	$cut       = function_exists( 'mb_substr' ) ? mb_substr( $text, 0, $max, 'UTF-8' ) : substr( $text, 0, $max );
	$last_sp   = function_exists( 'mb_strrpos' ) ? mb_strrpos( $cut, ' ', 0, 'UTF-8' ) : strrpos( $cut, ' ' );
	if ( false !== $last_sp && $last_sp > (int) ( $max * 0.6 ) ) {
		$cut = function_exists( 'mb_substr' ) ? mb_substr( $cut, 0, $last_sp, 'UTF-8' ) : substr( $cut, 0, $last_sp );
	}

	return rtrim( $cut, ".,;:!? \t\n\r\0\x0B" ) . '...';
}

/**
 * Resolve the meta description for the current view.
 *
 * @return string
 */
function ultra_fast_companion_get_meta_description() {
	if ( is_singular() ) {
		$post = get_queried_object();
		if ( $post instanceof WP_Post ) {
			if ( ! empty( $post->post_excerpt ) ) {
				return ultra_fast_companion_trim_description( $post->post_excerpt );
			}
			if ( ! empty( $post->post_content ) ) {
				return ultra_fast_companion_trim_description( $post->post_content );
			}
		}
	}

	if ( is_category() || is_tag() || is_tax() ) {
		$term_desc = term_description();
		if ( $term_desc ) {
			return ultra_fast_companion_trim_description( $term_desc );
		}
		return ultra_fast_companion_trim_description(
			sprintf(
				/* translators: 1: archive term title, 2: site name */
				__( 'Browse articles filed under %1$s on %2$s.', 'ultra-fast-companion' ),
				single_term_title( '', false ),
				get_bloginfo( 'name' )
			)
		);
	}

	if ( is_author() ) {
		$author_bio = get_the_author_meta( 'description', get_queried_object_id() );
		if ( $author_bio ) {
			return ultra_fast_companion_trim_description( $author_bio );
		}
	}

	return ultra_fast_companion_trim_description( get_bloginfo( 'description' ) );
}

/**
 * Resolve the canonical URL for the current view (empty on search & 404).
 *
 * @return string
 */
function ultra_fast_companion_get_current_url() {
	if ( is_search() || is_404() ) {
		return '';
	}
	if ( is_front_page() ) {
		$paged = (int) get_query_var( 'paged' );
		return ( $paged > 1 ) ? get_pagenum_link( $paged ) : home_url( '/' );
	}
	if ( is_home() ) {
		$blog_id = (int) get_option( 'page_for_posts' );
		$paged   = (int) get_query_var( 'paged' );
		if ( $paged > 1 ) {
			return get_pagenum_link( $paged );
		}
		return $blog_id ? get_permalink( $blog_id ) : home_url( '/' );
	}
	if ( is_singular() ) {
		return (string) wp_get_canonical_url();
	}
	if ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		$link = ( $term instanceof WP_Term ) ? get_term_link( $term ) : '';
		return is_wp_error( $link ) ? '' : (string) $link;
	}
	if ( is_author() ) {
		return (string) get_author_posts_url( (int) get_queried_object_id() );
	}
	if ( is_post_type_archive() ) {
		return (string) get_post_type_archive_link( get_post_type() );
	}

	global $wp;
	return isset( $wp->request ) ? home_url( user_trailingslashit( $wp->request ) ) : home_url( '/' );
}

/**
 * Enforce noindex, follow on search results and 404 pages via wp_robots.
 *
 * @param array<string, bool> $robots Robots directives.
 * @return array<string, bool>
 */
function ultra_fast_companion_filter_robots( $robots ) {
	if ( ! ultra_fast_companion_seo_is_enabled() ) {
		return $robots;
	}
	if ( is_search() || is_404() ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
	}
	return $robots;
}
add_filter( 'wp_robots', 'ultra_fast_companion_filter_robots' );

/**
 * Build standalone breadcrumb trail for Schema.org BreadcrumbList.
 *
 * @return array<int, array<string, string>>
 */
function ultra_fast_companion_get_schema_breadcrumbs() {
	if ( is_front_page() || is_404() ) {
		return array();
	}

	$items = array(
		array(
			'name' => __( 'Home', 'ultra-fast-companion' ),
			'url'  => home_url( '/' ),
		),
	);

	if ( is_singular( 'post' ) ) {
		$cats = get_the_category();
		if ( ! empty( $cats ) && ! is_wp_error( $cats ) ) {
			$link = get_term_link( $cats[0] );
			if ( ! is_wp_error( $link ) ) {
				$items[] = array(
					'name' => $cats[0]->name,
					'url'  => $link,
				);
			}
		}
		$items[] = array(
			'name' => get_the_title(),
			'url'  => get_permalink(),
		);
	} elseif ( is_singular() ) {
		$items[] = array(
			'name' => get_the_title(),
			'url'  => get_permalink(),
		);
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$items[] = array(
			'name' => single_term_title( '', false ),
			'url'  => ultra_fast_companion_get_current_url(),
		);
	} elseif ( is_archive() ) {
		$items[] = array(
			'name' => wp_strip_all_tags( get_the_archive_title() ),
			'url'  => ultra_fast_companion_get_current_url(),
		);
	}

	return $items;
}

/**
 * Emit meta description, non-singular canonical, Open Graph, Twitter Cards, and Schema.org @graph JSON-LD.
 */
function ultra_fast_companion_output_head_seo() {
	if ( ! ultra_fast_companion_seo_is_enabled() ) {
		return;
	}

	$site_name = get_bloginfo( 'name' );
	$title     = wp_get_document_title();
	$desc      = ultra_fast_companion_get_meta_description();
	$url       = ultra_fast_companion_get_current_url();
	$locale    = str_replace( '-', '_', get_bloginfo( 'language' ) );

	if ( '' !== $desc ) {
		echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
	}

	// Only emit canonical on non-singular views; WP core handles singular via rel_canonical().
	if ( ! is_singular() && '' !== $url ) {
		echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";
	}

	$image_data = null;
	if ( is_singular() && has_post_thumbnail() ) {
		$thumb_id = (int) get_post_thumbnail_id();
		$src      = wp_get_attachment_image_src( $thumb_id, 'full' );
		if ( is_array( $src ) && ! empty( $src[0] ) ) {
			$image_data = array(
				'url'    => $src[0],
				'width'  => (int) $src[1],
				'height' => (int) $src[2],
				'alt'    => (string) get_post_meta( $thumb_id, '_wp_attachment_image_alt', true ),
			);
		}
	} elseif ( has_custom_logo() ) {
		$logo_id = (int) get_theme_mod( 'custom_logo' );
		$src     = wp_get_attachment_image_src( $logo_id, 'full' );
		if ( is_array( $src ) && ! empty( $src[0] ) ) {
			$image_data = array(
				'url'    => $src[0],
				'width'  => (int) $src[1],
				'height' => (int) $src[2],
				'alt'    => $site_name,
			);
		}
	}

	$og_type = is_singular( 'post' ) ? 'article' : 'website';

	echo '<meta property="og:locale" content="' . esc_attr( $locale ) . '">' . "\n";
	echo '<meta property="og:type" content="' . esc_attr( $og_type ) . '">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( $site_name ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	if ( '' !== $desc ) {
		echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	if ( '' !== $url ) {
		echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	}
	if ( $image_data ) {
		echo '<meta property="og:image" content="' . esc_url( $image_data['url'] ) . '">' . "\n";
		if ( $image_data['width'] > 0 && $image_data['height'] > 0 ) {
			echo '<meta property="og:image:width" content="' . esc_attr( (string) $image_data['width'] ) . '">' . "\n";
			echo '<meta property="og:image:height" content="' . esc_attr( (string) $image_data['height'] ) . '">' . "\n";
		}
		if ( '' !== $image_data['alt'] ) {
			echo '<meta property="og:image:alt" content="' . esc_attr( $image_data['alt'] ) . '">' . "\n";
		}
	}
	if ( is_singular( 'post' ) ) {
		echo '<meta property="article:published_time" content="' . esc_attr( get_the_date( DATE_W3C ) ) . '">' . "\n";
		echo '<meta property="article:modified_time" content="' . esc_attr( get_the_modified_date( DATE_W3C ) ) . '">' . "\n";
	}

	echo '<meta name="twitter:card" content="' . esc_attr( $image_data ? 'summary_large_image' : 'summary' ) . '">' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '">' . "\n";
	if ( '' !== $desc ) {
		echo '<meta name="twitter:description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	if ( $image_data ) {
		echo '<meta name="twitter:image" content="' . esc_url( $image_data['url'] ) . '">' . "\n";
	}

	// Connected Schema.org @graph payload.
	$home_url   = trailingslashit( home_url( '/' ) );
	$org_id     = $home_url . '#organization';
	$website_id = $home_url . '#website';
	$page_url   = $url ? $url : $home_url;
	$webpage_id = $page_url . '#webpage';
	$graph      = array();

	$org_node = array(
		'@type' => 'Organization',
		'@id'   => $org_id,
		'name'  => $site_name,
		'url'   => $home_url,
	);
	if ( has_custom_logo() ) {
		$logo_id  = (int) get_theme_mod( 'custom_logo' );
		$logo_src = wp_get_attachment_image_src( $logo_id, 'full' );
		if ( is_array( $logo_src ) && ! empty( $logo_src[0] ) ) {
			$org_node['logo'] = array(
				'@type'  => 'ImageObject',
				'@id'    => $home_url . '#logo',
				'url'    => $logo_src[0],
				'width'  => (int) $logo_src[1],
				'height' => (int) $logo_src[2],
			);
		}
	}
	$graph[] = $org_node;

	$graph[] = array(
		'@type'           => 'WebSite',
		'@id'             => $website_id,
		'url'             => $home_url,
		'name'            => $site_name,
		'description'     => get_bloginfo( 'description' ),
		'publisher'       => array( '@id' => $org_id ),
		'potentialAction' => array(
			array(
				'@type'       => 'SearchAction',
				'target'      => array(
					'@type'       => 'EntryPoint',
					'urlTemplate' => home_url( '/?s={search_term_string}' ),
				),
				'query-input' => 'required name=search_term_string',
			),
		),
	);

	$primary_img_id = '';
	if ( $image_data ) {
		$primary_img_id = $page_url . '#primaryimage';
		$img_node       = array(
			'@type' => 'ImageObject',
			'@id'   => $primary_img_id,
			'url'   => $image_data['url'],
		);
		if ( $image_data['width'] > 0 && $image_data['height'] > 0 ) {
			$img_node['width']  = $image_data['width'];
			$img_node['height'] = $image_data['height'];
		}
		$graph[] = $img_node;
	}

	$crumb_id = '';
	$crumbs   = ultra_fast_companion_get_schema_breadcrumbs();
	if ( ! empty( $crumbs ) ) {
		$crumb_id  = $page_url . '#breadcrumb';
		$list_data = array();
		foreach ( $crumbs as $idx => $crumb ) {
			$list_data[] = array(
				'@type'    => 'ListItem',
				'position' => $idx + 1,
				'name'     => $crumb['name'],
				'item'     => $crumb['url'],
			);
		}
		$graph[] = array(
			'@type'           => 'BreadcrumbList',
			'@id'             => $crumb_id,
			'itemListElement' => $list_data,
		);
	}

	$webpage_type = 'WebPage';
	if ( is_search() ) {
		$webpage_type = 'SearchResultsPage';
	} elseif ( is_author() ) {
		$webpage_type = 'ProfilePage';
	} elseif ( is_archive() || is_home() ) {
		$webpage_type = 'CollectionPage';
	}

	$webpage_node = array(
		'@type'      => $webpage_type,
		'@id'        => $webpage_id,
		'url'        => $page_url,
		'name'       => $title,
		'isPartOf'   => array( '@id' => $website_id ),
		'inLanguage' => get_bloginfo( 'language' ),
	);
	if ( '' !== $desc ) {
		$webpage_node['description'] = $desc;
	}
	if ( '' !== $primary_img_id ) {
		$webpage_node['primaryImageOfPage'] = array( '@id' => $primary_img_id );
	}
	if ( '' !== $crumb_id ) {
		$webpage_node['breadcrumb'] = array( '@id' => $crumb_id );
	}
	$graph[] = $webpage_node;

	if ( is_singular( 'post' ) ) {
		$post_id    = get_queried_object_id();
		$author_id  = (int) get_post_field( 'post_author', $post_id );
		$author_url = get_author_posts_url( $author_id );
		$person_id  = $author_url . '#person';

		$graph[] = array(
			'@type' => 'Person',
			'@id'   => $person_id,
			'name'  => get_the_author_meta( 'display_name', $author_id ),
			'url'   => $author_url,
		);

		$content    = get_post_field( 'post_content', $post_id );
		$word_count = str_word_count( wp_strip_all_tags( strip_shortcodes( (string) $content ) ) );
		$cats       = get_the_category( $post_id );
		$tags       = get_the_tags( $post_id );

		$article_node = array(
			'@type'            => 'BlogPosting',
			'@id'              => $page_url . '#article',
			'isPartOf'         => array( '@id' => $webpage_id ),
			'mainEntityOfPage' => array( '@id' => $webpage_id ),
			'headline'         => get_the_title( $post_id ),
			'datePublished'    => get_the_date( DATE_W3C, $post_id ),
			'dateModified'     => get_the_modified_date( DATE_W3C, $post_id ),
			'wordCount'        => $word_count,
			'author'           => array( '@id' => $person_id ),
			'publisher'        => array( '@id' => $org_id ),
			'inLanguage'       => get_bloginfo( 'language' ),
		);
		if ( '' !== $primary_img_id ) {
			$article_node['image'] = array( '@id' => $primary_img_id );
		}
		if ( ! empty( $cats ) && ! is_wp_error( $cats ) ) {
			$article_node['articleSection'] = wp_list_pluck( $cats, 'name' );
		}
		if ( ! empty( $tags ) && ! is_wp_error( $tags ) ) {
			$article_node['keywords'] = implode( ', ', wp_list_pluck( $tags, 'name' ) );
		}
		$graph[] = $article_node;
	} elseif ( is_author() ) {
		$author_id  = (int) get_queried_object_id();
		$author_url = get_author_posts_url( $author_id );
		$graph[]    = array(
			'@type'            => 'Person',
			'@id'              => $author_url . '#person',
			'name'             => get_the_author_meta( 'display_name', $author_id ),
			'url'              => $author_url,
			'mainEntityOfPage' => array( '@id' => $webpage_id ),
		);
	}

	$payload = array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'ultra_fast_companion_output_head_seo', 5 );

/**
 * Build configured WooCommerce MerchantReturnPolicy schema array.
 *
 * @return array<string, mixed>|null
 */
function ultra_fast_companion_get_wc_return_policy() {
	if ( ! ultra_fast_companion_seo_is_enabled() ) {
		return null;
	}
	$opts = ultra_fast_companion_get_options();
	if ( empty( $opts['wc_return_enabled'] ) ) {
		return null;
	}

	return array(
		'@type'                => 'MerchantReturnPolicy',
		'applicableCountry'    => $opts['wc_return_country'],
		'returnPolicyCategory' => 'https://schema.org/MerchantReturnFiniteReturnWindow',
		'merchantReturnDays'   => (int) $opts['wc_return_days'],
		'returnMethod'         => $opts['wc_return_method'],
		'returnFees'           => $opts['wc_return_fees'],
	);
}

/**
 * Inject MerchantReturnPolicy into WooCommerce Product Offer schema.
 *
 * @param array<string, mixed> $markup Existing offer markup.
 * @return array<string, mixed>
 */
function ultra_fast_companion_wc_offer_schema( $markup ) {
	$policy = ultra_fast_companion_get_wc_return_policy();
	if ( $policy && empty( $markup['hasMerchantReturnPolicy'] ) ) {
		$markup['hasMerchantReturnPolicy'] = $policy;
	}
	return $markup;
}
add_filter( 'woocommerce_structured_data_product_offer', 'ultra_fast_companion_wc_offer_schema' );

/**
 * Ensure MerchantReturnPolicy is attached to Product offers if omitted.
 *
 * @param array<string, mixed> $markup Existing product markup.
 * @return array<string, mixed>
 */
function ultra_fast_companion_wc_product_schema( $markup ) {
	$policy = ultra_fast_companion_get_wc_return_policy();
	if ( ! $policy || empty( $markup['offers'] ) || ! is_array( $markup['offers'] ) ) {
		return $markup;
	}
	if ( isset( $markup['offers']['@type'] ) && empty( $markup['offers']['hasMerchantReturnPolicy'] ) ) {
		$markup['offers']['hasMerchantReturnPolicy'] = $policy;
	} elseif ( isset( $markup['offers'][0] ) && is_array( $markup['offers'][0] ) ) {
		foreach ( $markup['offers'] as $idx => $offer ) {
			if ( is_array( $offer ) && empty( $offer['hasMerchantReturnPolicy'] ) ) {
				$markup['offers'][ $idx ]['hasMerchantReturnPolicy'] = $policy;
			}
		}
	}
	return $markup;
}
add_filter( 'woocommerce_structured_data_product', 'ultra_fast_companion_wc_product_schema' );
