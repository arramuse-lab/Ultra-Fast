<?php
/**
 * Single post template.
 *
 * @package Ultra Fast
 */

defined( 'ABSPATH' ) || exit;

get_header();

$ultra_fast_opts = ultra_fast_get_options();
?>
<div class="uf-container uf-layout">
	<main id="uf-main" class="uf-main" role="main" tabindex="-1">
		<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

		<?php
		while ( have_posts() ) :
			the_post();
			$ultra_fast_cats      = get_the_category();
			$ultra_fast_author_id = (int) get_the_author_meta( 'ID' );
			$ultra_fast_bio       = get_the_author_meta( 'description', $ultra_fast_author_id );
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( array( 'uf-single-article', 'uf-surface' ) ); ?>>
				<header class="uf-entry-header">
					<?php if ( ! empty( $ultra_fast_cats ) && ! is_wp_error( $ultra_fast_cats ) ) : ?>
						<div class="uf-entry-cats">
							<?php foreach ( $ultra_fast_cats as $ultra_fast_cat ) : ?>
								<a class="uf-cat-link" href="<?php echo esc_url( get_category_link( $ultra_fast_cat->term_id ) ); ?>">
									<?php echo esc_html( $ultra_fast_cat->name ); ?>
								</a>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<h1 class="uf-entry-title"><?php echo esc_html( ultra_fast_get_post_title() ); ?></h1>

					<div class="uf-entry-meta">
						<span class="uf-meta-author">
							<?php
							printf(
								/* translators: %s: post author link */
								esc_html__( 'By %s', 'ultra-fast' ),
								'<a href="' . esc_url( get_author_posts_url( $ultra_fast_author_id ) ) . '">' . esc_html( get_the_author() ) . '</a>'
							);
							?>
						</span>
						<span class="uf-meta-dot" aria-hidden="true">&middot;</span>
						<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
							<?php echo esc_html( get_the_date( '' ) ); ?>
						</time>
						<span class="uf-meta-dot" aria-hidden="true">&middot;</span>
						<span><?php echo esc_html( ultra_fast_estimate_reading_time() ); ?></span>
					</div>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="uf-entry-hero">
						<?php
						the_post_thumbnail(
							'ultra-fast-hero',
							array(
								'loading'       => 'eager',
								'decoding'      => 'sync',
								'fetchpriority' => 'high',
								'class'         => 'uf-hero-img',
							)
						);
						$ultra_fast_caption = get_the_post_thumbnail_caption();
						if ( $ultra_fast_caption ) :
							?>
							<figcaption class="uf-hero-caption"><?php echo esc_html( $ultra_fast_caption ); ?></figcaption>
						<?php endif; ?>
					</figure>
				<?php endif; ?>

				<div class="entry-content uf-entry-content">
					<?php
					the_content();

					wp_link_pages(
						array(
							'before'      => '<nav class="uf-page-links" aria-label="' . esc_attr__( 'Post pages', 'ultra-fast' ) . '"><span class="uf-page-links-label">' . esc_html__( 'Pages:', 'ultra-fast' ) . '</span>',
							'after'       => '</nav>',
							'link_before' => '<span class="uf-page-link-num">',
							'link_after'  => '</span>',
						)
					);
					?>
				</div>

				<?php
				$ultra_fast_tags = get_the_tags();
				if ( ! empty( $ultra_fast_tags ) && ! is_wp_error( $ultra_fast_tags ) ) :
					?>
					<footer class="uf-entry-footer">
						<span class="uf-tags-label"><?php esc_html_e( 'Tagged:', 'ultra-fast' ); ?></span>
						<ul class="uf-tag-list">
							<?php foreach ( $ultra_fast_tags as $ultra_fast_tag ) : ?>
								<li>
									<a class="uf-tag-chip" href="<?php echo esc_url( get_tag_link( $ultra_fast_tag->term_id ) ); ?>">
										<?php echo esc_html( $ultra_fast_tag->name ); ?>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					</footer>
				<?php endif; ?>
			</article>

			<?php if ( ! empty( $ultra_fast_opts['show_author_box'] ) ) : ?>
				<section class="uf-author-box uf-surface" aria-label="<?php esc_attr_e( 'About the Author', 'ultra-fast' ); ?>">
					<div class="uf-author-avatar-wrap">
						<?php echo wp_kses_post( ultra_fast_get_author_avatar_html( $ultra_fast_author_id, 64 ) ); ?>
					</div>
					<div class="uf-author-info">
						<h2 class="uf-author-name">
							<a href="<?php echo esc_url( get_author_posts_url( $ultra_fast_author_id ) ); ?>">
								<?php echo esc_html( get_the_author() ); ?>
							</a>
						</h2>
						<p class="uf-author-bio">
							<?php
							if ( $ultra_fast_bio ) {
								echo esc_html( $ultra_fast_bio );
							} else {
								printf(
									/* translators: %s: author display name */
									esc_html__( 'Read more published articles by %s.', 'ultra-fast' ),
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
					'prev_text' => '<span class="uf-post-nav-label">' . esc_html__( 'Previous Article', 'ultra-fast' ) . '</span><span class="uf-post-nav-title">%title</span>',
					'next_text' => '<span class="uf-post-nav-label">' . esc_html__( 'Next Article', 'ultra-fast' ) . '</span><span class="uf-post-nav-title">%title</span>',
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
