<?php
/**
 * Comments template.
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( post_password_required() ) {
	return;
}
?>
<div class="comments-area">
	<?php if ( have_comments() ) : ?>
		<h2 class="comments-title">
			<?php
			printf(
				/* translators: %s: number of comments */
				esc_html( _n( 'تعليق واحد', '%s تعليقات', get_comments_number(), 'jabbar-theme' ) ),
				esc_html( number_format_i18n( get_comments_number() ) )
			);
			?>
		</h2>
		<ol class="comment-list">
			<?php
			wp_list_comments(
				array(
					'style'      => 'ol',
					'short_ping' => true,
				)
			);
			?>
		</ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
		<p class="no-comments"><?php esc_html_e( 'التعليقات مغلقة.', 'jabbar-theme' ); ?></p>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'title_reply'        => __( 'أضف تعليقاً', 'jabbar-theme' ),
			'label_submit'       => __( 'إرسال', 'jabbar-theme' ),
			'comment_field'      => '<p class="comment-form-comment"><label for="comment">' . esc_html__( 'تعليقك', 'jabbar-theme' ) . '</label><textarea id="comment" name="comment" rows="6" required></textarea></p>',
		)
	);
	?>
</div>
