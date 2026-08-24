<?php
/**
 * Single blog post template.
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div class="container page-wrap">
	<div class="content-with-sidebar">
		<div class="primary-content">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article <?php post_class( 'single-post' ); ?>>
					<?php get_template_part( 'template-parts/components/breadcrumbs' ); ?>
					<header class="single-post__header">
						<h1><?php the_title(); ?></h1>
						<p class="single-post__meta">
							<?php
							printf(
								/* translators: 1: author name, 2: publish date */
								esc_html__( 'بواسطة %1$s — %2$s', 'jabbar-theme' ),
								esc_html( get_the_author() ),
								esc_html( get_the_date() )
							);
							?>
						</p>
					</header>

					<?php if ( has_post_thumbnail() ) : ?>
						<div class="single-post__image">
							<?php the_post_thumbnail( 'jabbar-hero', array( 'loading' => 'eager', 'alt' => get_the_title() ) ); ?>
						</div>
					<?php endif; ?>

					<div class="entry-content">
						<?php the_content(); ?>
					</div>

					<footer class="single-post__footer">
						<?php
						$categories = get_the_category_list( ', ' );
						if ( $categories ) {
							echo '<p class="single-post__categories">' . esc_html__( 'التصنيف:', 'jabbar-theme' ) . ' ' . wp_kses_post( $categories ) . '</p>';
						}
						?>
					</footer>
				</article>

				<?php get_template_part( 'template-parts/sections/final-cta' ); ?>

				<?php if ( comments_open() || get_comments_number() ) : comments_template(); endif; ?>
			<?php endwhile; ?>
		</div>
		<?php get_sidebar(); ?>
	</div>
</div>
<?php
get_footer();
