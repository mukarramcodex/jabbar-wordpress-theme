<?php
/**
 * Archive fallback template.
 *
 * @package Jabber_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div class="container simple-page">
	<header class="section-head">
		<h1><?php the_archive_title(); ?></h1>
	</header>
	<?php if ( have_posts() ) : ?>
		<div class="simple-post-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article <?php post_class( 'simple-post-card' ); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'jabber-card', array( 'alt' => get_the_title(), 'loading' => 'lazy' ) ); ?></a>
					<?php endif; ?>
					<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<p><?php echo esc_html( jabber_excerpt( get_the_excerpt(), 20 ) ); ?></p>
				</article>
			<?php endwhile; ?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'لا يوجد محتوى.', 'jabber-theme' ); ?></p>
	<?php endif; ?>
</div>
<?php
get_footer();
