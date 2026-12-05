<?php
/**
 * Custom Block Editor styles and prefixed block patterns.
 *
 * Keeps classic PHP templates 100% free of wp-block-* bloat while giving
 * Block Editor users full stylistic parity and zero Theme Check notices.
 *
 * @package xBack
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register custom block styles mirrored in assets/css/theme.css and editor-style.css.
 */
function xback_register_block_styles() {
	if ( ! function_exists( 'register_block_style' ) ) {
		return;
	}

	register_block_style(
		'core/group',
		array(
			'name'  => 'xback-liquid-glass',
			'label' => __( 'xBack Liquid Glass', 'xback' ),
		)
	);

	register_block_style(
		'core/quote',
		array(
			'name'  => 'xback-glass-quote',
			'label' => __( 'xBack Editorial Quote', 'xback' ),
		)
	);

	register_block_style(
		'core/button',
		array(
			'name'  => 'xback-editorial-outline',
			'label' => __( 'xBack Subtle Outline', 'xback' ),
		)
	);
}
add_action( 'init', 'xback_register_block_styles' );

/**
 * Register theme block pattern category and prefixed editorial patterns.
 */
function xback_register_block_patterns() {
	if ( function_exists( 'register_block_pattern_category' ) ) {
		register_block_pattern_category(
			'xback',
			array(
				'label' => __( 'xBack Editorial', 'xback' ),
			)
		);
	}

	if ( ! function_exists( 'register_block_pattern' ) ) {
		return;
	}

	$callout_content = '<!-- wp:group {"className":"is-style-xback-liquid-glass","layout":{"type":"constrained"}} -->'
		. '<div class="wp-block-group is-style-xback-liquid-glass">'
		. '<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">' . esc_html__( 'Key Editorial Takeaway', 'xback' ) . '</h3><!-- /wp:heading -->'
		. '<!-- wp:paragraph --><p>' . esc_html__( 'Highlight concise insights, architectural notes, or reader action steps inside a translucent surface that adapts automatically to every xBack preset.', 'xback' ) . '</p><!-- /wp:paragraph -->'
		. '</div><!-- /wp:group -->';

	register_block_pattern(
		'xback/editorial-callout',
		array(
			'title'       => __( 'Editorial Glass Callout', 'xback' ),
			'description' => __( 'A focused summary panel styled with the active xBack surface tokens.', 'xback' ),
			'categories'  => array( 'xback' ),
			'content'     => $callout_content,
		)
	);

	$split_content = '<!-- wp:columns -->'
		. '<div class="wp-block-columns">'
		. '<!-- wp:column --><div class="wp-block-column">'
		. '<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">' . esc_html__( 'Built for Long-Form Clarity', 'xback' ) . '</h2><!-- /wp:heading -->'
		. '<!-- wp:paragraph --><p>' . esc_html__( 'Pair generous typographic spacing with self-hosted variable fonts and zero layout shift across desktop and mobile readers.', 'xback' ) . '</p><!-- /wp:paragraph -->'
		. '</div><!-- /wp:column -->'
		. '<!-- wp:column --><div class="wp-block-column">'
		. '<!-- wp:quote {"className":"is-style-xback-glass-quote"} --><blockquote class="wp-block-quote is-style-xback-glass-quote"><p>' . esc_html__( 'Good editorial systems step aside so the writing and photography carry the page.', 'xback' ) . '</p><cite>' . esc_html__( 'xBack Design Notes', 'xback' ) . '</cite></blockquote><!-- /wp:quote -->'
		. '</div><!-- /wp:column -->'
		. '</div><!-- /wp:columns -->';

	register_block_pattern(
		'xback/split-feature-band',
		array(
			'title'       => __( 'Split Editorial Band', 'xback' ),
			'description' => __( 'Two-column feature statement paired with a styled editorial quote.', 'xback' ),
			'categories'  => array( 'xback' ),
			'content'     => $split_content,
		)
	);
}
add_action( 'init', 'xback_register_block_patterns' );
