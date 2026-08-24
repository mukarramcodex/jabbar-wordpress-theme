<?php
/**
 * Search results template.
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div class="container page-wrap">
	<header class="archive-header">
		<h1>
			<?php
			printf(
				/* translators: %s: search query */
				esc_html__( 'نتائج البحث عن: %s', 'jabbar-theme' ),
				'<span>' . esc_html( get_search_query() ) . '</span>'
			);
			?>
		</h1>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="post-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				if ( 'service' === get_post_type() ) {
					get_template_part( 'template-parts/cards/service-card' );
				} else {
					get_template_part( 'template-parts/cards/blog-card' );
				}
			endwhile;
			?>
		</div>
		<?php get_template_part( 'template-parts/components/pagination' ); ?>
	<?php else : ?>
		<?php get_template_part( 'template-parts/components/no-results' ); ?>
	<?php endif; ?>
</div>
<?php
get_footer();
