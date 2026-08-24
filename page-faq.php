<?php
/**
 * Template Name: صفحة الأسئلة الشائعة
 * Description: Full FAQ listing, pulling from the "faq" CPT, with FAQPage schema.
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$faq_query = new WP_Query(
	array(
		'post_type'      => 'faq',
		'posts_per_page' => -1,
		'no_found_rows'  => true,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
	)
);

$faqs_for_schema = array();
if ( $faq_query->have_posts() ) {
	while ( $faq_query->have_posts() ) {
		$faq_query->the_post();
		$faqs_for_schema[] = array(
			'question' => get_the_title(),
			'answer'   => get_the_content(),
		);
	}
	$faq_query->rewind_posts();
}
?>
<div class="container page-wrap">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<header class="page-header">
			<h1><?php the_title(); ?></h1>
		</header>
		<?php if ( get_the_content() ) : ?>
			<div class="entry-content"><?php the_content(); ?></div>
		<?php endif; ?>
	<?php endwhile; ?>

	<?php if ( $faq_query->have_posts() || ! empty( $faqs_for_schema ) ) : ?>
		<div class="faq-accordion faq-accordion--full">
			<?php
			$i = 0;
			while ( $faq_query->have_posts() ) :
				$faq_query->the_post();
				$i++;
				?>
				<div class="faq-item">
					<h2>
						<button type="button" class="faq-item__question" aria-expanded="false" aria-controls="faq-full-answer-<?php echo esc_attr( $i ); ?>">
							<?php the_title(); ?>
							<span class="faq-item__icon" aria-hidden="true">+</span>
						</button>
					</h2>
					<div id="faq-full-answer-<?php echo esc_attr( $i ); ?>" class="faq-item__answer" hidden>
						<?php the_content(); ?>
					</div>
				</div>
			<?php endwhile; ?>
		</div>
	<?php else : ?>
		<p><?php esc_html_e( 'لا توجد أسئلة شائعة حالياً.', 'jabbar-theme' ); ?></p>
	<?php endif; ?>
</div>
<?php
wp_reset_postdata();
jabbar_output_faq_schema( $faqs_for_schema );
get_footer();
