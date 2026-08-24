<?php
/**
 * Archive of all services, grouped visually by category filter pills.
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$categories = get_terms( array( 'taxonomy' => 'service_category', 'hide_empty' => true ) );
?>
<div class="container page-wrap">
	<?php get_template_part( 'template-parts/components/breadcrumbs' ); ?>

	<header class="archive-header">
		<h1><?php esc_html_e( 'خدماتنا', 'jabbar-theme' ); ?></h1>
		<p><?php esc_html_e( 'خدمات كهرباء وسباكة شاملة للمنازل والفلل والمحلات والمنشآت.', 'jabbar-theme' ); ?></p>
	</header>

	<?php if ( ! is_wp_error( $categories ) && ! empty( $categories ) ) : ?>
		<div class="category-filter-pills">
			<?php foreach ( $categories as $term ) : ?>
				<a href="<?php echo esc_url( get_term_link( $term ) ); ?>" class="category-filter-pill"><?php echo esc_html( $term->name ); ?></a>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<?php if ( have_posts() ) : ?>
		<div class="service-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/cards/service-card' );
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
