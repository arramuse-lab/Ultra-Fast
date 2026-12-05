<?php
/**
 * Single post template.
 *
 * @package xBack
 */

defined( 'ABSPATH' ) || exit;

get_header();

$xback_opts = xback_get_options();
?>
<div class="xb-container xb-layout">
	<main id="xb-main" class="xb-main" role="main" tabindex="-1">
		<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

		<?php
		while ( have_posts() ) :
			the_post();
			$xback_cats      = get_the_category();
			$xback_author_id = (int) get_the_author_meta( 'ID' );
			$xback_bio       = get_the_author_meta( 'description', $xback_author_id );
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( array( 'xb-single-article', 'xb-surface' ) ); ?>>
				<header class="xb-entry-header">
					<?php if ( ! empty( $xback_cats ) && ! is_wp_error( $xback_cats ) ) : ?>
						<div class="xb-entry-cats">
							<?php foreach ( $xback_cats as $xback_cat ) : ?>
								<a class="xb-cat-link" href="<?php echo esc_url( get_category_link( $xback_cat->term_id ) ); ?>">
									<?php echo esc_html( $xback_cat->name ); ?>
								</a>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<h1 class="xb-entry-title"><?php echo esc_html( xback_get_post_title() ); ?></h1>

					<div class="xb-entry-meta">
						<span class="xb-meta-author">
							<?php
							printf(
								/* translators: %s: post author link */
								esc_html__( 'By %s', 'xback' ),
								'<a href="' . esc_url( get_author_posts_url( $xback_author_id ) ) . '">' . esc_html( get_the_author() ) . '</a>'
							);
							?>
						</span>
						<span class="xb-meta-dot" aria-hidden="true">&middot;</span>
						<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
							<?php echo esc_html( get_the_date( '' ) ); ?>
						</time>
						<span class="xb-meta-dot" aria-hidden="true">&middot;</span>
						<span><?php echo esc_html( xback_estimate_reading_time() ); ?></span>
					</div>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="xb-entry-hero">
						<?php
						the_post_thumbnail(
							'xback-hero',
							array(
								'loading'       => 'eager',
								'decoding'      => 'sync',
								'fetchpriority' => 'high',
								'class'         => 'xb-hero-img',
							)
						);
						$xback_caption = get_the_post_thumbnail_caption();
						if ( $xback_caption ) :
							?>
							<figcaption class="xb-hero-caption"><?php echo esc_html( $xback_caption ); ?></figcaption>
						<?php endif; ?>
					</figure>
				<?php endif; ?>

				<div class="entry-content xb-entry-content">
					<?php
					the_content();

					wp_link_pages(
						array(
							'before'      => '<nav class="xb-page-links" aria-label="' . esc_attr__( 'Post pages', 'xback' ) . '"><span class="xb-page-links-label">' . esc_html__( 'Pages:', 'xback' ) . '</span>',
							'after'       => '</nav>',
							'link_before' => '<span class="xb-page-link-num">',
							'link_after'  => '</span>',
						)
					);
					?>
				</div>

				<?php
				$xback_tags = get_the_tags();
				if ( ! empty( $xback_tags ) && ! is_wp_error( $xback_tags ) ) :
					?>
					<footer class="xb-entry-footer">
						<span class="xb-tags-label"><?php esc_html_e( 'Tagged:', 'xback' ); ?></span>
						<ul class="xb-tag-list">
							<?php foreach ( $xback_tags as $xback_tag ) : ?>
								<li>
									<a class="xb-tag-chip" href="<?php echo esc_url( get_tag_link( $xback_tag->term_id ) ); ?>">
										<?php echo esc_html( $xback_tag->name ); ?>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					</footer>
				<?php endif; ?>
			</article>

			<?php if ( ! empty( $xback_opts['show_author_box'] ) ) : ?>
				<section class="xb-author-box xb-surface" aria-label="<?php esc_attr_e( 'About the Author', 'xback' ); ?>">
					<div class="xb-author-avatar-wrap">
						<?php echo wp_kses_post( xback_get_author_avatar_html( $xback_author_id, 64 ) ); ?>
					</div>
					<div class="xb-author-info">
						<h2 class="xb-author-name">
							<a href="<?php echo esc_url( get_author_posts_url( $xback_author_id ) ); ?>">
								<?php echo esc_html( get_the_author() ); ?>
							</a>
						</h2>
						<p class="xb-author-bio">
							<?php
							if ( $xback_bio ) {
								echo esc_html( $xback_bio );
							} else {
								printf(
									/* translators: %s: author display name */
									esc_html__( 'Read more published articles by %s.', 'xback' ),
									esc_html( get_the_author() )
								);
							}
							?>
						</p>
					</div>
				</section>
			<?php endif; ?>

			<?php
			the_post_navigation(
				array(
					'prev_text' => '<span class="xb-post-nav-label">' . esc_html__( 'Previous Article', 'xback' ) . '</span><span class="xb-post-nav-title">%title</span>',
					'next_text' => '<span class="xb-post-nav-label">' . esc_html__( 'Next Article', 'xback' ) . '</span><span class="xb-post-nav-title">%title</span>',
				)
			);

			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
		endwhile;
		?>
	</main>

	<?php get_sidebar(); ?>
</div>

<?php
get_template_part( 'template-parts/more-stories' );
get_footer();
