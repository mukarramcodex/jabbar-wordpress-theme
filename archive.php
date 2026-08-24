<?php
/**
 * Generic archive template for blog categories/tags/date archives.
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
			<header class="archive-header">
				<h1><?php the_archive_title(); ?></h1>
				<?php the_archive_description( '<div class="archive-header__desc">', '</div>' ); ?>
			</header>

			<?php if ( have_posts() ) : ?>
				<div class="post-grid">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/cards/blog-card' );
					endwhile;
					?>
				</div>
				<?php get_template_part( 'template-parts/components/pagination' ); ?>
			<?php else : ?>
				<?php get_template_part( 'template-parts/components/no-results' ); ?>
			<?php endif; ?>
		</div>
		<?php get_sidebar(); ?>
	</div>
</div>
<?php
get_footer();
