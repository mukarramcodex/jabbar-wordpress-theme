<?php
/**
 * Homepage FAQ preview — pulls real "faq" CPT entries (question=title,
 * answer=content). Skips rendering if the admin hasn't added any yet.
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$faq_query = new WP_Query(
	array(
		'post_type'      => 'faq',
		'posts_per_page' => 6,
		'no_found_rows'  => true,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
	)
);

if ( ! $faq_query->have_posts() ) {
	return;
}

$faqs_for_schema = array();
while ( $faq_query->have_posts() ) {
	$faq_query->the_post();
	$faqs_for_schema[] = array(
		'question' => get_the_title(),
		'answer'   => get_the_content(),
	);
}
$faq_query->rewind_posts();
?>
<section class="section faq-preview" id="faq">
	<div class="container">
		<div class="section-heading">
			<h2><?php esc_html_e( 'الأسئلة الشائعة', 'jabbar-theme' ); ?></h2>
		</div>
		<div class="faq-accordion">
			<?php
			$i = 0;
			while ( $faq_query->have_posts() ) :
				$faq_query->the_post();
				$i++;
				?>
				<div class="faq-item">
					<h3>
						<button type="button" class="faq-item__question" aria-expanded="false" aria-controls="faq-answer-<?php echo esc_attr( $i ); ?>">
							<?php the_title(); ?>
							<span class="faq-item__icon" aria-hidden="true">+</span>
						</button>
					</h3>
					<div id="faq-answer-<?php echo esc_attr( $i ); ?>" class="faq-item__answer" hidden>
						<?php the_content(); ?>
					</div>
				</div>
			<?php endwhile; ?>
		</div>
	</div>
</section>
<?php
wp_reset_postdata();

jabbar_output_faq_schema( $faqs_for_schema );
