<?php
/**
 * Generic page template — used for any WordPress Page other than the
 * homepage (e.g. Privacy Policy). Keeps the same header/footer/branding.
 *
 * @package Jabber_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div class="container simple-page">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class(); ?>>
			<header class="section-head">
				<h1><?php the_title(); ?></h1>
			</header>
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="simple-page__image"><?php the_post_thumbnail( 'jabber-hero', array( 'alt' => get_the_title(), 'loading' => 'lazy' ) ); ?></div>
			<?php endif; ?>
			<div class="simple-page__content">
				<?php the_content(); ?>
			</div>
			<?php if ( comments_open() || get_comments_number() ) : comments_template(); endif; ?>
		</article>
	<?php endwhile; ?>
</div>
<?php
get_footer();
