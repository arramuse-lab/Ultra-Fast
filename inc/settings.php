<?php
/**
 * Theme Settings page (Appearance -> xBack Settings) and dynamic CSS tokens.
 *
 * @package xBack
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return the built-in 1-click design presets.
 *
 * All default foreground/background pairs meet or exceed WCAG AA (4.5:1) contrast.
 *
 * @return array<string, array<string, mixed>>
 */
function xback_get_presets() {
	return array(
		'liquid-glass'   => array(
			'label'         => __( 'Liquid Glass', 'xback' ),
			'description'   => __( 'Frosted translucent glass surfaces, borderless 6px architecture, and soft radial lighting.', 'xback' ),
			'canvas_bg'     => '#eef1f5',
			'surface_bg'    => '#ffffff',
			'accent'        => '#0d6e6e',
			'accent_hover'  => '#095252',
			'heading'       => '#0f172a',
			'body'          => '#334155',
			'muted'         => '#475569',
			'glass_opacity' => 18,
			'glass_blur'    => 18,
			'box_radius'    => 6,
			'borderless'    => 1,
			'ambient_glow'  => 1,
			'is_dark'       => 0,
		),
		'default-white'  => array(
			'label'         => __( 'Default White', 'xback' ),
			'description'   => __( 'Crisp pure-white editorial layout with hairline structure and refined cobalt accents.', 'xback' ),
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
			'label'         => __( 'Flat Box', 'xback' ),
			'description'   => __( 'Sharp 0px archival print geometry on warm paper canvas with structured 1px rules.', 'xback' ),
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
			'label'         => __( 'Midnight Glass', 'xback' ),
			'description'   => __( 'Smoked dark obsidian glass with high-contrast slate typography and coastal sky highlights.', 'xback' ),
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
 * Return default option values for xBack.
 *
 * @return array<string, mixed>
 */
function xback_get_defaults() {
	$presets = xback_get_presets();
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
		'show_breadcrumbs'     => 1,
		'show_more_stories'    => 1,
		'show_author_box'      => 1,
		'author_bio_avatar_id' => 0,
		'cta_label'            => '',
		'cta_url'              => '',
		'footer_tagline'       => '',
	);
}

/**
 * Retrieve saved theme options merged with defaults.
 *
 * @return array<string, mixed>
 */
function xback_get_options() {
	$saved = get_option( 'xback_options', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	return wp_parse_args( $saved, xback_get_defaults() );
}

/**
 * Convert a 6-digit hex color to an "r, g, b" triplet.
 *
 * @param string $hex Hex color string.
 * @return string
 */
function xback_hex_to_rgb_triplet( $hex ) {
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
function xback_hex_luminance( $hex ) {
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
function xback_is_dark_canvas( $opts = null ) {
	if ( null === $opts ) {
		$opts = xback_get_options();
	}
	return xback_hex_luminance( $opts['canvas_bg'] ) < 0.2;
}

/**
 * Sanitize theme options before saving via WordPress Settings API.
 *
 * @param mixed $input Raw submitted option array.
 * @return array<string, mixed>
 */
function xback_sanitize_options( $input ) {
	$defaults = xback_get_defaults();
	if ( ! is_array( $input ) ) {
		return $defaults;
	}

	$allowed_presets  = array_keys( xback_get_presets() );
	$allowed_sidebars = array( 'right', 'left', 'none' );

	$output = array();

	$preset           = isset( $input['preset'] ) ? sanitize_key( $input['preset'] ) : $defaults['preset'];
	$output['preset'] = in_array( $preset, $allowed_presets, true ) ? $preset : $defaults['preset'];

	$sidebar                    = isset( $input['sidebar_position'] ) ? sanitize_key( $input['sidebar_position'] ) : $defaults['sidebar_position'];
	$output['sidebar_position'] = in_array( $sidebar, $allowed_sidebars, true ) ? $sidebar : $defaults['sidebar_position'];

	$output['borderless']        = ! empty( $input['borderless'] ) ? 1 : 0;
	$output['ambient_glow']      = ! empty( $input['ambient_glow'] ) ? 1 : 0;
	$output['show_breadcrumbs']  = ! empty( $input['show_breadcrumbs'] ) ? 1 : 0;
	$output['show_more_stories'] = ! empty( $input['show_more_stories'] ) ? 1 : 0;
	$output['show_author_box']   = ! empty( $input['show_author_box'] ) ? 1 : 0;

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

	return $output;
}

/**
 * Register theme setting in WordPress Settings API.
 */
function xback_register_settings() {
	register_setting(
		'xback_settings_group',
		'xback_options',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'xback_sanitize_options',
			'default'           => xback_get_defaults(),
		)
	);
}
add_action( 'admin_init', 'xback_register_settings' );

/**
 * Add Appearance -> xBack Settings page.
 */
function xback_add_settings_page() {
	add_theme_page(
		__( 'xBack Settings', 'xback' ),
		__( 'xBack Settings', 'xback' ),
		'edit_theme_options',
		'xback-settings',
		'xback_render_settings_page'
	);
}
add_action( 'admin_menu', 'xback_add_settings_page' );

/**
 * Enqueue scoped admin styles and scripts ONLY on Appearance -> xBack Settings.
 *
 * @param string $hook_suffix Current admin screen hook suffix.
 */
function xback_enqueue_admin_assets( $hook_suffix ) {
	if ( 'appearance_page_xback-settings' !== $hook_suffix ) {
		return;
	}

	wp_enqueue_style( 'wp-color-picker' );
	wp_enqueue_media();

	wp_enqueue_style(
		'xback-admin',
		get_template_directory_uri() . '/assets/css/admin.css',
		array( 'wp-color-picker' ),
		XBACK_VERSION
	);

	wp_enqueue_script(
		'xback-admin',
		get_template_directory_uri() . '/assets/js/admin.js',
		array( 'jquery', 'wp-color-picker' ),
		XBACK_VERSION,
		true
	);

	wp_localize_script(
		'xback-admin',
		'xbackAdminData',
		array(
			'presets'     => xback_get_presets(),
			'mediaTitle'  => __( 'Select Default Author Avatar', 'xback' ),
			'mediaButton' => __( 'Use This Image', 'xback' ),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'xback_enqueue_admin_assets' );

/**
 * Render Appearance -> xBack Settings screen.
 */
function xback_render_settings_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$xback_opts    = xback_get_options();
	$xback_presets = xback_get_presets();
	$xback_status  = function_exists( 'xback_get_seo_companion_status' ) ? xback_get_seo_companion_status() : array();
	$xback_avatar  = ! empty( $xback_opts['author_bio_avatar_id'] )
		? wp_get_attachment_image_url( (int) $xback_opts['author_bio_avatar_id'], 'thumbnail' )
		: '';
	?>
	<div class="wrap xb-admin-wrap">
		<div class="xb-admin-header">
			<div>
				<h1><?php esc_html_e( 'xBack Theme Settings', 'xback' ); ?></h1>
				<p class="xb-admin-subtitle">
					<?php esc_html_e( 'Configure design presets, sidebar layout, glass surface tokens, and accessible color variables.', 'xback' ); ?>
				</p>
			</div>
			<span class="xb-admin-version">
				<?php
				/* translators: %s: theme version number */
				printf( esc_html__( 'Version %s', 'xback' ), esc_html( XBACK_VERSION ) );
				?>
			</span>
		</div>

		<?php settings_errors( 'xback_options' ); ?>

		<form method="post" action="options.php" class="xb-admin-form">
			<?php settings_fields( 'xback_settings_group' ); ?>

			<section class="xb-admin-card" aria-labelledby="xb-section-presets">
				<h2 id="xb-section-presets"><?php esc_html_e( '1-Click Design Presets', 'xback' ); ?></h2>
				<p class="description"><?php esc_html_e( 'Choosing a preset updates surface opacity, blur, radius, border mode, and all 7 WCAG AA color tokens automatically.', 'xback' ); ?></p>
				<div class="xb-preset-grid" role="radiogroup" aria-labelledby="xb-section-presets">
					<?php foreach ( $xback_presets as $xback_slug => $xback_preset ) : ?>
						<?php $xback_checked = ( $xback_opts['preset'] === $xback_slug ); ?>
						<label class="xb-preset-tile <?php echo $xback_checked ? 'is-selected' : ''; ?>" data-preset="<?php echo esc_attr( $xback_slug ); ?>">
							<input
								type="radio"
								name="xback_options[preset]"
								value="<?php echo esc_attr( $xback_slug ); ?>"
								class="xb-preset-radio"
								<?php checked( $xback_checked ); ?>
							/>
							<span class="xb-preset-swatch" style="background-color: <?php echo esc_attr( $xback_preset['canvas_bg'] ); ?>;">
								<span class="xb-preset-swatch-card" style="background-color: <?php echo esc_attr( $xback_preset['surface_bg'] ); ?>; border-radius: <?php echo esc_attr( min( 8, (int) $xback_preset['box_radius'] ) ); ?>px;">
									<span class="xb-preset-swatch-accent" style="background-color: <?php echo esc_attr( $xback_preset['accent'] ); ?>;"></span>
									<span class="xb-preset-swatch-line" style="background-color: <?php echo esc_attr( $xback_preset['heading'] ); ?>;"></span>
								</span>
							</span>
							<span class="xb-preset-title"><?php echo esc_html( $xback_preset['label'] ); ?></span>
							<span class="xb-preset-desc"><?php echo esc_html( $xback_preset['description'] ); ?></span>
						</label>
					<?php endforeach; ?>
				</div>
			</section>

			<div class="xb-admin-columns">
				<section class="xb-admin-card" aria-labelledby="xb-section-layout">
					<h2 id="xb-section-layout"><?php esc_html_e( 'Layout & Surface Geometry', 'xback' ); ?></h2>
					<table class="form-table" role="presentation">
						<tr>
							<th scope="row">
								<label for="xb-sidebar-position"><?php esc_html_e( 'Sidebar Position', 'xback' ); ?></label>
							</th>
							<td>
								<select id="xb-sidebar-position" name="xback_options[sidebar_position]">
									<option value="right" <?php selected( $xback_opts['sidebar_position'], 'right' ); ?>><?php esc_html_e( 'Right Sidebar (Default)', 'xback' ); ?></option>
									<option value="left" <?php selected( $xback_opts['sidebar_position'], 'left' ); ?>><?php esc_html_e( 'Left Sidebar', 'xback' ); ?></option>
									<option value="none" <?php selected( $xback_opts['sidebar_position'], 'none' ); ?>><?php esc_html_e( 'No Sidebar (Centered Single Column)', 'xback' ); ?></option>
								</select>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Card Border Mode', 'xback' ); ?></th>
							<td>
								<label>
									<input type="checkbox" id="xb-borderless" name="xback_options[borderless]" value="1" <?php checked( ! empty( $xback_opts['borderless'] ) ); ?> />
									<?php esc_html_e( 'Enable Non-Border surface mode (keeps form fields crisply defined)', 'xback' ); ?>
								</label>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Ambient Lighting', 'xback' ); ?></th>
							<td>
								<label>
									<input type="checkbox" id="xb-ambient-glow" name="xback_options[ambient_glow]" value="1" <?php checked( ! empty( $xback_opts['ambient_glow'] ) ); ?> />
									<?php esc_html_e( 'Enable smooth radial ambient wash behind translucent surfaces', 'xback' ); ?>
								</label>
							</td>
						</tr>
						<tr>
							<th scope="row">
								<label for="xb-box-radius"><?php esc_html_e( 'Corner Radius', 'xback' ); ?></label>
							</th>
							<td>
								<div class="xb-range-row">
									<input type="range" id="xb-box-radius" name="xback_options[box_radius]" min="0" max="24" step="1" value="<?php echo esc_attr( $xback_opts['box_radius'] ); ?>" data-unit="px" />
									<output for="xb-box-radius"><?php echo esc_html( $xback_opts['box_radius'] . 'px' ); ?></output>
								</div>
							</td>
						</tr>
						<tr>
							<th scope="row">
								<label for="xb-glass-opacity"><?php esc_html_e( 'Surface Opacity', 'xback' ); ?></label>
							</th>
							<td>
								<div class="xb-range-row">
									<input type="range" id="xb-glass-opacity" name="xback_options[glass_opacity]" min="5" max="100" step="1" value="<?php echo esc_attr( $xback_opts['glass_opacity'] ); ?>" data-unit="%" />
									<output for="xb-glass-opacity"><?php echo esc_html( $xback_opts['glass_opacity'] . '%' ); ?></output>
								</div>
							</td>
						</tr>
						<tr>
							<th scope="row">
								<label for="xb-glass-blur"><?php esc_html_e( 'Backdrop Blur', 'xback' ); ?></label>
							</th>
							<td>
								<div class="xb-range-row">
									<input type="range" id="xb-glass-blur" name="xback_options[glass_blur]" min="0" max="32" step="1" value="<?php echo esc_attr( $xback_opts['glass_blur'] ); ?>" data-unit="px" />
									<output for="xb-glass-blur"><?php echo esc_html( $xback_opts['glass_blur'] . 'px' ); ?></output>
								</div>
							</td>
						</tr>
					</table>
				</section>

				<section class="xb-admin-card" aria-labelledby="xb-section-colors">
					<h2 id="xb-section-colors"><?php esc_html_e( 'Color Tokens (WCAG AA)', 'xback' ); ?></h2>
					<table class="form-table" role="presentation">
						<?php
						$xback_color_fields = array(
							'canvas_bg'    => __( 'Canvas Background', 'xback' ),
							'surface_bg'   => __( 'Surface / Glass Tint', 'xback' ),
							'accent'       => __( 'Accent Color', 'xback' ),
							'accent_hover' => __( 'Accent Hover', 'xback' ),
							'heading'      => __( 'Heading Ink', 'xback' ),
							'body'         => __( 'Body Text Ink', 'xback' ),
							'muted'        => __( 'Muted Metadata Ink', 'xback' ),
						);
						foreach ( $xback_color_fields as $xback_key => $xback_label ) :
							?>
							<tr>
								<th scope="row">
									<label for="xb-color-<?php echo esc_attr( $xback_key ); ?>"><?php echo esc_html( $xback_label ); ?></label>
								</th>
								<td>
									<input
										type="text"
										id="xb-color-<?php echo esc_attr( $xback_key ); ?>"
										name="xback_options[<?php echo esc_attr( $xback_key ); ?>]"
										value="<?php echo esc_attr( $xback_opts[ $xback_key ] ); ?>"
										class="xb-color-picker"
										data-color-key="<?php echo esc_attr( $xback_key ); ?>"
									/>
								</td>
							</tr>
						<?php endforeach; ?>
					</table>
				</section>
			</div>

			<section class="xb-admin-card" aria-labelledby="xb-section-editorial">
				<h2 id="xb-section-editorial"><?php esc_html_e( 'Editorial Elements & Navigation', 'xback' ); ?></h2>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><?php esc_html_e( 'Template Toggles', 'xback' ); ?></th>
						<td class="xb-checkbox-stack">
							<label>
								<input type="checkbox" name="xback_options[show_breadcrumbs]" value="1" <?php checked( ! empty( $xback_opts['show_breadcrumbs'] ) ); ?> />
								<?php esc_html_e( 'Display semantic breadcrumb navigation on interior views', 'xback' ); ?>
							</label>
							<label>
								<input type="checkbox" name="xback_options[show_author_box]" value="1" <?php checked( ! empty( $xback_opts['show_author_box'] ) ); ?> />
								<?php esc_html_e( 'Display author biography card below single articles', 'xback' ); ?>
							</label>
							<label>
								<input type="checkbox" name="xback_options[show_more_stories]" value="1" <?php checked( ! empty( $xback_opts['show_more_stories'] ) ); ?> />
								<?php esc_html_e( 'Display "More Stories" showcase band above the footer on single posts', 'xback' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="xb-cta-label"><?php esc_html_e( 'Header Action Button', 'xback' ); ?></label>
						</th>
						<td>
							<div class="xb-inline-fields">
								<input type="text" id="xb-cta-label" name="xback_options[cta_label]" value="<?php echo esc_attr( $xback_opts['cta_label'] ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'Optional button label (e.g., Subscribe)', 'xback' ); ?>" />
								<input type="text" id="xb-cta-url" name="xback_options[cta_url]" value="<?php echo esc_attr( $xback_opts['cta_url'] ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'URL or #anchor', 'xback' ); ?>" aria-label="<?php esc_attr_e( 'Header Action Button URL', 'xback' ); ?>" />
							</div>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="xb-footer-tagline"><?php esc_html_e( 'Footer Tagline', 'xback' ); ?></label>
						</th>
						<td>
							<textarea id="xb-footer-tagline" name="xback_options[footer_tagline]" rows="2" class="large-text" placeholder="<?php esc_attr_e( 'Optional short publication note shown in the footer.', 'xback' ); ?>"><?php echo esc_textarea( $xback_opts['footer_tagline'] ); ?></textarea>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Fallback Author Avatar', 'xback' ); ?></th>
						<td>
							<div class="xb-media-picker">
								<input type="hidden" id="xb-avatar-id" name="xback_options[author_bio_avatar_id]" value="<?php echo esc_attr( (int) $xback_opts['author_bio_avatar_id'] ); ?>" />
								<div id="xb-avatar-preview" class="xb-avatar-preview">
									<?php if ( $xback_avatar ) : ?>
										<img src="<?php echo esc_url( $xback_avatar ); ?>" alt="" width="48" height="48" />
									<?php else : ?>
										<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/default-avatar.svg' ); ?>" alt="" width="48" height="48" />
									<?php endif; ?>
								</div>
								<button type="button" class="button" id="xb-avatar-select"><?php esc_html_e( 'Choose Image', 'xback' ); ?></button>
								<button type="button" class="button" id="xb-avatar-clear" <?php disabled( empty( $xback_opts['author_bio_avatar_id'] ) ); ?>><?php esc_html_e( 'Reset Default', 'xback' ); ?></button>
							</div>
							<p class="description"><?php esc_html_e( 'Social icons are managed natively under Appearance -> Menus -> Social Links Menu.', 'xback' ); ?></p>
						</td>
					</tr>
				</table>
			</section>

			<?php if ( ! empty( $xback_status ) ) : ?>
				<section class="xb-admin-card xb-status-card" aria-labelledby="xb-section-seo-status">
					<h2 id="xb-section-seo-status"><?php esc_html_e( 'SEO & Structured Data Integration', 'xback' ); ?></h2>
					<?php if ( ! empty( $xback_status['companion_active'] ) ) : ?>
						<p class="xb-status-pill is-active"><?php esc_html_e( 'xBack Companion Active', 'xback' ); ?></p>
						<p class="description">
							<?php esc_html_e( 'Technical SEO, Schema.org @graph JSON-LD, and /llms.txt are managed via Settings -> xBack Companion.', 'xback' ); ?>
						</p>
						<p>
							<a class="button" href="<?php echo esc_url( admin_url( 'options-general.php?page=xback-companion' ) ); ?>"><?php esc_html_e( 'Open Companion Settings', 'xback' ); ?></a>
						</p>
					<?php elseif ( ! empty( $xback_status['seo_plugin_name'] ) ) : ?>
						<p class="xb-status-pill is-active">
							<?php
							/* translators: %s: detected SEO plugin name */
							printf( esc_html__( 'SEO Plugin Active: %s', 'xback' ), esc_html( $xback_status['seo_plugin_name'] ) );
							?>
						</p>
						<p class="description"><?php esc_html_e( 'xBack stays strictly presentational so your SEO plugin manages metadata and structured data cleanly without conflicts.', 'xback' ); ?></p>
					<?php else : ?>
						<p class="xb-status-pill"><?php esc_html_e( 'Theme-Only Presentational Mode', 'xback' ); ?></p>
						<p class="description">
							<?php esc_html_e( 'Following WordPress.org best practices, xBack keeps SEO metadata out of the theme. Activate the optional xBack Companion plugin or browse compatible SEO plugins from the WordPress.org directory.', 'xback' ); ?>
						</p>
						<p class="xb-status-actions">
							<?php if ( ! empty( $xback_status['companion_installed'] ) && current_user_can( 'activate_plugins' ) ) : ?>
								<?php
								$xback_activate_url = wp_nonce_url(
									admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( $xback_status['companion_file'] ) ),
									'activate-plugin_' . $xback_status['companion_file']
								);
								?>
								<a class="button button-primary" href="<?php echo esc_url( $xback_activate_url ); ?>"><?php esc_html_e( 'Activate xBack Companion', 'xback' ); ?></a>
							<?php endif; ?>
							<a class="button" href="<?php echo esc_url( admin_url( 'plugin-install.php?s=seo&tab=search&type=term' ) ); ?>"><?php esc_html_e( 'Browse SEO Plugins on WordPress.org', 'xback' ); ?></a>
						</p>
					<?php endif; ?>
				</section>
			<?php endif; ?>

			<?php submit_button( __( 'Save xBack Settings', 'xback' ) ); ?>
		</form>
	</div>
	<?php
}

/**
 * Build the @font-face declarations and :root CSS custom property sheet.
 *
 * Output cleanly via wp_add_inline_style( 'xback-theme', xback_build_dynamic_css() ).
 *
 * @return string
 */
function xback_build_dynamic_css() {
	$opts          = xback_get_options();
	$font_dir_uri  = get_template_directory_uri() . '/assets/fonts';
	$surface_rgb   = xback_hex_to_rgb_triplet( $opts['surface_bg'] );
	$accent_rgb    = xback_hex_to_rgb_triplet( $opts['accent'] );
	$is_dark       = xback_is_dark_canvas( $opts );
	$alpha         = max( 0.05, min( 1.0, ( (int) $opts['glass_opacity'] ) / 100 ) );
	$alpha_strong  = min( 1.0, $alpha + ( $is_dark ? 0.34 : 0.42 ) );
	$alpha_subtle  = max( 0.06, $alpha * 0.65 );
	$accent_ink    = ( xback_hex_luminance( $opts['accent'] ) > 0.38 ) ? '#0b1117' : '#ffffff';
	$border_color  = $is_dark ? 'rgba(226, 232, 240, 0.14)' : 'rgba(15, 23, 42, 0.10)';
	$border_strong = $is_dark ? 'rgba(226, 232, 240, 0.24)' : 'rgba(15, 23, 42, 0.20)';
	$input_bg      = $is_dark ? 'rgba(15, 23, 42, 0.65)' : 'rgba(15, 23, 42, 0.045)';
	$code_bg       = $is_dark ? 'rgba(148, 163, 184, 0.16)' : 'rgba(15, 23, 42, 0.06)';
	$shadow        = $is_dark
		? '0 14px 34px -14px rgba(0, 0, 0, 0.58), 0 1px 0 rgba(255, 255, 255, 0.05) inset'
		: '0 12px 30px -14px rgba(15, 23, 42, 0.12), 0 1px 0 rgba(255, 255, 255, 0.65) inset';

	$css  = "@font-face{font-family:'Inter';src:url('" . esc_url_raw( $font_dir_uri . '/inter-variable-latin.woff2' ) . "') format('woff2');font-weight:100 900;font-style:normal;font-display:swap;}";
	$css .= "@font-face{font-family:'Manrope';src:url('" . esc_url_raw( $font_dir_uri . '/manrope-variable-latin.woff2' ) . "') format('woff2');font-weight:200 800;font-style:normal;font-display:swap;}";
	$css .= ':root{';
	$css .= '--xb-canvas:' . $opts['canvas_bg'] . ';';
	$css .= '--xb-surface-hex:' . $opts['surface_bg'] . ';';
	$css .= '--xb-surface-rgb:' . $surface_rgb . ';';
	$css .= '--xb-accent:' . $opts['accent'] . ';';
	$css .= '--xb-accent-rgb:' . $accent_rgb . ';';
	$css .= '--xb-accent-hover:' . $opts['accent_hover'] . ';';
	$css .= '--xb-accent-ink:' . $accent_ink . ';';
	$css .= '--xb-heading:' . $opts['heading'] . ';';
	$css .= '--xb-body:' . $opts['body'] . ';';
	$css .= '--xb-muted:' . $opts['muted'] . ';';
	$css .= '--xb-glass-alpha:' . number_format( $alpha, 2, '.', '' ) . ';';
	$css .= '--xb-glass-alpha-strong:' . number_format( $alpha_strong, 2, '.', '' ) . ';';
	$css .= '--xb-glass-alpha-subtle:' . number_format( $alpha_subtle, 2, '.', '' ) . ';';
	$css .= '--xb-glass-blur:' . (int) $opts['glass_blur'] . 'px;';
	$css .= '--xb-radius:' . (int) $opts['box_radius'] . 'px;';
	$css .= '--xb-radius-sm:' . max( 0, (int) $opts['box_radius'] - 2 ) . 'px;';
	$css .= '--xb-border:' . $border_color . ';';
	$css .= '--xb-border-strong:' . $border_strong . ';';
	$css .= '--xb-input-bg:' . $input_bg . ';';
	$css .= '--xb-code-bg:' . $code_bg . ';';
	$css .= '--xb-shadow:' . $shadow . ';';
	$css .= '}';

	return $css;
}
