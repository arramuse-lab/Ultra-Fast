<?php
/**
 * Theme Settings page (Appearance -> Ultra Fast Settings) and dynamic CSS tokens.
 *
 * @package Ultra Fast
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return the built-in 1-click design presets.
 *
 * All default foreground/background pairs meet or exceed WCAG AA (4.5:1) contrast.
 *
 * @return array<string, array<string, mixed>>
 */
function ultra_fast_get_presets() {
	return array(
		'liquid-glass'   => array(
			'label'         => __( 'White Liquid Glass', 'ultra-fast' ),
			'description'   => __( 'Crystal-clear translucent white liquid glass with 24px frosted refraction, glossy specular highlights, and airy light depth.', 'ultra-fast' ),
			'canvas_bg'     => '#f5f8fc',
			'surface_bg'    => '#ffffff',
			'accent'        => '#0369a1',
			'accent_hover'  => '#075985',
			'heading'       => '#0f172a',
			'body'          => '#1e293b',
			'muted'         => '#475569',
			'glass_opacity' => 22,
			'glass_blur'    => 24,
			'box_radius'    => 12,
			'borderless'    => 1,
			'ambient_glow'  => 1,
			'is_dark'       => 0,
		),
		'default-white'  => array(
			'label'         => __( 'Default White', 'ultra-fast' ),
			'description'   => __( 'Crisp pure-white editorial layout with hairline structure and refined cobalt accents.', 'ultra-fast' ),
			'canvas_bg'     => '#ffffff',
			'surface_bg'    => '#ffffff',
			'accent'        => '#1d4ed8',
			'accent_hover'  => '#1e40af',
			'heading'       => '#0f172a',
			'body'          => '#334155',
			'muted'         => '#475569',
			'glass_opacity' => 100,
			'glass_blur'    => 0,
			'box_radius'    => 10,
			'borderless'    => 0,
			'ambient_glow'  => 0,
			'is_dark'       => 0,
		),
		'flat-box'       => array(
			'label'         => __( 'Flat Box', 'ultra-fast' ),
			'description'   => __( 'Sharp 0px archival print geometry on warm paper canvas with structured 1px rules.', 'ultra-fast' ),
			'canvas_bg'     => '#f4f4f0',
			'surface_bg'    => '#ffffff',
			'accent'        => '#b93815',
			'accent_hover'  => '#932a0e',
			'heading'       => '#18181b',
			'body'          => '#3f3f46',
			'muted'         => '#52525b',
			'glass_opacity' => 100,
			'glass_blur'    => 0,
			'box_radius'    => 0,
			'borderless'    => 0,
			'ambient_glow'  => 0,
			'is_dark'       => 0,
		),
		'midnight-glass' => array(
			'label'         => __( 'Midnight Glass', 'ultra-fast' ),
			'description'   => __( 'Smoked dark obsidian glass with high-contrast slate typography and coastal sky highlights.', 'ultra-fast' ),
			'canvas_bg'     => '#0b1117',
			'surface_bg'    => '#1e293b',
			'accent'        => '#38bdf8',
			'accent_hover'  => '#7dd3fc',
			'heading'       => '#f8fafc',
			'body'          => '#cbd5e1',
			'muted'         => '#94a3b8',
			'glass_opacity' => 24,
			'glass_blur'    => 20,
			'box_radius'    => 12,
			'borderless'    => 0,
			'ambient_glow'  => 1,
			'is_dark'       => 1,
		),
	);
}

/**
 * Return default option values for Ultra Fast.
 *
 * @return array<string, mixed>
 */
function ultra_fast_get_defaults() {
	$presets = ultra_fast_get_presets();
	$base    = $presets['liquid-glass'];

	return array(
		'preset'               => 'liquid-glass',
		'sidebar_position'     => 'right',
		'borderless'           => $base['borderless'],
		'ambient_glow'         => $base['ambient_glow'],
		'box_radius'           => $base['box_radius'],
		'glass_opacity'        => $base['glass_opacity'],
		'glass_blur'           => $base['glass_blur'],
		'canvas_bg'            => $base['canvas_bg'],
		'surface_bg'           => $base['surface_bg'],
		'accent'               => $base['accent'],
		'accent_hover'         => $base['accent_hover'],
		'heading'              => $base['heading'],
		'body'                 => $base['body'],
		'muted'                => $base['muted'],
		'show_featured_slider' => 1,
		'show_breadcrumbs'     => 1,
		'show_more_stories'    => 1,
		'show_author_box'      => 1,
		'show_contact_widget'  => 1,
		'author_bio_avatar_id' => 0,
		'cta_label'            => '',
		'cta_url'              => '',
		'footer_tagline'       => '',
		'contact_email'        => '',
		'contact_phone'        => '',
		'contact_whatsapp'     => '',
		'contact_address'      => '',
		'contact_page_url'     => '',
		'contact_btn_label'    => '',
		'social_style'         => 'orb',
		'social_instagram'     => '',
		'social_x'             => '',
		'social_youtube'       => '',
		'social_tiktok'        => '',
		'social_facebook'      => '',
		'social_linkedin'      => '',
		'social_telegram'      => '',
		'social_github'        => '',
	);
}

/**
 * Retrieve saved theme options merged with defaults.
 *
 * @return array<string, mixed>
 */
