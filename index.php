<?php
/**
 * Fallback template (blog posts index / generic loop).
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
			<?php if ( is_home() && ! is_front_page() ) : ?>
				<header class="archive-header">
					<h1><?php esc_html_e( 'المدونة', 'jabbar-theme' ); ?></h1>
				</header>
			<?php endif; ?>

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
