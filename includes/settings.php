<?php
/**
 * Settings -> Ultra Fast Companion page and option helpers.
 *
 * @package Ultra_Fast_Companion
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return default option values for Ultra Fast Companion.
 *
 * @return array<string, mixed>
 */
function ultra_fast_companion_get_defaults() {
	return array(
		'seo_enabled'         => 1,
		'llms_enabled'        => 1,
		'perf_disable_emojis' => 0,
		'perf_trim_block_css' => 0,
		'wc_return_enabled'   => 0,
		'wc_return_country'   => 'US',
		'wc_return_days'      => 30,
		'wc_return_method'    => 'https://schema.org/ReturnByMail',
		'wc_return_fees'      => 'https://schema.org/FreeReturn',
	);
}

/**
 * Retrieve saved companion options merged with defaults.
 *
 * @return array<string, mixed>
 */
function ultra_fast_companion_get_options() {
	$saved = get_option( 'ultra_fast_companion_options', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	return wp_parse_args( $saved, ultra_fast_companion_get_defaults() );
}

/**
 * Sanitize companion options before saving.
 *
 * @param mixed $input Raw submitted option array.
 * @return array<string, mixed>
 */
function ultra_fast_companion_sanitize_options( $input ) {
	$defaults = ultra_fast_companion_get_defaults();
	if ( ! is_array( $input ) ) {
		return $defaults;
	}

	$allowed_methods = array(
		'https://schema.org/ReturnByMail',
		'https://schema.org/ReturnInStore',
		'https://schema.org/ReturnAtKiosk',
	);
	$allowed_fees    = array(
		'https://schema.org/FreeReturn',
		'https://schema.org/ReturnShippingFees',
		'https://schema.org/ReturnFeesCustomerResponsibility',
	);

	$country = isset( $input['wc_return_country'] )
		? strtoupper( preg_replace( '/[^A-Za-z]/', '', (string) wp_unslash( $input['wc_return_country'] ) ) )
		: $defaults['wc_return_country'];
	if ( 2 !== strlen( $country ) ) {
		$country = $defaults['wc_return_country'];
	}

	$method = isset( $input['wc_return_method'] ) ? esc_url_raw( wp_unslash( $input['wc_return_method'] ) ) : $defaults['wc_return_method'];
	$fees   = isset( $input['wc_return_fees'] ) ? esc_url_raw( wp_unslash( $input['wc_return_fees'] ) ) : $defaults['wc_return_fees'];

	return array(
		'seo_enabled'         => ! empty( $input['seo_enabled'] ) ? 1 : 0,
		'llms_enabled'        => ! empty( $input['llms_enabled'] ) ? 1 : 0,
		'perf_disable_emojis' => ! empty( $input['perf_disable_emojis'] ) ? 1 : 0,
		'perf_trim_block_css' => ! empty( $input['perf_trim_block_css'] ) ? 1 : 0,
		'wc_return_enabled'   => ! empty( $input['wc_return_enabled'] ) ? 1 : 0,
		'wc_return_country'   => $country,
		'wc_return_days'      => isset( $input['wc_return_days'] ) ? max( 1, min( 365, (int) $input['wc_return_days'] ) ) : $defaults['wc_return_days'],
		'wc_return_method'    => in_array( $method, $allowed_methods, true ) ? $method : $defaults['wc_return_method'],
		'wc_return_fees'      => in_array( $fees, $allowed_fees, true ) ? $fees : $defaults['wc_return_fees'],
	);
}

/**
 * Register companion settings via WordPress Settings API.
 */
function ultra_fast_companion_register_settings() {
	register_setting(
		'ultra_fast_companion_group',
		'ultra_fast_companion_options',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'ultra_fast_companion_sanitize_options',
			'default'           => ultra_fast_companion_get_defaults(),
		)
	);
}
add_action( 'admin_init', 'ultra_fast_companion_register_settings' );

/**
 * Register Settings -> Ultra Fast Companion admin page.
 */
function ultra_fast_companion_add_settings_page() {
	add_options_page(
		__( 'Ultra Fast Companion', 'ultra-fast-companion' ),
		__( 'Ultra Fast Companion', 'ultra-fast-companion' ),
		'manage_options',
		'ultra-fast-companion',
		'ultra_fast_companion_render_settings_page'
	);
}
add_action( 'admin_menu', 'ultra_fast_companion_add_settings_page' );

/**
 * Render Settings -> Ultra Fast Companion screen.
 */
