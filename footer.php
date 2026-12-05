<?php
/**
 * Theme footer template.
 *
 * @package Ultra Fast
 */

defined( 'ABSPATH' ) || exit;

$ultra_fast_opts    = ultra_fast_get_options();
$ultra_fast_tagline = ! empty( $ultra_fast_opts['footer_tagline'] ) ? $ultra_fast_opts['footer_tagline'] : get_bloginfo( 'description' );
?>
</div><!-- .uf-site-shell -->

<footer class="uf-footer" role="contentinfo">
	<div class="uf-container uf-footer-inner">
		<div class="uf-footer-top">
			<div class="uf-footer-brand">
				<p class="uf-footer-title">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
				</p>
				<?php if ( $ultra_fast_tagline ) : ?>
					<p class="uf-footer-tagline"><?php echo esc_html( $ultra_fast_tagline ); ?></p>
				<?php endif; ?>
			</div>

			<div class="uf-footer-menus">
				<?php ultra_fast_render_social_menu( 'orb' ); ?>

				<?php if ( has_nav_menu( 'footer' ) ) : ?>
					<nav class="uf-footer-nav" aria-label="<?php esc_attr_e( 'Footer Navigation', 'ultra-fast' ); ?>">
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'footer',
								'menu_class'     => 'uf-footer-nav-list',
								'container'      => false,
								'depth'          => 1,
							)
						);
						?>
					</nav>
				<?php endif; ?>
			</div>
		</div>

		<div class="uf-footer-bottom">
			<p class="uf-copyright">
				<?php
				printf(
					/* translators: 1: current year, 2: site name */
					esc_html__( '&copy; %1$s %2$s.', 'ultra-fast' ),
					esc_html( wp_date( 'Y' ) ),
					esc_html( get_bloginfo( 'name' ) )
				);
				?>
			</p>
			<p class="uf-credit">
				<?php
				printf(
					/* translators: %s: theme link */
					esc_html__( 'Powered by %s.', 'ultra-fast' ),
					'<a href="' . esc_url( 'https://github.com/arramuse-lab/Ultra-Fast' ) . '">Ultra Fast</a>'
				);
				?>
			</p>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
