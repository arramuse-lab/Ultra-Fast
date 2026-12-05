<?php
/**
 * Theme footer template with Contact column and Social Media Icons.
 *
 * @package Ultra_Fast
 */

defined( 'ABSPATH' ) || exit;

$ultra_fast_opts        = ultra_fast_get_options();
$ultra_fast_tagline     = ! empty( $ultra_fast_opts['footer_tagline'] ) ? $ultra_fast_opts['footer_tagline'] : get_bloginfo( 'description' );
$ultra_fast_has_contact = ultra_fast_has_contact_info();
$ultra_fast_socials     = ultra_fast_get_social_links();
?>
</div><!-- .uf-site-shell -->

<footer id="uf-footer" class="uf-footer" role="contentinfo">
	<div class="uf-container uf-footer-inner">
		<div class="uf-footer-top<?php echo $ultra_fast_has_contact ? ' uf-footer-has-contact' : ''; ?>">
			<div class="uf-footer-brand">
				<div class="uf-footer-brand-row">
					<?php if ( has_custom_logo() ) : ?>
						<div class="uf-footer-logo"><?php the_custom_logo(); ?></div>
					<?php else : ?>
						<a class="uf-footer-logo uf-default-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" tabindex="-1" aria-hidden="true">
							<img
								src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/flash-news-logo.svg' ); ?>"
								alt=""
								width="32"
								height="32"
								loading="lazy"
								decoding="async"
							/>
						</a>
					<?php endif; ?>
					<p class="uf-footer-title">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
					</p>
				</div>
				<?php if ( $ultra_fast_tagline ) : ?>
					<p class="uf-footer-tagline"><?php echo esc_html( $ultra_fast_tagline ); ?></p>
				<?php endif; ?>
			</div>

			<?php if ( $ultra_fast_has_contact ) : ?>
				<div id="contact" class="uf-footer-contact">
					<h2 class="uf-footer-heading"><?php esc_html_e( 'Contact', 'ultra-fast' ); ?></h2>
					<?php ultra_fast_render_contact_details( true ); ?>
				</div>
			<?php endif; ?>

			<div class="uf-footer-menus">
				<?php if ( ! empty( $ultra_fast_socials ) ) : ?>
					<h2 class="uf-footer-heading"><?php esc_html_e( 'Follow Us', 'ultra-fast' ); ?></h2>
					<?php ultra_fast_render_social_menu(); ?>
				<?php endif; ?>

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
