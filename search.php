<?php
/**
 * Search results template.
 *
 * @package Jabbar_Electrician
 */

get_header();
?>

<section class="generic-page" style="padding-block: 64px;">
	<div class="container">
		<header class="section-head center reveal">
			<h1>
				<?php
				printf(
					/* translators: %s: search query */
					esc_html__( 'نتائج البحث عن: %s', 'jabbar-electrician' ),
					'<span>' . esc_html( get_search_query() ) . '</span>'
				);
				?>
			</h1>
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
			<p><?php esc_html_e( 'لم يتم العثور على نتائج مطابقة لبحثك.', 'jabbar-electrician' ); ?></p>
			<?php get_search_form(); ?>
		<?php endif; ?>
	</div>
</section>

<?php get_footer(); ?>
