<?php
/**
 * Single post template.
 *
 * @package Jabbar_Electrician
 */

get_header();
?>

<section class="generic-page" style="padding-block: 64px;">
	<div class="container">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class(); ?> id="post-<?php the_ID(); ?>">
				<header class="section-head reveal">
					<h1><?php the_title(); ?></h1>
					<p class="text-lg">
						<?php echo esc_html( get_the_date() ); ?>
						<?php if ( get_the_author() ) : ?>
							&middot; <?php the_author(); ?>
						<?php endif; ?>
					</p>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<div class="post-thumb"><?php the_post_thumbnail( 'large' ); ?></div>
				<?php endif; ?>

				<div class="page-content">
					<?php the_content(); ?>
				</div>
			</article>

			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
		endwhile;
		?>
	</div>
</section>

<?php get_footer(); ?>
