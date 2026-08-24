<?php
/**
 * Trust strip (4 highlight items).
 *
 * @package Jabbar_Electrician
 */
$jabbar_trust_items = array(
	array(
		'icon'  => '<path d="M12 2 2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/>',
		'title' => __( 'تغطية شاملة', 'jabbar-electrician' ),
		'text'  => __( 'منازل، فلل، محلات، منشآت', 'jabbar-electrician' ),
	),
	array(
		'icon'  => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
		'title' => __( 'استجابة سريعة', 'jabbar-electrician' ),
		'text'  => __( 'عند الحاجة إلى خدمة طارئة', 'jabbar-electrician' ),
	),
	array(
		'icon'  => '<path d="M9 12l2 2 4-4"/><circle cx="12" cy="12" r="10"/>',
		'title' => __( 'عمل موثوق', 'jabbar-electrician' ),
		'text'  => __( 'تنفيذ دقيق وفق أصول السلامة', 'jabbar-electrician' ),
	),
	array(
		'icon'  => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>',
		'title' => __( 'تواصل مباشر', 'jabbar-electrician' ),
		'text'  => __( 'اتصال هاتفي سريع وسهل', 'jabbar-electrician' ),
	),
);
?>
<section class="trust-strip" aria-label="<?php esc_attr_e( 'أبرز مزايا الخدمة', 'jabbar-electrician' ); ?>">
	<div class="container">
		<?php foreach ( $jabbar_trust_items as $item ) : ?>
			<div class="trust-strip-item">
				<span class="icon-circle"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?php echo $item['icon']; ?></svg></span>
				<span><strong><?php echo esc_html( $item['title'] ); ?></strong><span><?php echo esc_html( $item['text'] ); ?></span></span>
			</div>
		<?php endforeach; ?>
	</div>
</section>