function ultra_fast_companion_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$opts         = ultra_fast_companion_get_options();
	$has_external = ultra_fast_companion_has_seo_plugin();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Ultra Fast Companion Settings', 'ultra-fast-companion' ); ?></h1>
		<p>
			<?php esc_html_e( 'Manage Technical SEO, connected Schema.org @graph JSON-LD, dynamic /llms.txt, and opt-in front-end trimming.', 'ultra-fast-companion' ); ?>
		</p>

		<?php if ( $has_external ) : ?>
			<div class="notice notice-info inline">
				<p>
					<strong><?php esc_html_e( 'Auto-Yield Active:', 'ultra-fast-companion' ); ?></strong>
					<?php esc_html_e( 'A dedicated SEO plugin was detected. Ultra Fast Companion has automatically yielded all SEO meta tags, canonicals, and Schema.org JSON-LD to prevent duplicates.', 'ultra-fast-companion' ); ?>
				</p>
			</div>
		<?php endif; ?>

		<form method="post" action="options.php">
			<?php settings_fields( 'ultra_fast_companion_group' ); ?>

			<h2><?php esc_html_e( 'Technical SEO & Agentic Browsing', 'ultra-fast-companion' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'Technical SEO & Schema.org @graph', 'ultra-fast-companion' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="ultra_fast_companion_options[seo_enabled]" value="1" <?php checked( ! empty( $opts['seo_enabled'] ) ); ?> />
							<?php esc_html_e( 'Enable meta descriptions, non-singular canonicals, robots rules, Open Graph, Twitter Cards, and connected Schema.org @graph JSON-LD (auto-yields to Yoast, Rank Math, AIOSEO, SEOPress, and TSF).', 'ultra-fast-companion' ); ?>
						</label>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Dynamic /llms.txt Endpoint', 'ultra-fast-companion' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="ultra_fast_companion_options[llms_enabled]" value="1" <?php checked( ! empty( $opts['llms_enabled'] ) ); ?> />
							<?php esc_html_e( 'Serve a dynamic Markdown /llms.txt index for AI assistants and crawlers (automatically yields if a physical llms.txt file exists on disk).', 'ultra-fast-companion' ); ?>
						</label>
					</td>
				</tr>
			</table>

			<h2><?php esc_html_e( 'Opt-In Performance Trimming', 'ultra-fast-companion' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'Emoji & Legacy Head Cleanup', 'ultra-fast-companion' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="ultra_fast_companion_options[perf_disable_emojis]" value="1" <?php checked( ! empty( $opts['perf_disable_emojis'] ) ); ?> />
							<?php esc_html_e( 'Remove WordPress emoji detection scripts/styles, generator tag, RSD link, WLW manifest, and shortlink headers.', 'ultra-fast-companion' ); ?>
						</label>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Non-Singular Core Block CSS Trim', 'ultra-fast-companion' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="ultra_fast_companion_options[perf_trim_block_css]" value="1" <?php checked( ! empty( $opts['perf_trim_block_css'] ) ); ?> />
							<?php esc_html_e( 'Dequeue unused core block stylesheets on archive, home, and search views while keeping them intact on singular posts and pages.', 'ultra-fast-companion' ); ?>
						</label>
					</td>
				</tr>
			</table>

			<h2><?php esc_html_e( 'WooCommerce MerchantReturnPolicy Schema', 'ultra-fast-companion' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'Enable Return Policy Enrichment', 'ultra-fast-companion' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="ultra_fast_companion_options[wc_return_enabled]" value="1" <?php checked( ! empty( $opts['wc_return_enabled'] ) ); ?> />
							<?php esc_html_e( 'Append hasMerchantReturnPolicy to WooCommerce Product & Offer structured data.', 'ultra-fast-companion' ); ?>
						</label>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="ufc-country"><?php esc_html_e( 'Applicable Country (ISO-2)', 'ultra-fast-companion' ); ?></label></th>
					<td><input type="text" id="ufc-country" name="ultra_fast_companion_options[wc_return_country]" value="<?php echo esc_attr( $opts['wc_return_country'] ); ?>" maxlength="2" class="small-text" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="ufc-days"><?php esc_html_e( 'Return Window (Days)', 'ultra-fast-companion' ); ?></label></th>
					<td><input type="number" id="ufc-days" name="ultra_fast_companion_options[wc_return_days]" value="<?php echo esc_attr( (int) $opts['wc_return_days'] ); ?>" min="1" max="365" class="small-text" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="ufc-method"><?php esc_html_e( 'Return Method', 'ultra-fast-companion' ); ?></label></th>
					<td>
						<select id="ufc-method" name="ultra_fast_companion_options[wc_return_method]">
							<option value="https://schema.org/ReturnByMail" <?php selected( $opts['wc_return_method'], 'https://schema.org/ReturnByMail' ); ?>><?php esc_html_e( 'Return by Mail', 'ultra-fast-companion' ); ?></option>
							<option value="https://schema.org/ReturnInStore" <?php selected( $opts['wc_return_method'], 'https://schema.org/ReturnInStore' ); ?>><?php esc_html_e( 'Return in Store', 'ultra-fast-companion' ); ?></option>
							<option value="https://schema.org/ReturnAtKiosk" <?php selected( $opts['wc_return_method'], 'https://schema.org/ReturnAtKiosk' ); ?>><?php esc_html_e( 'Return at Kiosk', 'ultra-fast-companion' ); ?></option>
						</select>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="ufc-fees"><?php esc_html_e( 'Return Fees', 'ultra-fast-companion' ); ?></label></th>
					<td>
						<select id="ufc-fees" name="ultra_fast_companion_options[wc_return_fees]">
							<option value="https://schema.org/FreeReturn" <?php selected( $opts['wc_return_fees'], 'https://schema.org/FreeReturn' ); ?>><?php esc_html_e( 'Free Return', 'ultra-fast-companion' ); ?></option>
							<option value="https://schema.org/ReturnShippingFees" <?php selected( $opts['wc_return_fees'], 'https://schema.org/ReturnShippingFees' ); ?>><?php esc_html_e( 'Return Shipping Fees', 'ultra-fast-companion' ); ?></option>
							<option value="https://schema.org/ReturnFeesCustomerResponsibility" <?php selected( $opts['wc_return_fees'], 'https://schema.org/ReturnFeesCustomerResponsibility' ); ?>><?php esc_html_e( 'Customer Responsibility', 'ultra-fast-companion' ); ?></option>
						</select>
					</td>
				</tr>
			</table>

			<?php submit_button( __( 'Save Companion Settings', 'ultra-fast-companion' ) ); ?>
		</form>
	</div>
	<?php
}
