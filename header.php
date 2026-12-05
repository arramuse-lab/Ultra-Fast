<?php
/**
 * Theme header template.
 *
 * @package xBack
 */

defined( 'ABSPATH' ) || exit;

$xback_opts       = xback_get_options();
$xback_svg        = xback_allowed_svg_tags();
$xback_is_home_h1 = ( is_front_page() && is_home() && ! is_paged() );
$xback_desc       = get_bloginfo( 'description', 'display' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="xb-skip-link screen-reader-text" href="#xb-main"><?php esc_html_e( 'Skip to content', 'xback' ); ?></a>

<?php if ( ! empty( $xback_opts['ambient_glow'] ) ) : ?>
	<div class="xb-ambient-layer" aria-hidden="true"></div>
<?php endif; ?>

<header class="xb-header" role="banner">
	<div class="xb-container xb-header-inner">
		<div class="xb-brand">
			<?php if ( has_custom_logo() ) : ?>
				<div class="xb-logo-wrap"><?php the_custom_logo(); ?></div>
			<?php endif; ?>

			<div class="xb-brand-text">
				<?php if ( $xback_is_home_h1 ) : ?>
					<h1 class="xb-site-title">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
					</h1>
				<?php else : ?>
					<p class="xb-site-title">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
					</p>
				<?php endif; ?>

				<?php if ( $xback_desc || is_customize_preview() ) : ?>
					<p class="xb-site-tagline"><?php echo esc_html( $xback_desc ); ?></p>
				<?php endif; ?>
			</div>
		</div>

		<nav id="xb-primary-nav" class="xb-primary-nav" aria-label="<?php esc_attr_e( 'Primary Navigation', 'xback' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_class'     => 'xb-nav-list',
					'container'      => false,
					'depth'          => 3,
					'fallback_cb'    => 'xback_fallback_nav',
				)
			);
			?>
		</nav>

		<div class="xb-header-actions">
			<?php if ( ! empty( $xback_opts['cta_label'] ) && ! empty( $xback_opts['cta_url'] ) ) : ?>
				<a class="xb-btn xb-btn-primary xb-header-cta" href="<?php echo esc_url( $xback_opts['cta_url'] ); ?>">
					<?php echo esc_html( $xback_opts['cta_label'] ); ?>
				</a>
			<?php endif; ?>

			<button
				type="button"
				id="xb-search-toggle"
				class="xb-icon-btn"
				aria-label="<?php esc_attr_e( 'Toggle search', 'xback' ); ?>"
				aria-expanded="false"
				aria-controls="xb-search-popover"
			>
				<?php echo wp_kses( xback_icon_svg( 'search' ), $xback_svg ); ?>
			</button>

			<button
				type="button"
				id="xb-menu-toggle"
				class="xb-icon-btn xb-menu-toggle"
				aria-label="<?php esc_attr_e( 'Toggle navigation menu', 'xback' ); ?>"
				aria-expanded="false"
				aria-controls="xb-primary-nav"
			>
				<?php echo wp_kses( xback_icon_svg( 'menu' ), $xback_svg ); ?>
			</button>
		</div>
	</div>

	<div id="xb-search-popover" class="xb-search-popover" hidden>
		<div class="xb-container xb-search-popover-inner">
			<?php get_search_form(); ?>
		</div>
	</div>
</header>

<?php if ( has_header_image() ) : ?>
	<div class="xb-custom-header-banner">
		<div class="xb-container">
			<div class="xb-header-image-frame">
				<?php the_header_image_tag(); ?>
			</div>
		</div>
	</div>
<?php endif; ?>

<div class="xb-site-shell">
