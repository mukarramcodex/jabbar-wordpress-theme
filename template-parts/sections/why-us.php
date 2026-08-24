<?php
/**
 * "Why choose us" section — photo + 5 reasons.
 *
 * @package Jabbar_Electrician
 */
$jabbar_why_items = array(
	array(
		'icon'  => '<path d="M9 12l2 2 4-4"/><circle cx="12" cy="12" r="10"/>',
		'title' => __( 'خبرة واحترافية', 'jabbar-electrician' ),
		'text'  => __( 'تنفيذ الأعمال الكهربائية بمعايير فنية دقيقة تراعي السلامة.', 'jabbar-electrician' ),
	),
	array(
		'icon'  => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
		'title' => __( 'سرعة الاستجابة', 'jabbar-electrician' ),
		'text'  => __( 'تجاوب سريع مع طلبات الصيانة والأعطال الكهربائية.', 'jabbar-electrician' ),
	),
	array(
		'icon'  => '<path d="M12 2 2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/>',
		'title' => __( 'خدمات متنوعة', 'jabbar-electrician' ),
		'text'  => __( 'تغطية شاملة لجميع الأعمال الكهربائية من التمديد إلى الصيانة.', 'jabbar-electrician' ),
	),
	array(
		'icon'  => '<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>',
		'title' => __( 'خدمة للمنازل والمنشآت', 'jabbar-electrician' ),
		'text'  => __( 'نخدم المنازل والفلل والمحلات والمنشآت التجارية على حد سواء.', 'jabbar-electrician' ),
	),
	array(
		'icon'  => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>',
		'title' => __( 'سهولة التواصل', 'jabbar-electrician' ),
		'text'  => __( 'التواصل معنا سهل وسريع عبر اتصال هاتفي مباشر.', 'jabbar-electrician' ),
	),
);
?>
<section class="why-us" id="why-us" aria-labelledby="why-heading">
	<div class="container why-grid">
		<div class="why-visual reveal">
			<img src="<?php echo esc_url( jabbar_why_us_image() ); ?>" alt="<?php esc_attr_e( 'كهربائي يفحص تمديدات كهربائية بأدوات متخصصة', 'jabbar-electrician' ); ?>" loading="lazy">
		</div>
		<div class="why-content reveal">
			<span class="eyebrow"><?php echo esc_html( sprintf( /* translators: %s business name */ __( 'لماذا %s', 'jabbar-electrician' ), jabbar_business_name() ) ); ?></span>
			<h2 id="why-heading"><?php esc_html_e( 'خبرة تعمل لصالح راحتك وأمان منشأتك', 'jabbar-electrician' ); ?></h2>
			<p class="text-lg" style="margin-bottom: 30px;"><?php esc_html_e( 'نتعامل مع كل حالة كهربائية بمسؤولية ودقة، من أبسط الإصلاحات إلى المهام الأكثر تعقيدًا.', 'jabbar-electrician' ); ?></p>
			<div class="why-list">
				<?php foreach ( $jabbar_why_items as $item ) : ?>
					<div class="why-item">
						<span class="icon-circle"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?php echo $item['icon']; ?></svg></span>
						<div><h4><?php echo esc_html( $item['title'] ); ?></h4><p><?php echo esc_html( $item['text'] ); ?></p></div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
