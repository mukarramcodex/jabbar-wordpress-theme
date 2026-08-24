<?php
/**
 * Services section — 8 service cards.
 *
 * @package Jabbar_Electrician
 */
$jabbar_services = array(
	array(
		'icon'  => '<path d="M13 2 3 14h7l-1 8 11-14h-7l1-6z"/>',
		'title' => __( 'تمديدات كهربائية', 'jabbar-electrician' ),
		'text'  => __( 'تنفيذ التمديدات الكهربائية للمباني والمشاريع الجديدة والتوسعات وفق الأصول الفنية.', 'jabbar-electrician' ),
	),
	array(
		'icon'  => '<path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>',
		'title' => __( 'إصلاح الأعطال الكهربائية', 'jabbar-electrician' ),
		'text'  => __( 'فحص وتشخيص دقيق للأعطال الكهربائية وإصلاحها بسرعة وأمان.', 'jabbar-electrician' ),
	),
	array(
		'icon'  => '<path d="M9 18h6M10 22h4M12 2a7 7 0 0 0-4 12.7V17h8v-2.3A7 7 0 0 0 12 2z"/>',
		'title' => __( 'تركيب وصيانة الإنارة', 'jabbar-electrician' ),
		'text'  => __( 'تركيب وحدات الإنارة وصيانتها ومعالجة مشاكل الأضواء الداخلية والخارجية.', 'jabbar-electrician' ),
	),
	array(
		'icon'  => '<rect x="4" y="4" width="16" height="16" rx="2"/><circle cx="8.5" cy="8.5" r="1"/><circle cx="15.5" cy="15.5" r="1"/>',
		'title' => __( 'تركيب وإصلاح الأفياش والمفاتيح', 'jabbar-electrician' ),
		'text'  => __( 'تركيب واستبدال وصيانة الأفياش ومفاتيح الإنارة بجودة وأمان.', 'jabbar-electrician' ),
	),
	array(
		'icon'  => '<rect x="5" y="2" width="14" height="20" rx="1"/><line x1="9" y1="7" x2="15" y2="7"/><line x1="9" y1="11" x2="15" y2="11"/><line x1="9" y1="15" x2="15" y2="15"/>',
		'title' => __( 'تركيب وصيانة اللوحات الكهربائية', 'jabbar-electrician' ),
		'text'  => __( 'فحص اللوحات الكهربائية وصيانتها وتركيبها لضمان توزيع آمن للتيار.', 'jabbar-electrician' ),
	),
	array(
		'icon'  => '<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>',
		'title' => __( 'كهرباء المنازل والفلل', 'jabbar-electrician' ),
		'text'  => __( 'خدمات كهربائية متكاملة تغطي احتياجات المنازل والفلل بمختلف مساحاتها.', 'jabbar-electrician' ),
	),
	array(
		'icon'  => '<path d="M3 21h18M5 21V7l7-4 7 4v14M9 9h1M9 13h1M14 9h1M14 13h1"/>',
		'title' => __( 'كهرباء المحلات والمنشآت', 'jabbar-electrician' ),
		'text'  => __( 'حلول كهربائية للمحلات التجارية والمنشآت التشغيلية بكفاءة وموثوقية.', 'jabbar-electrician' ),
	),
	array(
		'icon'  => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
		'title' => __( 'كهربائي طوارئ', 'jabbar-electrician' ),
		'text'  => __( 'استجابة سريعة لحالات الأعطال الكهربائية الطارئة عبر اتصال مباشر.', 'jabbar-electrician' ),
	),
);
?>
<section class="services" id="services" aria-labelledby="services-heading">
	<div class="container">
		<div class="section-head center reveal">
			<span class="eyebrow"><?php esc_html_e( 'خدماتنا الكهربائية', 'jabbar-electrician' ); ?></span>
			<h2 id="services-heading"><?php esc_html_e( 'كل ما تحتاجه من أعمال الكهرباء في مكان واحد', 'jabbar-electrician' ); ?></h2>
			<p class="text-lg"><?php esc_html_e( 'من التمديدات الجديدة إلى إصلاح الأعطال الطارئة، نغطي احتياجات المنازل والفلل والمحلات والمنشآت.', 'jabbar-electrician' ); ?></p>
		</div>

		<div class="services-grid">
			<?php foreach ( $jabbar_services as $service ) : ?>
				<article class="service-card reveal">
					<span class="icon-tile"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?php echo $service['icon']; ?></svg></span>
					<h3><?php echo esc_html( $service['title'] ); ?></h3>
					<p><?php echo esc_html( $service['text'] ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
