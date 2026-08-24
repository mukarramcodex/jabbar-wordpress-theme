<?php
/**
 * Service categories discovery grid. Fully dynamic — reads whatever terms
 * exist in the service_category taxonomy, so if the admin renames, adds, or
 * removes a category from the dashboard, this section updates automatically.
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$categories = get_terms(
	array(
		'taxonomy'   => 'service_category',
		'hide_empty' => false,
	)
);

if ( is_wp_error( $categories ) || empty( $categories ) ) {
	return;
}

// Map known category names to an icon + color-group for visual differentiation
// (electrical = blue/yellow, plumbing = blue/aqua) without hardcoding content.
$icon_map = array(
	'الكهرباء'      => array( 'bolt', 'electric' ),
	'السباكة'       => array( 'wrench', 'plumbing' ),
	'كشف التسربات'  => array( 'droplet', 'plumbing' ),
	'صيانة المنازل' => array( 'home', 'general' ),
	'الطوارئ'       => array( 'siren', 'emergency' ),
	'تركيب وإصلاح'  => array( 'tools', 'general' ),
);
?>
<section class="section service-categories" id="services">
	<div class="container">
		<div class="section-heading">
			<h2><?php esc_html_e( 'خدماتنا', 'jabbar-theme' ); ?></h2>
			<p><?php esc_html_e( 'اختر التصنيف الذي يناسب مشكلتك واحصل على الحل المناسب', 'jabbar-theme' ); ?></p>
		</div>

		<div class="service-categories__grid">
			<?php foreach ( $categories as $term ) :
				$mapping = isset( $icon_map[ $term->name ] ) ? $icon_map[ $term->name ] : array( 'tools', 'general' );
				list( $icon, $group ) = $mapping;
				?>
				<a href="<?php echo esc_url( get_term_link( $term ) ); ?>" class="category-card category-card--<?php echo esc_attr( $group ); ?> reveal">
					<span class="category-card__icon"><?php echo jabbar_get_icon( $icon ); // phpcs:ignore WordPress.Security.EscapeOutput -- local trusted SVG file. ?></span>
					<h3 class="category-card__title"><?php echo esc_html( $term->name ); ?></h3>
					<?php if ( $term->description ) : ?>
						<p class="category-card__desc"><?php echo esc_html( jabbar_excerpt( $term->description, 14 ) ); ?></p>
					<?php endif; ?>
					<span class="category-card__link"><?php esc_html_e( 'عرض التفاصيل', 'jabbar-theme' ); ?> &laquo;</span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
