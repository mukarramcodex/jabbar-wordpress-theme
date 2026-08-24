<?php
/**
 * Services grid — pulls all published "service" posts (dashboard-managed),
 * rendered in the exact card layout from the original design.
 *
 * @package Jabber_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$services = new WP_Query(
	array(
		'post_type'      => 'service',
		'posts_per_page' => -1,
		'no_found_rows'  => true,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
	)
);
?>
<section class="services" id="services" aria-labelledby="services-heading">
	<div class="container">
		<div class="section-head center reveal">
			<span class="eyebrow"><?php echo esc_html( jabber_opt( 'jabber_services_eyebrow' ) ); ?></span>
			<h2 id="services-heading"><?php echo esc_html( jabber_opt( 'jabber_services_heading' ) ); ?></h2>
			<p class="text-lg"><?php echo esc_html( jabber_opt( 'jabber_services_text' ) ); ?></p>
		</div>

		<?php if ( $services->have_posts() ) : ?>
			<div class="services-grid">
				<?php
				while ( $services->have_posts() ) :
					$services->the_post();
					$icon = get_post_meta( get_the_ID(), '_jabber_icon', true );
					if ( ! $icon ) {
						$icon = 'bolt';
					}
					?>
					<article class="service-card reveal">
						<span class="icon-tile"><?php jabber_icon( $icon ); ?></span>
						<h3><?php the_title(); ?></h3>
						<p><?php echo esc_html( has_excerpt() ? get_the_excerpt() : jabber_excerpt( get_the_content(), 20 ) ); ?></p>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		<?php else : ?>
			<p style="text-align:center;color:var(--color-muted);">
				<?php esc_html_e( 'أضف خدماتك من لوحة التحكم → الخدمات لتظهر هنا.', 'jabber-theme' ); ?>
			</p>
		<?php endif; ?>
	</div>
</section>