function ultra_fast_get_options() {
	$saved = get_option( 'ultra_fast_options', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	return wp_parse_args( $saved, ultra_fast_get_defaults() );
}

/**
 * Convert a 6-digit hex color to an "r, g, b" triplet.
 *
 * @param string $hex Hex color string.
 * @return string
 */
function ultra_fast_hex_to_rgb_triplet( $hex ) {
	$clean = ltrim( (string) $hex, '#' );
	if ( 3 === strlen( $clean ) ) {
		$clean = $clean[0] . $clean[0] . $clean[1] . $clean[1] . $clean[2] . $clean[2];
	}
	if ( 6 !== strlen( $clean ) || ! ctype_xdigit( $clean ) ) {
		return '255, 255, 255';
	}
	$r = hexdec( substr( $clean, 0, 2 ) );
	$g = hexdec( substr( $clean, 2, 2 ) );
	$b = hexdec( substr( $clean, 4, 2 ) );
	return $r . ', ' . $g . ', ' . $b;
}

/**
 * Compute relative WCAG luminance (0.0 to 1.0) of a hex color.
 *
 * @param string $hex Hex color string.
 * @return float
 */
function ultra_fast_hex_luminance( $hex ) {
	$clean = ltrim( (string) $hex, '#' );
	if ( 3 === strlen( $clean ) ) {
		$clean = $clean[0] . $clean[0] . $clean[1] . $clean[1] . $clean[2] . $clean[2];
	}
	if ( 6 !== strlen( $clean ) || ! ctype_xdigit( $clean ) ) {
		return 1.0;
	}
	$channels = array(
		hexdec( substr( $clean, 0, 2 ) ) / 255,
		hexdec( substr( $clean, 2, 2 ) ) / 255,
		hexdec( substr( $clean, 4, 2 ) ) / 255,
	);
	foreach ( $channels as $index => $val ) {
		$channels[ $index ] = ( $val <= 0.03928 ) ? ( $val / 12.92 ) : pow( ( $val + 0.055 ) / 1.055, 2.4 );
	}
	return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
}

/**
 * Determine whether the active configuration uses a dark canvas.
 *
 * @param array<string, mixed>|null $opts Optional pre-fetched options.
 * @return bool
 */
function ultra_fast_is_dark_canvas( $opts = null ) {
	if ( null === $opts ) {
		$opts = ultra_fast_get_options();
	}
	return ultra_fast_hex_luminance( $opts['canvas_bg'] ) < 0.2;
}

/**
 * Sanitize theme options before saving via WordPress Settings API.
 *
 * @param mixed $input Raw submitted option array.
 * @return array<string, mixed>
 */
function ultra_fast_sanitize_options( $input ) {
	$defaults = ultra_fast_get_defaults();
	if ( ! is_array( $input ) ) {
		return $defaults;
	}

	$allowed_presets  = array_keys( ultra_fast_get_presets() );
	$allowed_sidebars = array( 'right', 'left', 'none' );

	$output = array();

	$preset           = isset( $input['preset'] ) ? sanitize_key( $input['preset'] ) : $defaults['preset'];
	$output['preset'] = in_array( $preset, $allowed_presets, true ) ? $preset : $defaults['preset'];

	$sidebar                    = isset( $input['sidebar_position'] ) ? sanitize_key( $input['sidebar_position'] ) : $defaults['sidebar_position'];
	$output['sidebar_position'] = in_array( $sidebar, $allowed_sidebars, true ) ? $sidebar : $defaults['sidebar_position'];

	$output['borderless']           = ! empty( $input['borderless'] ) ? 1 : 0;
	$output['ambient_glow']         = ! empty( $input['ambient_glow'] ) ? 1 : 0;
	$output['show_featured_slider'] = ! empty( $input['show_featured_slider'] ) ? 1 : 0;
	$output['show_breadcrumbs']     = ! empty( $input['show_breadcrumbs'] ) ? 1 : 0;
	$output['show_more_stories']    = ! empty( $input['show_more_stories'] ) ? 1 : 0;
	$output['show_author_box']      = ! empty( $input['show_author_box'] ) ? 1 : 0;
	$output['show_contact_widget']  = ! empty( $input['show_contact_widget'] ) ? 1 : 0;

	$output['box_radius']    = isset( $input['box_radius'] ) ? max( 0, min( 24, (int) $input['box_radius'] ) ) : $defaults['box_radius'];
	$output['glass_opacity'] = isset( $input['glass_opacity'] ) ? max( 5, min( 100, (int) $input['glass_opacity'] ) ) : $defaults['glass_opacity'];
	$output['glass_blur']    = isset( $input['glass_blur'] ) ? max( 0, min( 32, (int) $input['glass_blur'] ) ) : $defaults['glass_blur'];

	$color_keys = array( 'canvas_bg', 'surface_bg', 'accent', 'accent_hover', 'heading', 'body', 'muted' );
	foreach ( $color_keys as $key ) {
		$raw            = isset( $input[ $key ] ) ? sanitize_hex_color( wp_unslash( $input[ $key ] ) ) : '';
		$output[ $key ] = $raw ? $raw : $defaults[ $key ];
	}

	$output['author_bio_avatar_id'] = isset( $input['author_bio_avatar_id'] ) ? absint( $input['author_bio_avatar_id'] ) : 0;
	$output['cta_label']            = isset( $input['cta_label'] ) ? sanitize_text_field( wp_unslash( $input['cta_label'] ) ) : '';
	$output['footer_tagline']       = isset( $input['footer_tagline'] ) ? sanitize_textarea_field( wp_unslash( $input['footer_tagline'] ) ) : '';

	$raw_cta_url = isset( $input['cta_url'] ) ? trim( (string) wp_unslash( $input['cta_url'] ) ) : '';
	if ( '' === $raw_cta_url ) {
		$output['cta_url'] = '';
	} elseif ( 0 === strpos( $raw_cta_url, '#' ) ) {
		$anchor            = preg_replace( '/[^a-zA-Z0-9_-]/', '', substr( $raw_cta_url, 1 ) );
		$output['cta_url'] = $anchor ? '#' . $anchor : '';
	} else {
		$output['cta_url'] = esc_url_raw( $raw_cta_url );
	}

	$output['contact_email']     = isset( $input['contact_email'] ) ? sanitize_email( wp_unslash( $input['contact_email'] ) ) : '';
	$output['contact_phone']     = isset( $input['contact_phone'] ) ? sanitize_text_field( wp_unslash( $input['contact_phone'] ) ) : '';
	$output['contact_whatsapp']  = isset( $input['contact_whatsapp'] ) ? sanitize_text_field( wp_unslash( $input['contact_whatsapp'] ) ) : '';
	$output['contact_address']   = isset( $input['contact_address'] ) ? sanitize_text_field( wp_unslash( $input['contact_address'] ) ) : '';
	$output['contact_btn_label'] = isset( $input['contact_btn_label'] ) ? sanitize_text_field( wp_unslash( $input['contact_btn_label'] ) ) : '';

	$raw_contact_url = isset( $input['contact_page_url'] ) ? trim( (string) wp_unslash( $input['contact_page_url'] ) ) : '';
	if ( '' === $raw_contact_url ) {
		$output['contact_page_url'] = '';
	} elseif ( 0 === strpos( $raw_contact_url, '#' ) ) {
		$anchor                     = preg_replace( '/[^a-zA-Z0-9_-]/', '', substr( $raw_contact_url, 1 ) );
		$output['contact_page_url'] = $anchor ? '#' . $anchor : '';
	} else {
		$output['contact_page_url'] = esc_url_raw( $raw_contact_url );
	}

	$allowed_social_styles  = array( 'orb', 'outline', 'pill' );
	$social_style           = isset( $input['social_style'] ) ? sanitize_key( $input['social_style'] ) : $defaults['social_style'];
	$output['social_style'] = in_array( $social_style, $allowed_social_styles, true ) ? $social_style : $defaults['social_style'];

	$social_keys = array( 'social_instagram', 'social_x', 'social_youtube', 'social_tiktok', 'social_facebook', 'social_linkedin', 'social_telegram', 'social_github' );
	foreach ( $social_keys as $skey ) {
		$output[ $skey ] = isset( $input[ $skey ] ) ? esc_url_raw( trim( (string) wp_unslash( $input[ $skey ] ) ) ) : '';
	}

	return $output;
}

/**
 * Register theme setting in WordPress Settings API.
 */
function ultra_fast_register_settings() {
	register_setting(
		'ultra_fast_settings_group',
		'ultra_fast_options',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'ultra_fast_sanitize_options',
			'default'           => ultra_fast_get_defaults(),
		)
	);
}
add_action( 'admin_init', 'ultra_fast_register_settings' );

