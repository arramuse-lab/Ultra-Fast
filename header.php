<?php
/**
 * Theme header template.
 *
 * @package Ultra Fast
 */

defined( 'ABSPATH' ) || exit;

$ultra_fast_opts       = ultra_fast_get_options();
$ultra_fast_svg        = ultra_fast_allowed_svg_tags();
$ultra_fast_is_home_h1 = ( is_front_page() && is_home() && ! is_paged() );
$ultra_fast_desc       = get_bloginfo( 'description', 'display' );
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

<a class="uf-skip-link screen-reader-text" href="#uf-main"><?php esc_html_e( 'Skip to content', 'ultra-fast' ); ?></a>

<?php if ( ! empty( $ultra_fast_opts['ambient_glow'] ) ) : ?>
	<div class="uf-ambient-layer" aria-hidden="true"></div>
<?php endif; ?>

<header class="uf-header" role="banner">
	<div class="uf-container uf-header-inner">
		<div class="uf-brand">
			<?php if ( has_custom_logo() ) : ?>
				<div class="uf-logo-wrap"><?php the_custom_logo(); ?></div>
			<?php else : ?>
				<a class="uf-logo-wrap uf-default-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" tabindex="-1" aria-hidden="true">
					<img
						src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/flash-news-logo.svg' ); ?>"
						alt=""
						width="38"
						height="38"
						decoding="async"
					/>
				</a>
			<?php endif; ?>

			<div class="uf-brand-text">
				<?php if ( $ultra_fast_is_home_h1 ) : ?>
					<h1 class="uf-site-title">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
					</h1>
				<?php else : ?>
					<p class="uf-site-title">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
					</p>
				<?php endif; ?>

				<?php if ( $ultra_fast_desc || is_customize_preview() ) : ?>
					<p class="uf-site-tagline"><?php echo esc_html( $ultra_fast_desc ); ?></p>
				<?php endif; ?>
			</div>
		</div>

		<nav id="uf-primary-nav" class="uf-primary-nav" aria-label="<?php esc_attr_e( 'Primary Navigation', 'ultra-fast' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_class'     => 'uf-nav-list',
					'container'      => false,
					'depth'          => 3,
					'fallback_cb'    => 'ultra_fast_fallback_nav',
				)
			);
			?>
		</nav>

		<div class="uf-header-actions">
			<?php if ( ! empty( $ultra_fast_opts['cta_label'] ) && ! empty( $ultra_fast_opts['cta_url'] ) ) : ?>
				<a class="uf-btn uf-btn-primary uf-header-cta" href="<?php echo esc_url( $ultra_fast_opts['cta_url'] ); ?>">
					<?php echo esc_html( $ultra_fast_opts['cta_label'] ); ?>
				</a>
			<?php endif; ?>

			<button
				type="button"
				id="uf-search-toggle"
				class="uf-icon-btn"
				aria-label="<?php esc_attr_e( 'Toggle search', 'ultra-fast' ); ?>"
				aria-expanded="false"
				aria-controls="uf-search-popover"
			>
				<?php echo wp_kses( ultra_fast_icon_svg( 'search' ), $ultra_fast_svg ); ?>
			</button>

			<button
				type="button"
				id="uf-menu-toggle"
				class="uf-icon-btn uf-menu-toggle"
				aria-label="<?php esc_attr_e( 'Toggle navigation menu', 'ultra-fast' ); ?>"
				aria-expanded="false"
				aria-controls="uf-primary-nav"
			>
				<?php echo wp_kses( ultra_fast_icon_svg( 'menu' ), $ultra_fast_svg ); ?>
			</button>
		</div>
	</div>

	<div id="uf-search-popover" class="uf-search-popover" hidden>
		<div class="uf-container uf-search-popover-inner">
			<?php get_search_form(); ?>
		</div>
	</div>
</header>

<?php if ( has_header_image() ) : ?>
	<div class="uf-custom-header-banner">
		<div class="uf-container">
			<div class="uf-header-image-frame">
				<?php the_header_image_tag(); ?>
			</div>
		</div>
	</div>
<?php endif; ?>

<div class="uf-site-shell">
