<?php
/**
 * The main fallback template. Used whenever a more specific template
 * (front-page.php, page.php, single.php, archive.php...) doesn't match.
 *
 * @package Jabbar_Electrician
 */

get_header();
?>

<section class="generic-page" style="padding-block: 64px;">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article <?php post_class( 'post-card reveal' ); ?> id="post-<?php the_ID(); ?>">
					<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<?php if ( has_post_thumbnail() ) : ?>
						<div class="post-thumb"><?php the_post_thumbnail( 'large' ); ?></div>
					<?php endif; ?>
					<div class="post-excerpt"><?php the_excerpt(); ?></div>
				</article>
			<?php endwhile; ?>

			<div class="pagination">
				<?php the_posts_pagination(); ?>
			</div>
		<?php else : ?>
			<p><?php esc_html_e( 'لا يوجد محتوى لعرضه.', 'jabbar-electrician' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php get_footer(); ?>
