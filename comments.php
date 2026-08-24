<?php
/**
 * Comments template.
 *
 * @package Jabber_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( post_password_required() ) {
	return;
}
?>
<div class="comments-area" style="margin-top:48px;max-width:780px;">
	<?php if ( have_comments() ) : ?>
		<h2>
			<?php
			printf(
				/* translators: %s: number of comments */
				esc_html( _n( 'تعليق واحد', '%s تعليقات', get_comments_number(), 'jabber-theme' ) ),
				esc_html( number_format_i18n( get_comments_number() ) )
			);
			?>
		</h2>
		<ol class="comment-list" style="display:flex;flex-direction:column;gap:24px;margin-top:20px;">
			<?php wp_list_comments( array( 'style' => 'ol' ) ); ?>
		</ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>
	<?php
	comment_form(
		array(
			'title_reply'   => __( 'أضف تعليقاً', 'jabber-theme' ),
			'label_submit'  => __( 'إرسال', 'jabber-theme' ),
			'class_submit'  => 'btn btn-primary',
		)
	);
	?>
</div>
