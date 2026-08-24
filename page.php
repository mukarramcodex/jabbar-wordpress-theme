<?php
/**
 * Default template for any WordPress Page that isn't the front page and
 * doesn't have a dedicated custom template. Content is pulled from the
 * block/classic editor via the_content(), styled to match the rest of
 * the site (container width, heading styles, buttons, etc.).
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
			<header class="section-head reveal">
				<h1><?php the_title(); ?></h1>
			</header>

			<div class="page-content">
				<?php the_content(); ?>
			</div>

			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
		endwhile;
		?>
	</div>
</section>

<?php get_footer(); ?>
