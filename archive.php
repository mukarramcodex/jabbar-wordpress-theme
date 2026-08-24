<?php
/**
 * Archive template — category, tag, date, and author archives.
 *
 * @package Jabbar_Electrician
 */

get_header();
?>

<section class="generic-page" style="padding-block: 64px;">
	<div class="container">
		<header class="section-head center reveal">
			<h1><?php the_archive_title(); ?></h1>
			<?php the_archive_description( '<div class="text-lg">', '</div>' ); ?>
		</header>

		<?php if ( have_posts() ) : ?>
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article <?php post_class( 'post-card reveal' ); ?> id="post-<?php the_ID(); ?>">
					<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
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
