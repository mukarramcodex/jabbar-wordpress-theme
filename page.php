<?php
/**
 * Generic page template.
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div class="container page-wrap">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class( 'page-content' ); ?>>
			<header class="page-header">
				<h1><?php the_title(); ?></h1>
			</header>
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="page-header__image">
					<?php the_post_thumbnail( 'jabbar-hero', array( 'loading' => 'lazy', 'alt' => get_the_title() ) ); ?>
				</div>
			<?php endif; ?>
			<div class="entry-content">
				<?php the_content(); ?>
			</div>
			<?php if ( comments_open() || get_comments_number() ) : comments_template(); endif; ?>
		</article>
	<?php endwhile; ?>
</div>
<?php
get_footer();
