<?php
/**
 * "Why choose us" USP section — built directly from the brief's stated USPs,
 * no invented statistics or claims.
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$usps = array(
	array(
		'icon'  => 'bolt-wrench',
		'title' => __( 'كهرباء وسباكة تحت سقف واحد', 'jabbar-theme' ),
		'text'  => __( 'لا داعي للتعامل مع أكثر من مقاول؛ نغطي احتياجاتك الكهربائية والصحية معاً.', 'jabbar-theme' ),
	),
	array(
		'icon'  => 'clock',
		'title' => __( 'استجابة سريعة للطوارئ', 'jabbar-theme' ),
		'text'  => __( 'أعطال كهربائية أو تسربات مياه مفاجئة؟ فريقنا مستعد للتعامل معها بسرعة.', 'jabbar-theme' ),
	),
	array(
		'icon'  => 'building',
		'title' => __( 'خدمات منزلية وتجارية', 'jabbar-theme' ),
		'text'  => __( 'نخدم المنازل والفلل بالإضافة إلى المحلات والمنشآت التجارية.', 'jabbar-theme' ),
	),
	array(
		'icon'  => 'tools',
		'title' => __( 'تركيب وإصلاح وصيانة شاملة', 'jabbar-theme' ),
		'text'  => __( 'من التمديدات الجديدة إلى الإصلاحات والصيانة الدورية.', 'jabbar-theme' ),
	),
);
?>
<section class="section usps">
	<div class="container">
		<div class="section-heading">
			<h2><?php esc_html_e( 'لماذا تختار جبار سباك كهربائي؟', 'jabbar-theme' ); ?></h2>
		</div>
		<div class="usps__grid">
			<?php foreach ( $usps as $usp ) : ?>
			<div class="usp-card reveal">
				<span class="usp-card__icon"><?php echo jabbar_get_icon( $usp['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput -- local trusted SVG file. ?></span>
				<h3 class="usp-card__title"><?php echo esc_html( $usp['title'] ); ?></h3>
				<p class="usp-card__text"><?php echo esc_html( $usp['text'] ); ?></p>
			</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
