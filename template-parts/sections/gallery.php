<?php
/**
 * "Our Work" gallery section — pulls real "project" CPT entries with a
 * featured image. Renders nothing until the admin has added at least one.
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$projects = new WP_Query(
	array(
		'post_type'      => 'project',
		'posts_per_page' => 8,
		'no_found_rows'  => true,
		'orderby'        => 'menu_order date',
		'order'          => 'ASC',
		'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- small, bounded query, ensures only posts with an actual image render.
			array(
				'key'     => '_thumbnail_id',
				'compare' => 'EXISTS',
			),
		),
	)
);

if ( ! $projects->have_posts() ) {
	return;
}
?>
<section class="section gallery" id="gallery">
	<div class="container">
		<div class="section-heading">
			<h2><?php esc_html_e( 'معرض أعمالنا', 'jabbar-theme' ); ?></h2>
			<p><?php esc_html_e( 'نماذج من أعمال الكهرباء والسباكة التي قمنا بتنفيذها', 'jabbar-theme' ); ?></p>
		</div>

		<div class="gallery__grid">
			<?php
			while ( $projects->have_posts() ) :
				$projects->the_post();
				$full_url = get_the_post_thumbnail_url( get_the_ID(), 'full' );
				?>
				<a class="gallery__item reveal" href="<?php echo esc_url( $full_url ? $full_url : get_the_permalink() ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
					<?php the_post_thumbnail( 'jabbar-card', array( 'loading' => 'lazy', 'alt' => get_the_title() ) ); ?>
					<span class="gallery__item-caption"><?php the_title(); ?></span>
				</a>
			<?php endwhile; ?>
		</div>
	</div>
</section>
<?php
wp_reset_postdata();
