<?php
/**
 * Customer testimonials section. Renders only real, admin-entered testimonial
 * posts — if none exist yet, the section is skipped entirely rather than
 * showing placeholder/fake reviews.
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$testimonials = new WP_Query(
	array(
		'post_type'      => 'testimonial',
		'posts_per_page' => 6,
		'no_found_rows'  => true,
		'orderby'        => 'date',
		'order'          => 'DESC',
	)
);

if ( ! $testimonials->have_posts() ) {
	return;
}
?>
<section class="section testimonials">
	<div class="container">
		<div class="section-heading">
			<h2><?php esc_html_e( 'آراء عملائنا', 'jabbar-theme' ); ?></h2>
		</div>
		<div class="testimonials__grid">
			<?php
			while ( $testimonials->have_posts() ) :
				$testimonials->the_post();
				$role   = get_post_meta( get_the_ID(), '_jabbar_role', true );
				$rating = (int) get_post_meta( get_the_ID(), '_jabbar_rating', true );
				?>
				<div class="testimonial-card reveal">
					<?php if ( $rating ) : ?>
					<div class="testimonial-card__rating" aria-label="<?php echo esc_attr( sprintf( /* translators: %d: rating out of 5 */ __( 'التقييم %d من 5', 'jabbar-theme' ), $rating ) ); ?>">
						<?php for ( $i = 1; $i <= 5; $i++ ) : ?>
							<span class="star <?php echo $i <= $rating ? 'star--filled' : ''; ?>">★</span>
						<?php endfor; ?>
					</div>
					<?php endif; ?>
					<p class="testimonial-card__text"><?php echo esc_html( jabbar_excerpt( get_the_content(), 40 ) ); ?></p>
					<div class="testimonial-card__author">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'thumbnail', array( 'class' => 'testimonial-card__avatar', 'alt' => get_the_title(), 'loading' => 'lazy' ) ); ?>
						<?php endif; ?>
						<div>
							<p class="testimonial-card__name"><?php the_title(); ?></p>
							<?php if ( $role ) : ?><p class="testimonial-card__role"><?php echo esc_html( $role ); ?></p><?php endif; ?>
						</div>
					</div>
				</div>
			<?php endwhile; ?>
		</div>
	</div>
</section>
<?php
wp_reset_postdata();