/**
 * Add Appearance -> Ultra Fast Settings page.
 */
function ultra_fast_add_settings_page() {
	add_theme_page(
		__( 'Ultra Fast Settings', 'ultra-fast' ),
		__( 'Ultra Fast Settings', 'ultra-fast' ),
		'edit_theme_options',
		'ultra-fast-settings',
		'ultra_fast_render_settings_page'
	);
}
add_action( 'admin_menu', 'ultra_fast_add_settings_page' );

/**
 * Enqueue scoped admin styles and scripts ONLY on Appearance -> Ultra Fast Settings.
 *
 * @param string $hook_suffix Current admin screen hook suffix.
 */
function ultra_fast_enqueue_admin_assets( $hook_suffix ) {
	if ( 'appearance_page_ultra-fast-settings' !== $hook_suffix ) {
		return;
	}

	wp_enqueue_style( 'wp-color-picker' );
	wp_enqueue_media();

	wp_enqueue_style(
		'ultra-fast-admin',
		get_template_directory_uri() . '/assets/css/admin.css',
		array( 'wp-color-picker' ),
		ULTRA_FAST_VERSION
	);

	wp_enqueue_script(
		'ultra-fast-admin',
		get_template_directory_uri() . '/assets/js/admin.js',
		array( 'jquery', 'wp-color-picker' ),
		ULTRA_FAST_VERSION,
		true
	);

	wp_localize_script(
		'ultra-fast-admin',
		'ultraFastAdminData',
		array(
			'presets'     => ultra_fast_get_presets(),
			'mediaTitle'  => __( 'Select Default Author Avatar', 'ultra-fast' ),
			'mediaButton' => __( 'Use This Image', 'ultra-fast' ),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'ultra_fast_enqueue_admin_assets' );

/**
 * Render Appearance -> Ultra Fast Settings screen.
 */
function ultra_fast_render_settings_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$ultra_fast_opts    = ultra_fast_get_options();
	$ultra_fast_presets = ultra_fast_get_presets();
	$ultra_fast_status  = function_exists( 'ultra_fast_get_seo_companion_status' ) ? ultra_fast_get_seo_companion_status() : array();
	$ultra_fast_avatar  = ! empty( $ultra_fast_opts['author_bio_avatar_id'] )
		? wp_get_attachment_image_url( (int) $ultra_fast_opts['author_bio_avatar_id'], 'thumbnail' )
		: '';
	?>
	<div class="wrap uf-admin-wrap">
		<div class="uf-admin-header">
			<div>
				<h1><?php esc_html_e( 'Ultra Fast Theme Settings', 'ultra-fast' ); ?></h1>
				<p class="uf-admin-subtitle">
					<?php esc_html_e( 'Configure design presets, sidebar layout, glass surface tokens, and accessible color variables.', 'ultra-fast' ); ?>
				</p>
			</div>
			<span class="uf-admin-version">
				<?php
				/* translators: %s: theme version number */
				printf( esc_html__( 'Version %s', 'ultra-fast' ), esc_html( ULTRA_FAST_VERSION ) );
				?>
			</span>
		</div>

		<?php settings_errors( 'ultra_fast_options' ); ?>

		<form method="post" action="options.php" class="uf-admin-form">
			<?php settings_fields( 'ultra_fast_settings_group' ); ?>

			<section class="uf-admin-card" aria-labelledby="uf-section-presets">
				<h2 id="uf-section-presets"><?php esc_html_e( '1-Click Design Presets', 'ultra-fast' ); ?></h2>
				<p class="description"><?php esc_html_e( 'Choosing a preset updates surface opacity, blur, radius, border mode, and all 7 WCAG AA color tokens automatically.', 'ultra-fast' ); ?></p>
				<div class="uf-preset-grid" role="radiogroup" aria-labelledby="uf-section-presets">
					<?php foreach ( $ultra_fast_presets as $ultra_fast_slug => $ultra_fast_preset ) : ?>
						<?php $ultra_fast_checked = ( $ultra_fast_opts['preset'] === $ultra_fast_slug ); ?>
						<label class="uf-preset-tile <?php echo $ultra_fast_checked ? 'is-selected' : ''; ?>" data-preset="<?php echo esc_attr( $ultra_fast_slug ); ?>">
							<input
								type="radio"
								name="ultra_fast_options[preset]"
								value="<?php echo esc_attr( $ultra_fast_slug ); ?>"
								class="uf-preset-radio"
								<?php checked( $ultra_fast_checked ); ?>
							/>
							<span class="uf-preset-swatch" style="background-color: <?php echo esc_attr( $ultra_fast_preset['canvas_bg'] ); ?>;">
								<span class="uf-preset-swatch-card" style="background-color: <?php echo esc_attr( $ultra_fast_preset['surface_bg'] ); ?>; border-radius: <?php echo esc_attr( min( 8, (int) $ultra_fast_preset['box_radius'] ) ); ?>px;">
									<span class="uf-preset-swatch-accent" style="background-color: <?php echo esc_attr( $ultra_fast_preset['accent'] ); ?>;"></span>
									<span class="uf-preset-swatch-line" style="background-color: <?php echo esc_attr( $ultra_fast_preset['heading'] ); ?>;"></span>
								</span>
							</span>
							<span class="uf-preset-title"><?php echo esc_html( $ultra_fast_preset['label'] ); ?></span>
							<span class="uf-preset-desc"><?php echo esc_html( $ultra_fast_preset['description'] ); ?></span>
						</label>
					<?php endforeach; ?>
				</div>
			</section>

			<div class="uf-admin-columns">
				<section class="uf-admin-card" aria-labelledby="uf-section-layout">
					<h2 id="uf-section-layout"><?php esc_html_e( 'Layout & Surface Geometry', 'ultra-fast' ); ?></h2>
					<table class="form-table" role="presentation">
						<tr>
							<th scope="row">
								<label for="uf-sidebar-position"><?php esc_html_e( 'Sidebar Position', 'ultra-fast' ); ?></label>
							</th>
							<td>
								<select id="uf-sidebar-position" name="ultra_fast_options[sidebar_position]">
									<option value="right" <?php selected( $ultra_fast_opts['sidebar_position'], 'right' ); ?>><?php esc_html_e( 'Right Sidebar (Default)', 'ultra-fast' ); ?></option>
									<option value="left" <?php selected( $ultra_fast_opts['sidebar_position'], 'left' ); ?>><?php esc_html_e( 'Left Sidebar', 'ultra-fast' ); ?></option>
									<option value="none" <?php selected( $ultra_fast_opts['sidebar_position'], 'none' ); ?>><?php esc_html_e( 'No Sidebar (Centered Single Column)', 'ultra-fast' ); ?></option>
								</select>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Card Border Mode', 'ultra-fast' ); ?></th>
							<td>
								<label>
									<input type="checkbox" id="uf-borderless" name="ultra_fast_options[borderless]" value="1" <?php checked( ! empty( $ultra_fast_opts['borderless'] ) ); ?> />
									<?php esc_html_e( 'Enable Non-Border surface mode (keeps form fields crisply defined)', 'ultra-fast' ); ?>
								</label>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Ambient Lighting', 'ultra-fast' ); ?></th>
							<td>
								<label>
									<input type="checkbox" id="uf-ambient-glow" name="ultra_fast_options[ambient_glow]" value="1" <?php checked( ! empty( $ultra_fast_opts['ambient_glow'] ) ); ?> />
									<?php esc_html_e( 'Enable smooth radial ambient wash behind translucent surfaces', 'ultra-fast' ); ?>
								</label>
							</td>
						</tr>
						<tr>
							<th scope="row">
								<label for="uf-box-radius"><?php esc_html_e( 'Corner Radius', 'ultra-fast' ); ?></label>
							</th>
							<td>
								<div class="uf-range-row">
									<input type="range" id="uf-box-radius" name="ultra_fast_options[box_radius]" min="0" max="24" step="1" value="<?php echo esc_attr( $ultra_fast_opts['box_radius'] ); ?>" data-unit="px" />
									<output for="uf-box-radius"><?php echo esc_html( $ultra_fast_opts['box_radius'] . 'px' ); ?></output>
								</div>
							</td>
						</tr>
						<tr>
							<th scope="row">
								<label for="uf-glass-opacity"><?php esc_html_e( 'Surface Opacity', 'ultra-fast' ); ?></label>
							</th>
							<td>
								<div class="uf-range-row">
									<input type="range" id="uf-glass-opacity" name="ultra_fast_options[glass_opacity]" min="5" max="100" step="1" value="<?php echo esc_attr( $ultra_fast_opts['glass_opacity'] ); ?>" data-unit="%" />
									<output for="uf-glass-opacity"><?php echo esc_html( $ultra_fast_opts['glass_opacity'] . '%' ); ?></output>
								</div>
							</td>
						</tr>
						<tr>
							<th scope="row">
								<label for="uf-glass-blur"><?php esc_html_e( 'Backdrop Blur', 'ultra-fast' ); ?></label>
							</th>
							<td>
								<div class="uf-range-row">
									<input type="range" id="uf-glass-blur" name="ultra_fast_options[glass_blur]" min="0" max="32" step="1" value="<?php echo esc_attr( $ultra_fast_opts['glass_blur'] ); ?>" data-unit="px" />
									<output for="uf-glass-blur"><?php echo esc_html( $ultra_fast_opts['glass_blur'] . 'px' ); ?></output>
								</div>
							</td>
						</tr>
					</table>
				</section>

				<section class="uf-admin-card" aria-labelledby="uf-section-colors">
					<h2 id="uf-section-colors"><?php esc_html_e( 'Color Tokens (WCAG AA)', 'ultra-fast' ); ?></h2>
					<table class="form-table" role="presentation">
						<?php
						$ultra_fast_color_fields = array(
							'canvas_bg'    => __( 'Canvas Background', 'ultra-fast' ),
							'surface_bg'   => __( 'Surface / Glass Tint', 'ultra-fast' ),
							'accent'       => __( 'Accent Color', 'ultra-fast' ),
							'accent_hover' => __( 'Accent Hover', 'ultra-fast' ),
							'heading'      => __( 'Heading Ink', 'ultra-fast' ),
							'body'         => __( 'Body Text Ink', 'ultra-fast' ),
							'muted'        => __( 'Muted Metadata Ink', 'ultra-fast' ),
						);
						foreach ( $ultra_fast_color_fields as $ultra_fast_key => $ultra_fast_label ) :
							?>
							<tr>
								<th scope="row">
									<label for="uf-color-<?php echo esc_attr( $ultra_fast_key ); ?>"><?php echo esc_html( $ultra_fast_label ); ?></label>
								</th>
								<td>
									<input
										type="text"
										id="uf-color-<?php echo esc_attr( $ultra_fast_key ); ?>"
										name="ultra_fast_options[<?php echo esc_attr( $ultra_fast_key ); ?>]"
										value="<?php echo esc_attr( $ultra_fast_opts[ $ultra_fast_key ] ); ?>"
										class="uf-color-picker"
										data-color-key="<?php echo esc_attr( $ultra_fast_key ); ?>"
									/>
								</td>
							</tr>
						<?php endforeach; ?>
					</table>
				</section>
			</div>

			<section class="uf-admin-card" aria-labelledby="uf-section-editorial">
				<h2 id="uf-section-editorial"><?php esc_html_e( 'Editorial Elements & Navigation', 'ultra-fast' ); ?></h2>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><?php esc_html_e( 'Template Toggles', 'ultra-fast' ); ?></th>
						<td class="uf-checkbox-stack">
							<label>
								<input type="checkbox" name="ultra_fast_options[show_featured_slider]" value="1" <?php checked( ! empty( $ultra_fast_opts['show_featured_slider'] ) ); ?> />
								<?php esc_html_e( 'Display animated Featured Articles slideshow on the homepage', 'ultra-fast' ); ?>
							</label>
							<label>
								<input type="checkbox" name="ultra_fast_options[show_breadcrumbs]" value="1" <?php checked( ! empty( $ultra_fast_opts['show_breadcrumbs'] ) ); ?> />
								<?php esc_html_e( 'Display semantic breadcrumb navigation on interior views', 'ultra-fast' ); ?>
							</label>
							<label>
								<input type="checkbox" name="ultra_fast_options[show_author_box]" value="1" <?php checked( ! empty( $ultra_fast_opts['show_author_box'] ) ); ?> />
								<?php esc_html_e( 'Display author biography card below single articles', 'ultra-fast' ); ?>
							</label>
							<label>
								<input type="checkbox" name="ultra_fast_options[show_more_stories]" value="1" <?php checked( ! empty( $ultra_fast_opts['show_more_stories'] ) ); ?> />
								<?php esc_html_e( 'Display "More Stories" showcase band above the footer on single posts', 'ultra-fast' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="uf-cta-label"><?php esc_html_e( 'Header Action Button', 'ultra-fast' ); ?></label>
						</th>
						<td>
							<div class="uf-inline-fields">
								<input type="text" id="uf-cta-label" name="ultra_fast_options[cta_label]" value="<?php echo esc_attr( $ultra_fast_opts['cta_label'] ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'Optional button label (e.g., Subscribe)', 'ultra-fast' ); ?>" />
								<input type="text" id="uf-cta-url" name="ultra_fast_options[cta_url]" value="<?php echo esc_attr( $ultra_fast_opts['cta_url'] ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'URL or #anchor', 'ultra-fast' ); ?>" aria-label="<?php esc_attr_e( 'Header Action Button URL', 'ultra-fast' ); ?>" />
							</div>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="uf-footer-tagline"><?php esc_html_e( 'Footer Tagline', 'ultra-fast' ); ?></label>
						</th>
						<td>
							<textarea id="uf-footer-tagline" name="ultra_fast_options[footer_tagline]" rows="2" class="large-text" placeholder="<?php esc_attr_e( 'Optional short publication note shown in the footer.', 'ultra-fast' ); ?>"><?php echo esc_textarea( $ultra_fast_opts['footer_tagline'] ); ?></textarea>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Fallback Author Avatar', 'ultra-fast' ); ?></th>
						<td>
							<div class="uf-media-picker">
								<input type="hidden" id="uf-avatar-id" name="ultra_fast_options[author_bio_avatar_id]" value="<?php echo esc_attr( (int) $ultra_fast_opts['author_bio_avatar_id'] ); ?>" />
								<div id="uf-avatar-preview" class="uf-avatar-preview">
									<?php if ( $ultra_fast_avatar ) : ?>
										<img src="<?php echo esc_url( $ultra_fast_avatar ); ?>" alt="" width="48" height="48" />
									<?php else : ?>
										<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/default-avatar.svg' ); ?>" alt="" width="48" height="48" />
									<?php endif; ?>
								</div>
								<button type="button" class="button" id="uf-avatar-select"><?php esc_html_e( 'Choose Image', 'ultra-fast' ); ?></button>
								<button type="button" class="button" id="uf-avatar-clear" <?php disabled( empty( $ultra_fast_opts['author_bio_avatar_id'] ) ); ?>><?php esc_html_e( 'Reset Default', 'ultra-fast' ); ?></button>
							</div>
							<p class="description"><?php esc_html_e( 'You can also assign a native menu under Appearance -> Menus -> Social Links Menu.', 'ultra-fast' ); ?></p>
						</td>
					</tr>
				</table>
			</section>

			<section class="uf-admin-card" aria-labelledby="uf-section-contact-social">
				<h2 id="uf-section-contact-social"><?php esc_html_e( 'Contact & Social Media Icons', 'ultra-fast' ); ?></h2>
				<p class="description"><?php esc_html_e( 'Add optional editorial contact channels and social media profile icons for the footer and sidebar. Native Appearance -> Menus -> Social Links Menu overrides the direct profile URLs automatically when assigned.', 'ultra-fast' ); ?></p>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><?php esc_html_e( 'Sidebar Contact Card', 'ultra-fast' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="ultra_fast_options[show_contact_widget]" value="1" <?php checked( ! empty( $ultra_fast_opts['show_contact_widget'] ) ); ?> />
								<?php esc_html_e( 'Display a frosted glass Contact & Follow card in the sidebar when contact or social fields are set', 'ultra-fast' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="uf-contact-email"><?php esc_html_e( 'Contact Email', 'ultra-fast' ); ?></label></th>
						<td><input type="email" id="uf-contact-email" name="ultra_fast_options[contact_email]" value="<?php echo esc_attr( $ultra_fast_opts['contact_email'] ); ?>" class="regular-text" placeholder="editorial@example.com" /></td>
					</tr>
					<tr>
						<th scope="row"><label for="uf-contact-phone"><?php esc_html_e( 'Phone Number', 'ultra-fast' ); ?></label></th>
						<td><input type="text" id="uf-contact-phone" name="ultra_fast_options[contact_phone]" value="<?php echo esc_attr( $ultra_fast_opts['contact_phone'] ); ?>" class="regular-text" placeholder="+62 812-3456-7890" /></td>
					</tr>
					<tr>
						<th scope="row"><label for="uf-contact-whatsapp"><?php esc_html_e( 'WhatsApp Number or Link', 'ultra-fast' ); ?></label></th>
						<td><input type="text" id="uf-contact-whatsapp" name="ultra_fast_options[contact_whatsapp]" value="<?php echo esc_attr( $ultra_fast_opts['contact_whatsapp'] ); ?>" class="regular-text" placeholder="+6281234567890 or https://wa.me/..." /></td>
					</tr>
					<tr>
						<th scope="row"><label for="uf-contact-address"><?php esc_html_e( 'Location / Newsroom Address', 'ultra-fast' ); ?></label></th>
						<td><input type="text" id="uf-contact-address" name="ultra_fast_options[contact_address]" value="<?php echo esc_attr( $ultra_fast_opts['contact_address'] ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'Jakarta, Indonesia', 'ultra-fast' ); ?>" /></td>
					</tr>
					<tr>
						<th scope="row"><label for="uf-contact-page-url"><?php esc_html_e( 'Contact Page Button', 'ultra-fast' ); ?></label></th>
						<td>
							<div class="uf-inline-fields">
								<input type="text" id="uf-contact-btn-label" name="ultra_fast_options[contact_btn_label]" value="<?php echo esc_attr( $ultra_fast_opts['contact_btn_label'] ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'Contact Us', 'ultra-fast' ); ?>" aria-label="<?php esc_attr_e( 'Contact Button Label', 'ultra-fast' ); ?>" />
								<input type="text" id="uf-contact-page-url" name="ultra_fast_options[contact_page_url]" value="<?php echo esc_attr( $ultra_fast_opts['contact_page_url'] ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'https://example.com/contact or #contact', 'ultra-fast' ); ?>" />
							</div>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="uf-social-style"><?php esc_html_e( 'Social Icon Style', 'ultra-fast' ); ?></label></th>
						<td>
							<select id="uf-social-style" name="ultra_fast_options[social_style]">
								<option value="orb" <?php selected( $ultra_fast_opts['social_style'], 'orb' ); ?>><?php esc_html_e( 'Glass Orbs (Circular Icons)', 'ultra-fast' ); ?></option>
								<option value="outline" <?php selected( $ultra_fast_opts['social_style'], 'outline' ); ?>><?php esc_html_e( 'Rounded Glass Squares', 'ultra-fast' ); ?></option>
								<option value="pill" <?php selected( $ultra_fast_opts['social_style'], 'pill' ); ?>><?php esc_html_e( 'Icon + Label Pills', 'ultra-fast' ); ?></option>
							</select>
						</td>
					</tr>
					<?php
					$ultra_fast_social_fields = array(
						'social_instagram' => array( __( 'Instagram URL', 'ultra-fast' ), 'https://instagram.com/username' ),
						'social_x'         => array( __( 'X (Twitter) URL', 'ultra-fast' ), 'https://x.com/username' ),
						'social_youtube'   => array( __( 'YouTube URL', 'ultra-fast' ), 'https://youtube.com/@channel' ),
						'social_tiktok'    => array( __( 'TikTok URL', 'ultra-fast' ), 'https://tiktok.com/@username' ),
						'social_facebook'  => array( __( 'Facebook URL', 'ultra-fast' ), 'https://facebook.com/page' ),
						'social_linkedin'  => array( __( 'LinkedIn URL', 'ultra-fast' ), 'https://linkedin.com/company/name' ),
						'social_telegram'  => array( __( 'Telegram URL', 'ultra-fast' ), 'https://t.me/channel' ),
						'social_github'    => array( __( 'GitHub URL', 'ultra-fast' ), 'https://github.com/username' ),
					);
					foreach ( $ultra_fast_social_fields as $ultra_fast_skey => $ultra_fast_smeta ) :
						?>
						<tr>
							<th scope="row"><label for="uf-<?php echo esc_attr( $ultra_fast_skey ); ?>"><?php echo esc_html( $ultra_fast_smeta[0] ); ?></label></th>
							<td>
								<input
									type="url"
									id="uf-<?php echo esc_attr( $ultra_fast_skey ); ?>"
									name="ultra_fast_options[<?php echo esc_attr( $ultra_fast_skey ); ?>]"
									value="<?php echo esc_attr( $ultra_fast_opts[ $ultra_fast_skey ] ); ?>"
									class="regular-text"
									placeholder="<?php echo esc_attr( $ultra_fast_smeta[1] ); ?>"
								/>
							</td>
						</tr>
					<?php endforeach; ?>
				</table>
			</section>

			<?php if ( ! empty( $ultra_fast_status ) ) : ?>
				<section class="uf-admin-card uf-status-card" aria-labelledby="uf-section-seo-status">
					<h2 id="uf-section-seo-status"><?php esc_html_e( 'SEO & Structured Data Integration', 'ultra-fast' ); ?></h2>
					<?php if ( ! empty( $ultra_fast_status['companion_active'] ) ) : ?>
						<p class="uf-status-pill is-active"><?php esc_html_e( 'Ultra Fast Companion Active', 'ultra-fast' ); ?></p>
						<p class="description">
							<?php esc_html_e( 'Technical SEO, Schema.org @graph JSON-LD, and /llms.txt are managed via Settings -> Ultra Fast Companion.', 'ultra-fast' ); ?>
						</p>
						<p>
							<a class="button" href="<?php echo esc_url( admin_url( 'options-general.php?page=ultra-fast-companion' ) ); ?>"><?php esc_html_e( 'Open Companion Settings', 'ultra-fast' ); ?></a>
						</p>
					<?php elseif ( ! empty( $ultra_fast_status['seo_plugin_name'] ) ) : ?>
						<p class="uf-status-pill is-active">
							<?php
							/* translators: %s: detected SEO plugin name */
							printf( esc_html__( 'SEO Plugin Active: %s', 'ultra-fast' ), esc_html( $ultra_fast_status['seo_plugin_name'] ) );
							?>
						</p>
						<p class="description"><?php esc_html_e( 'Ultra Fast stays strictly presentational so your SEO plugin manages metadata and structured data cleanly without conflicts.', 'ultra-fast' ); ?></p>
					<?php else : ?>
						<p class="uf-status-pill"><?php esc_html_e( 'Theme-Only Presentational Mode', 'ultra-fast' ); ?></p>
						<p class="description">
							<?php esc_html_e( 'Following WordPress.org best practices, Ultra Fast keeps SEO metadata out of the theme. Activate the optional Ultra Fast Companion plugin or browse compatible SEO plugins from the WordPress.org directory.', 'ultra-fast' ); ?>
						</p>
						<p class="uf-status-actions">
							<?php if ( ! empty( $ultra_fast_status['companion_installed'] ) && current_user_can( 'activate_plugins' ) ) : ?>
								<?php
								$ultra_fast_activate_url = wp_nonce_url(
									admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( $ultra_fast_status['companion_file'] ) ),
									'activate-plugin_' . $ultra_fast_status['companion_file']
								);
								?>
								<a class="button button-primary" href="<?php echo esc_url( $ultra_fast_activate_url ); ?>"><?php esc_html_e( 'Activate Ultra Fast Companion', 'ultra-fast' ); ?></a>
							<?php endif; ?>
							<a class="button" href="<?php echo esc_url( admin_url( 'plugin-install.php?s=seo&tab=search&type=term' ) ); ?>"><?php esc_html_e( 'Browse SEO Plugins on WordPress.org', 'ultra-fast' ); ?></a>
						</p>
					<?php endif; ?>
				</section>
			<?php endif; ?>

			<?php submit_button( __( 'Save Ultra Fast Settings', 'ultra-fast' ) ); ?>
		</form>
	</div>
	<?php
}

/**
 * Build the @font-face declarations and :root CSS custom property sheet.
 *
 * Output cleanly via wp_add_inline_style( 'ultra-fast-theme', ultra_fast_build_dynamic_css() ).
 *
 * @return string
 */
function ultra_fast_build_dynamic_css() {
	$opts          = ultra_fast_get_options();
	$font_dir_uri  = get_template_directory_uri() . '/assets/fonts';
	$surface_rgb   = ultra_fast_hex_to_rgb_triplet( $opts['surface_bg'] );
	$accent_rgb    = ultra_fast_hex_to_rgb_triplet( $opts['accent'] );
	$is_dark       = ultra_fast_is_dark_canvas( $opts );
	$alpha         = max( 0.05, min( 1.0, ( (int) $opts['glass_opacity'] ) / 100 ) );
	$alpha_strong  = min( 1.0, $alpha + ( $is_dark ? 0.30 : 0.16 ) );
	$alpha_subtle  = max( 0.08, $alpha * 0.65 );
	$accent_ink    = ( ultra_fast_hex_luminance( $opts['accent'] ) > 0.38 ) ? '#0b1117' : '#ffffff';
	$border_color  = $is_dark ? 'rgba(226, 232, 240, 0.15)' : 'rgba(255, 255, 255, 0.72)';
	$border_strong = $is_dark ? 'rgba(226, 232, 240, 0.25)' : 'rgba(15, 23, 42, 0.15)';
	$input_bg      = $is_dark ? 'rgba(15, 23, 42, 0.58)' : 'rgba(255, 255, 255, 0.48)';
	$code_bg       = $is_dark ? 'rgba(148, 163, 184, 0.16)' : 'rgba(15, 23, 42, 0.055)';
	$shadow        = $is_dark
		? '0 16px 38px -14px rgba(0, 0, 0, 0.62), inset 0 1px 0 rgba(255, 255, 255, 0.14)'
		: '0 14px 36px -14px rgba(15, 23, 42, 0.12), 0 2px 8px -2px rgba(15, 23, 42, 0.05), inset 0 1.5px 0 rgba(255, 255, 255, 0.96), inset 1px 0 0 rgba(255, 255, 255, 0.68), inset 0 -1px 0 rgba(148, 163, 184, 0.20)';

	$css  = "@font-face{font-family:'Inter';src:url('" . esc_url_raw( $font_dir_uri . '/inter-variable-latin.woff2' ) . "') format('woff2');font-weight:100 900;font-style:normal;font-display:swap;}";
	$css .= "@font-face{font-family:'Manrope';src:url('" . esc_url_raw( $font_dir_uri . '/manrope-variable-latin.woff2' ) . "') format('woff2');font-weight:200 800;font-style:normal;font-display:swap;}";
	$css .= ':root{';
	$css .= '--uf-canvas:' . $opts['canvas_bg'] . ';';
	$css .= '--uf-surface-hex:' . $opts['surface_bg'] . ';';
	$css .= '--uf-surface-rgb:' . $surface_rgb . ';';
	$css .= '--uf-accent:' . $opts['accent'] . ';';
	$css .= '--uf-accent-rgb:' . $accent_rgb . ';';
	$css .= '--uf-accent-hover:' . $opts['accent_hover'] . ';';
	$css .= '--uf-accent-ink:' . $accent_ink . ';';
	$css .= '--uf-heading:' . $opts['heading'] . ';';
	$css .= '--uf-body:' . $opts['body'] . ';';
	$css .= '--uf-muted:' . $opts['muted'] . ';';
	$css .= '--uf-glass-alpha:' . number_format( $alpha, 2, '.', '' ) . ';';
	$css .= '--uf-glass-alpha-strong:' . number_format( $alpha_strong, 2, '.', '' ) . ';';
	$css .= '--uf-glass-alpha-subtle:' . number_format( $alpha_subtle, 2, '.', '' ) . ';';
	$css .= '--uf-glass-blur:' . (int) $opts['glass_blur'] . 'px;';
	$css .= '--uf-radius:' . (int) $opts['box_radius'] . 'px;';
	$css .= '--uf-radius-sm:' . max( 0, (int) $opts['box_radius'] - 2 ) . 'px;';
	$css .= '--uf-border:' . $border_color . ';';
	$css .= '--uf-border-strong:' . $border_strong . ';';
	$css .= '--uf-input-bg:' . $input_bg . ';';
	$css .= '--uf-code-bg:' . $code_bg . ';';
	$css .= '--uf-shadow:' . $shadow . ';';
	$css .= '}';

	return $css;
}
