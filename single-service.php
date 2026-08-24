<?php
/**
 * Single Service page — individual service detail with conversion CTAs,
 * category breadcrumb, related services, and Service schema (via inc/schema.php).
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	$terms      = get_the_terms( get_the_ID(), 'service_category' );
	$category   = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0] : null;
	$is_emergency = get_post_meta( get_the_ID(), '_jabbar_is_emergency', true );
	?>
	<article <?php post_class( 'service-single' ); ?>>

		<header class="service-single__hero<?php echo $is_emergency ? ' service-single__hero--emergency' : ''; ?>">
			<div class="container">
				<?php get_template_part( 'template-parts/components/breadcrumbs' ); ?>
				<?php if ( $category ) : ?>
					<a href="<?php echo esc_url( get_term_link( $category ) ); ?>" class="service-single__category-tag"><?php echo esc_html( $category->name ); ?></a>
				<?php endif; ?>
				<h1><?php the_title(); ?></h1>
				<?php if ( $is_emergency ) : ?>
					<p class="service-single__emergency-badge"><?php esc_html_e( '⚠ خدمة طوارئ متاحة على مدار الساعة', 'jabbar-theme' ); ?></p>
				<?php endif; ?>
				<div class="service-single__hero-actions">
					<a href="<?php jabbar_tel_href(); ?>" class="btn btn--accent btn--lg"><?php esc_html_e( 'اتصل الآن', 'jabbar-theme' ); ?></a>
					<a href="<?php jabbar_whatsapp_href(); ?>" class="btn btn--whatsapp btn--lg" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'تواصل عبر واتساب', 'jabbar-theme' ); ?></a>
				</div>
			</div>
		</header>

		<div class="container service-single__body">
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="service-single__image">
					<?php the_post_thumbnail( 'jabbar-hero', array( 'loading' => 'lazy', 'alt' => get_the_title() ) ); ?>
				</div>
			<?php endif; ?>

			<div class="entry-content">
				<?php the_content(); ?>
			</div>

			<?php get_template_part( 'template-parts/sections/final-cta' ); ?>

			<?php
			// Related services from the same category.
			if ( $category ) :
				$related = new WP_Query(
					array(
						'post_type'      => 'service',
						'posts_per_page' => 3,
						'post__not_in'   => array( get_the_ID() ),
						'no_found_rows'  => true,
						'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- small, bounded query.
							array(
								'taxonomy' => 'service_category',
								'field'    => 'term_id',
								'terms'    => $category->term_id,
							),
						),
					)
				);
				if ( $related->have_posts() ) :
					?>
					<div class="related-services">
						<h2><?php esc_html_e( 'خدمات ذات صلة', 'jabbar-theme' ); ?></h2>
						<div class="related-services__grid">
							<?php
							while ( $related->have_posts() ) :
								$related->the_post();
								get_template_part( 'template-parts/cards/service-card' );
							endwhile;
							?>
						</div>
					</div>
					<?php
				endif;
				wp_reset_postdata();
			endif;
			?>
		</div>
	</article>
	<?php
	if ( comments_open() || get_comments_number() ) :
		echo '<div class="container">';
		comments_template();
		echo '</div>';
	endif;

endwhile;

get_footer();
