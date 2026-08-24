<?php
/**
 * Branded 404 template — never a dead end: search, popular services, and CTA.
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div class="container page-wrap error-404-page">
	<div class="error-404-page__content">
		<p class="error-404-page__code">404</p>
		<h1><?php esc_html_e( 'الصفحة غير موجودة', 'jabbar-theme' ); ?></h1>
		<p><?php esc_html_e( 'يبدو أن الصفحة التي تبحث عنها غير متوفرة. جرّب البحث أدناه أو تواصل معنا مباشرة.', 'jabbar-theme' ); ?></p>

		<?php get_search_form(); ?>

		<div class="error-404-page__actions">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--primary"><?php esc_html_e( 'العودة للرئيسية', 'jabbar-theme' ); ?></a>
			<a href="<?php jabbar_tel_href(); ?>" class="btn btn--accent"><?php esc_html_e( 'اتصل الآن', 'jabbar-theme' ); ?></a>
		</div>
	</div>

	<?php
	$services = new WP_Query(
		array(
			'post_type'      => 'service',
			'posts_per_page' => 3,
			'no_found_rows'  => true,
		)
	);
	if ( $services->have_posts() ) :
		?>
		<div class="error-404-page__services">
			<h2><?php esc_html_e( 'قد يهمك أيضاً', 'jabbar-theme' ); ?></h2>
			<div class="service-grid">
				<?php
				while ( $services->have_posts() ) :
					$services->the_post();
					get_template_part( 'template-parts/cards/service-card' );
				endwhile;
				?>
			</div>
		</div>
		<?php
	endif;
	wp_reset_postdata();
	?>
</div>
<?php
get_footer();
