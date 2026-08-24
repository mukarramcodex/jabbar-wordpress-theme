<?php
/**
 * Audience section — homes/villas card + shops/facilities card.
 *
 * @package Jabbar_Electrician
 */
$jabbar_audience_cards = array(
	array(
		'class' => '',
		'icon'  => '<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>',
		'title' => __( 'للمنازل والفلل', 'jabbar-electrician' ),
		'text'  => __( 'خدمات كهربائية تناسب المنازل والفلل بمختلف أحجامها ومتطلباتها.', 'jabbar-electrician' ),
		'items' => array(
			__( 'تمديدات كهربائية منزلية', 'jabbar-electrician' ),
			__( 'إصلاح الأعطال المنزلية', 'jabbar-electrician' ),
			__( 'تركيب وصيانة الإنارة', 'jabbar-electrician' ),
			__( 'الأفياش والمفاتيح', 'jabbar-electrician' ),
			__( 'اللوحات الكهربائية المنزلية', 'jabbar-electrician' ),
		),
	),
	array(
		'class' => ' alt',
		'icon'  => '<path d="M3 21h18M5 21V7l7-4 7 4v14"/>',
		'title' => __( 'للمحلات والمنشآت', 'jabbar-electrician' ),
		'text'  => __( 'حلول كهربائية موثوقة تدعم استمرارية العمل في المحلات والمنشآت التجارية.', 'jabbar-electrician' ),
		'items' => array(
			__( 'الأعمال الكهربائية التجارية', 'jabbar-electrician' ),
			__( 'الصيانة الدورية', 'jabbar-electrician' ),
			__( 'إصلاح الأعطال التشغيلية', 'jabbar-electrician' ),
			__( 'أنظمة الإنارة التجارية', 'jabbar-electrician' ),
			__( 'اللوحات الكهربائية للمنشآت', 'jabbar-electrician' ),
		),
	),
);
?>
<section class="audience" aria-labelledby="audience-heading">
	<div class="container">
		<div class="section-head center reveal">
			<span class="eyebrow"><?php esc_html_e( 'من نخدم', 'jabbar-electrician' ); ?></span>
			<h2 id="audience-heading"><?php esc_html_e( 'خدمات مصممة لكل نوع من العملاء', 'jabbar-electrician' ); ?></h2>
		</div>
		<div class="audience-grid">
			<?php foreach ( $jabbar_audience_cards as $card ) : ?>
				<div class="audience-card<?php echo esc_attr( $card['class'] ); ?> reveal">
					<span class="icon-tile"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?php echo $card['icon']; ?></svg></span>
					<h3><?php echo esc_html( $card['title'] ); ?></h3>
					<p><?php echo esc_html( $card['text'] ); ?></p>
					<ul>
						<?php foreach ( $card['items'] as $li ) : ?>
							<li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg><?php echo esc_html( $li ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
