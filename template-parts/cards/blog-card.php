<?php
/**
 * Blog post card used in archive/blog loops.
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article <?php post_class( 'blog-card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a href="<?php the_permalink(); ?>" class="blog-card__thumb">
			<?php the_post_thumbnail( 'jabbar-card', array( 'loading' => 'lazy', 'alt' => get_the_title() ) ); ?>
		</a>
	<?php endif; ?>
	<div class="blog-card__body">
		<p class="blog-card__meta">
			<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
		</p>
		<h2 class="blog-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<p class="blog-card__excerpt"><?php echo esc_html( jabbar_excerpt( get_the_excerpt(), 20 ) ); ?></p>
		<a href="<?php the_permalink(); ?>" class="blog-card__link"><?php esc_html_e( 'اقرأ المزيد', 'jabbar-theme' ); ?> &laquo;</a>
	</div>
</article>
