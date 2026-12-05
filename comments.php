<?php
/**
 * Threaded comments template.
 *
 * @package xBack
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}

$xback_comment_count = get_comments_number();
?>
<section id="comments" class="xb-comments xb-surface" aria-labelledby="xb-comments-heading">
	<?php if ( have_comments() ) : ?>
		<h2 id="xb-comments-heading" class="xb-comments-title">
			<?php
			printf(
				/* translators: 1: comment count number, 2: post title */
				esc_html( _n( '%1$s Comment on &ldquo;%2$s&rdquo;', '%1$s Comments on &ldquo;%2$s&rdquo;', $xback_comment_count, 'xback' ) ),
				esc_html( number_format_i18n( $xback_comment_count ) ),
				esc_html( xback_get_post_title() )
			);
			?>
		</h2>

		<ol class="xb-comment-list">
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
				'prev_text' => esc_html__( 'Older comments', 'xback' ),
				'next_text' => esc_html__( 'Newer comments', 'xback' ),
			)
		);
		?>

		<?php if ( ! comments_open() ) : ?>
			<p class="xb-no-comments"><?php esc_html_e( 'Comments are closed.', 'xback' ); ?></p>
		<?php endif; ?>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'class_submit'       => 'xb-btn xb-btn-primary',
			'title_reply_before' => '<h3 id="reply-title" class="comment-reply-title">',
			'title_reply_after'  => '</h3>',
		)
	);
	?>
</section>
