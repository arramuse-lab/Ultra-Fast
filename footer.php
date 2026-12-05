<?php
/**
 * Theme footer template.
 *
 * @package xBack
 */

defined( 'ABSPATH' ) || exit;

$xback_opts    = xback_get_options();
$xback_tagline = ! empty( $xback_opts['footer_tagline'] ) ? $xback_opts['footer_tagline'] : get_bloginfo( 'description' );
?>
</div><!-- .xb-site-shell -->

<footer class="xb-footer" role="contentinfo">
	<div class="xb-container xb-footer-inner">
		<div class="xb-footer-top">
			<div class="xb-footer-brand">
				<p class="xb-footer-title">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
				</p>
				<?php if ( $xback_tagline ) : ?>
					<p class="xb-footer-tagline"><?php echo esc_html( $xback_tagline ); ?></p>
				<?php endif; ?>
			</div>

			<div class="xb-footer-menus">
				<?php xback_render_social_menu( 'orb' ); ?>

				<?php if ( has_nav_menu( 'footer' ) ) : ?>
					<nav class="xb-footer-nav" aria-label="<?php esc_attr_e( 'Footer Navigation', 'xback' ); ?>">
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'footer',
								'menu_class'     => 'xb-footer-nav-list',
								'container'      => false,
								'depth'          => 1,
							)
						);
						?>
					</nav>
				<?php endif; ?>
			</div>
		</div>

		<div class="xb-footer-bottom">
			<p class="xb-copyright">
				<?php
				printf(
					/* translators: 1: current year, 2: site name */
					esc_html__( '&copy; %1$s %2$s.', 'xback' ),
					esc_html( wp_date( 'Y' ) ),
					esc_html( get_bloginfo( 'name' ) )
				);
				?>
			</p>
			<p class="xb-credit">
				<?php
				printf(
					/* translators: %s: theme link */
					esc_html__( 'Powered by %s.', 'xback' ),
					'<a href="' . esc_url( 'https://github.com/arramuse-lab/xBack' ) . '">xBack</a>'
				);
				?>
			</p>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
