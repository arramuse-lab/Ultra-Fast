<?php
/**
 * Custom Block Editor styles and prefixed block patterns.
 *
 * Keeps classic PHP templates 100% free of wp-block-* bloat while giving
 * Block Editor users full stylistic parity and zero Theme Check notices.
 *
 * @package Ultra Fast
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register custom block styles mirrored in assets/css/theme.css and editor-style.css.
 */
function ultra_fast_register_block_styles() {
	if ( ! function_exists( 'register_block_style' ) ) {
		return;
	}

	register_block_style(
		'core/group',
		array(
			'name'  => 'ultra-fast-liquid-glass',
			'label' => __( 'Ultra Fast Liquid Glass', 'ultra-fast' ),
		)
	);

	register_block_style(
		'core/quote',
		array(
			'name'  => 'ultra-fast-glass-quote',
			'label' => __( 'Ultra Fast Editorial Quote', 'ultra-fast' ),
		)
	);

	register_block_style(
		'core/button',
		array(
			'name'  => 'ultra-fast-editorial-outline',
			'label' => __( 'Ultra Fast Subtle Outline', 'ultra-fast' ),
		)
	);
}
add_action( 'init', 'ultra_fast_register_block_styles' );

/**
 * Register theme block pattern category and prefixed editorial patterns.
 */
function ultra_fast_register_block_patterns() {
	if ( function_exists( 'register_block_pattern_category' ) ) {
		register_block_pattern_category(
			'ultra-fast',
			array(
				'label' => __( 'Ultra Fast Editorial', 'ultra-fast' ),
			)
		);
	}

	if ( ! function_exists( 'register_block_pattern' ) ) {
		return;
	}

	$callout_content = '<!-- wp:group {"className":"is-style-ultra-fast-liquid-glass","layout":{"type":"constrained"}} -->'
		. '<div class="wp-block-group is-style-ultra-fast-liquid-glass">'
		. '<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">' . esc_html__( 'Key Editorial Takeaway', 'ultra-fast' ) . '</h3><!-- /wp:heading -->'
		. '<!-- wp:paragraph --><p>' . esc_html__( 'Highlight concise insights, architectural notes, or reader action steps inside a translucent surface that adapts automatically to every Ultra Fast preset.', 'ultra-fast' ) . '</p><!-- /wp:paragraph -->'
		. '</div><!-- /wp:group -->';

	register_block_pattern(
		'ultra-fast/editorial-callout',
		array(
			'title'       => __( 'Editorial Glass Callout', 'ultra-fast' ),
			'description' => __( 'A focused summary panel styled with the active Ultra Fast surface tokens.', 'ultra-fast' ),
			'categories'  => array( 'ultra-fast' ),
			'content'     => $callout_content,
		)
	);

	$split_content = '<!-- wp:columns -->'
		. '<div class="wp-block-columns">'
		. '<!-- wp:column --><div class="wp-block-column">'
		. '<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">' . esc_html__( 'Built for Long-Form Clarity', 'ultra-fast' ) . '</h2><!-- /wp:heading -->'
		. '<!-- wp:paragraph --><p>' . esc_html__( 'Pair generous typographic spacing with self-hosted variable fonts and zero layout shift across desktop and mobile readers.', 'ultra-fast' ) . '</p><!-- /wp:paragraph -->'
		. '</div><!-- /wp:column -->'
		. '<!-- wp:column --><div class="wp-block-column">'
		. '<!-- wp:quote {"className":"is-style-ultra-fast-glass-quote"} --><blockquote class="wp-block-quote is-style-ultra-fast-glass-quote"><p>' . esc_html__( 'Good editorial systems step aside so the writing and photography carry the page.', 'ultra-fast' ) . '</p><cite>' . esc_html__( 'Ultra Fast Design Notes', 'ultra-fast' ) . '</cite></blockquote><!-- /wp:quote -->'
		. '</div><!-- /wp:column -->'
		. '</div><!-- /wp:columns -->';

	register_block_pattern(
		'ultra-fast/split-feature-band',
		array(
			'title'       => __( 'Split Editorial Band', 'ultra-fast' ),
			'description' => __( 'Two-column feature statement paired with a styled editorial quote.', 'ultra-fast' ),
			'categories'  => array( 'ultra-fast' ),
			'content'     => $split_content,
		)
	);
}
add_action( 'init', 'ultra_fast_register_block_patterns' );
