<?php
/**
 * Threaded comments template.
 *
 * @package Ultra Fast
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}

$ultra_fast_comment_count = get_comments_number();
?>
<section id="comments" class="uf-comments uf-surface" aria-labelledby="uf-comments-heading">
	<?php if ( have_comments() ) : ?>
		<h2 id="uf-comments-heading" class="uf-comments-title">
			<?php
			printf(
				/* translators: 1: comment count number, 2: post title */
				esc_html( _n( '%1$s Comment on &ldquo;%2$s&rdquo;', '%1$s Comments on &ldquo;%2$s&rdquo;', $ultra_fast_comment_count, 'ultra-fast' ) ),
				esc_html( number_format_i18n( $ultra_fast_comment_count ) ),
				esc_html( ultra_fast_get_post_title() )
			);
			?>
		</h2>

		<ol class="uf-comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 44,
				)
			);
			?>
		</ol>

		<?php
		the_comments_pagination(
			array(
				'prev_text' => esc_html__( 'Older comments', 'ultra-fast' ),
				'next_text' => esc_html__( 'Newer comments', 'ultra-fast' ),
			)
		);
		?>

		<?php if ( ! comments_open() ) : ?>
			<p class="uf-no-comments"><?php esc_html_e( 'Comments are closed.', 'ultra-fast' ); ?></p>
		<?php endif; ?>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'class_submit'       => 'uf-btn uf-btn-primary',
			'title_reply_before' => '<h3 id="reply-title" class="comment-reply-title">',
			'title_reply_after'  => '</h3>',
		)
	);
	?>
</section>
