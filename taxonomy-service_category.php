<?php
/**
 * Single service category archive — the landing page for each of the 6
 * navigation categories (الكهرباء، السباكة، إلخ). This is also the template
 * that would later extend into service+location pages per the project's
 * scalability requirement, without changing the underlying architecture.
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$term = get_queried_object();
?>
<div class="container page-wrap">
	<?php get_template_part( 'template-parts/components/breadcrumbs' ); ?>

	<header class="archive-header">
		<h1><?php echo esc_html( $term->name ); ?></h1>
		<?php if ( $term->description ) : ?>
			<div class="archive-header__desc"><?php echo wp_kses_post( wpautop( $term->description ) ); ?></div>
		<?php endif; ?>
		<div class="archive-header__actions">
			<a href="<?php jabbar_tel_href(); ?>" class="btn btn--primary"><?php esc_html_e( 'اتصل الآن', 'jabbar-theme' ); ?></a>
			<a href="<?php jabbar_whatsapp_href(); ?>" class="btn btn--whatsapp" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'تواصل عبر واتساب', 'jabbar-theme' ); ?></a>
		</div>
	</header>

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
