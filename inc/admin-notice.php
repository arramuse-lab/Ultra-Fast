<?php
/**
 * WordPress.org Section 6-compliant onboarding notice and SEO plugin status bridge.
 *
 * Zero activation redirects, zero auto-installs, zero external ZIP upsells.
 * Permanently dismissible per user via user meta with nonce verification.
 *
 * @package Ultra Fast
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return the list of major WordPress.org SEO plugins recognized for auto-yield.
 *
 * @return array<string, array<string, string>>
 */
function ultra_fast_get_compatible_seo_plugins() {
	return array(
		'wordpress-seo'       => array(
			'name' => 'Yoast SEO',
			'slug' => 'wordpress-seo',
		),
		'seo-by-rank-math'    => array(
			'name' => 'Rank Math SEO',
			'slug' => 'seo-by-rank-math',
		),
		'all-in-one-seo-pack' => array(
			'name' => 'All in One SEO',
			'slug' => 'all-in-one-seo-pack',
		),
		'wp-seopress'         => array(
			'name' => 'SEOPress',
			'slug' => 'wp-seopress',
		),
		'autodescription'     => array(
			'name' => 'The SEO Framework',
			'slug' => 'autodescription',
		),
	);
}

/**
 * Detect whether Ultra Fast Companion or a major SEO plugin is installed or active.
 *
 * @return array<string, mixed>
 */
function ultra_fast_get_seo_companion_status() {
	$companion_file      = 'ultra-fast-companion/ultra-fast-companion.php';
	$companion_active    = defined( 'ULTRA_FAST_COMPANION_VERSION' );
	$companion_installed = file_exists( WP_PLUGIN_DIR . '/' . $companion_file );
	$seo_plugin_name     = '';

	if ( defined( 'WPSEO_VERSION' ) || class_exists( 'WPSEO_Frontend', false ) ) {
		$seo_plugin_name = 'Yoast SEO';
	} elseif ( defined( 'RANK_MATH_VERSION' ) || class_exists( 'RankMath', false ) ) {
		$seo_plugin_name = 'Rank Math SEO';
	} elseif ( defined( 'AIOSEO_VERSION' ) || function_exists( 'aioseo' ) ) {
		$seo_plugin_name = 'All in One SEO';
	} elseif ( defined( 'SEOPRESS_VERSION' ) || function_exists( 'seopress_init' ) ) {
		$seo_plugin_name = 'SEOPress';
	} elseif ( defined( 'THE_SEO_FRAMEWORK_VERSION' ) || function_exists( 'the_seo_framework' ) ) {
		$seo_plugin_name = 'The SEO Framework';
	}

	return array(
		'companion_active'    => $companion_active,
		'companion_installed' => $companion_installed,
		'companion_file'      => $companion_file,
		'seo_plugin_name'     => $seo_plugin_name,
	);
}

/**
 * Handle nonce-protected permanent dismissal of the onboarding notice.
 */
function ultra_fast_handle_dismiss_notice() {
	if ( empty( $_GET['ultra_fast_dismiss_onboarding'] ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	$nonce = isset( $_GET['_ultra_fast_nonce'] ) ? sanitize_text_field( wp_unslash( $_GET['_ultra_fast_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'ultra_fast_dismiss_onboarding' ) ) {
		return;
	}

	update_user_meta( get_current_user_id(), '_ultra_fast_onboarding_dismissed', '1' );
	wp_safe_redirect( remove_query_arg( array( 'ultra_fast_dismiss_onboarding', '_ultra_fast_nonce' ) ) );
	exit;
}
add_action( 'admin_init', 'ultra_fast_handle_dismiss_notice' );

/**
 * Reset onboarding dismissal state cleanly when the user switches to Ultra Fast.
 */
function ultra_fast_reset_onboarding_notice() {
	delete_user_meta( get_current_user_id(), '_ultra_fast_onboarding_dismissed' );
}
add_action( 'after_switch_theme', 'ultra_fast_reset_onboarding_notice' );

/**
 * Render a single dismissible onboarding banner on relevant admin screens.
 */
function ultra_fast_render_onboarding_notice() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen ) {
		return;
	}

	$allowed_screens = array( 'dashboard', 'themes', 'plugins', 'appearance_page_ultra-fast-settings' );
	if ( ! in_array( $screen->id, $allowed_screens, true ) ) {
		return;
	}

	if ( '1' === get_user_meta( get_current_user_id(), '_ultra_fast_onboarding_dismissed', true ) ) {
		return;
	}

	$status = ultra_fast_get_seo_companion_status();
	if ( ! empty( $status['companion_active'] ) || ! empty( $status['seo_plugin_name'] ) ) {
		return;
	}

	$settings_url = admin_url( 'themes.php?page=ultra-fast-settings' );
	$search_url   = admin_url( 'plugin-install.php?s=seo&tab=search&type=term' );
	$dismiss_url  = add_query_arg(
		array(
			'ultra_fast_dismiss_onboarding' => '1',
			'_ultra_fast_nonce'             => wp_create_nonce( 'ultra_fast_dismiss_onboarding' ),
		)
	);
	?>
	<div class="notice notice-info uf-onboarding-notice">
		<p>
			<strong><?php esc_html_e( 'Welcome to Ultra Fast.', 'ultra-fast' ); ?></strong>
			<?php esc_html_e( 'Customize presets, glass surfaces, and sidebar layout in Appearance -> Ultra Fast Settings. Because Ultra Fast stays strictly presentational, pair it with your preferred WordPress.org SEO plugin whenever you need structured metadata.', 'ultra-fast' ); ?>
		</p>
		<p>
			<a class="button button-primary" href="<?php echo esc_url( $settings_url ); ?>"><?php esc_html_e( 'Open Ultra Fast Settings', 'ultra-fast' ); ?></a>
			<?php if ( ! empty( $status['companion_installed'] ) && current_user_can( 'activate_plugins' ) ) : ?>
				<?php
				$ultra_fast_activate_url = wp_nonce_url(
					admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( $status['companion_file'] ) ),
					'activate-plugin_' . $status['companion_file']
				);
				?>
				<a class="button" href="<?php echo esc_url( $ultra_fast_activate_url ); ?>"><?php esc_html_e( 'Activate Ultra Fast Companion', 'ultra-fast' ); ?></a>
			<?php else : ?>
				<a class="button" href="<?php echo esc_url( $search_url ); ?>"><?php esc_html_e( 'Browse SEO Plugins', 'ultra-fast' ); ?></a>
			<?php endif; ?>
			<a class="button-link" style="margin-left: 10px;" href="<?php echo esc_url( $dismiss_url ); ?>"><?php esc_html_e( 'Dismiss', 'ultra-fast' ); ?></a>
		</p>
	</div>
	<?php
}
add_action( 'admin_notices', 'ultra_fast_render_onboarding_notice' );
