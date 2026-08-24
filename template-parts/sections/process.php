<?php
/**
 * Process section — 4 numbered steps.
 *
 * @package Jabbar_Electrician
 */
$jabbar_process_steps = array(
	array(
		'num'   => '01',
		'title' => __( 'اتصل بنا', 'jabbar-electrician' ),
		'text'  => __( 'تواصل معنا هاتفيًا أو عبر نموذج طلب الخدمة على الموقع.', 'jabbar-electrician' ),
	),
	array(
		'num'   => '02',
		'title' => __( 'اشرح المشكلة', 'jabbar-electrician' ),
		'text'  => __( 'أخبرنا بتفاصيل العطل أو نوع الخدمة الكهربائية المطلوبة.', 'jabbar-electrician' ),
	),
	array(
		'num'   => '03',
		'title' => __( 'تحديد الخدمة', 'jabbar-electrician' ),
		'text'  => __( 'نحدد طبيعة العمل المطلوب بناءً على المعلومات المقدَّمة.', 'jabbar-electrician' ),
	),
	array(
		'num'   => '04',
		'title' => __( 'تنفيذ العمل', 'jabbar-electrician' ),
		'text'  => __( 'ننفذ العمل الكهربائي المطلوب بدقة واحترافية.', 'jabbar-electrician' ),
	),
);
?>
<section class="process" id="process" aria-labelledby="process-heading">
	<div class="container">
		<div class="section-head center reveal">
			<span class="eyebrow"><?php esc_html_e( 'آلية العمل', 'jabbar-electrician' ); ?></span>
			<h2 id="process-heading"><?php esc_html_e( 'طلب الخدمة الكهربائية في أربع خطوات', 'jabbar-electrician' ); ?></h2>
		</div>
		<div class="process-grid">
			<?php foreach ( $jabbar_process_steps as $step ) : ?>
				<div class="process-step reveal">
					<span class="num"><?php echo esc_html( $step['num'] ); ?></span>
					<h4><?php echo esc_html( $step['title'] ); ?></h4>
					<p><?php echo esc_html( $step['text'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
