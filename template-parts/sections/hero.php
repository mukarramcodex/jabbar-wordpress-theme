<?php
/**
 * Hero section.
 *
 * @package Jabbar_Electrician
 */
?>
<section class="hero" id="home" aria-labelledby="hero-heading">
	<svg class="hero-circuit" viewBox="0 0 1200 700" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
		<g fill="none" stroke="#F6B70C" stroke-width="1.5" stroke-linecap="round">
			<path id="circuit1" d="M-50 120 H250 V260 H520 V90 H900 V320 H1250" stroke-dasharray="14 10"/>
			<path id="circuit2" d="M-50 480 H180 V360 H430 V560 H760 V400 H1250" stroke-dasharray="14 10"/>
			<path id="circuit3" d="M100 -50 V150 H60 V650" stroke-dasharray="14 10"/>
		</g>
		<g fill="#F6B70C">
			<circle cx="250" cy="120" r="4"/><circle cx="520" cy="260" r="4"/><circle cx="900" cy="90" r="4"/>
			<circle cx="180" cy="480" r="4"/><circle cx="430" cy="360" r="4"/><circle cx="760" cy="560" r="4"/>
		</g>
	</svg>

	<div class="container hero-grid">
		<div class="hero-copy">
			<span class="hero-badge">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
				<?php esc_html_e( 'متاح لخدمات الكهرباء الطارئة', 'jabbar-electrician' ); ?>
			</span>
			<h1 id="hero-heading"><?php esc_html_e( 'خدمات كهربائية احترافية لـ', 'jabbar-electrician' ); ?><em><?php esc_html_e( 'منزلك وفيلتك ومنشأتك', 'jabbar-electrician' ); ?></em> <?php esc_html_e( 'في السعودية', 'jabbar-electrician' ); ?></h1>
			<p class="lead"><?php esc_html_e( 'جبار سباك كهربائي يتولى التمديدات وإصلاح الأعطال وصيانة الإنارة واللوحات الكهربائية بدقة واحترافية، مع استجابة سريعة عند حدوث عطل طارئ.', 'jabbar-electrician' ); ?></p>
			<div class="hero-ctas">
				<a href="tel:<?php echo esc_attr( jabbar_phone_raw() ); ?>" class="btn btn-primary">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
					<?php esc_html_e( 'اتصل الآن', 'jabbar-electrician' ); ?>
				</a>
				<button type="button" class="btn btn-outline" data-open-modal>
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 11H5a2 2 0 0 0-2 2v7a2 2 0 0 0 2 2h4M9 11V7a2 2 0 0 1 2-2h6M9 11h10a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2H9"/></svg>
					<?php esc_html_e( 'اطلب خدمة كهربائية', 'jabbar-electrician' ); ?>
				</button>
			</div>
			<div class="hero-trust">
				<div class="hero-trust-item">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
					<?php esc_html_e( 'للمنازل والفلل والمحلات والمنشآت', 'jabbar-electrician' ); ?>
				</div>
				<div class="hero-trust-item">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
					<?php esc_html_e( 'تواصل مباشر وسريع', 'jabbar-electrician' ); ?>
				</div>
				<div class="hero-trust-item">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
					<?php esc_html_e( 'خدمات طوارئ كهربائية', 'jabbar-electrician' ); ?>
				</div>
			</div>
		</div>

		<div class="hero-visual">
			<div class="hero-card">
				<img src="<?php echo esc_url( jabbar_hero_image() ); ?>" alt="<?php esc_attr_e( 'فني كهربائي يفحص لوحة كهربائية أثناء العمل', 'jabbar-electrician' ); ?>" loading="eager">
			</div>
			<div class="hero-float">
				<span class="icon-box">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13 2 3 14h7l-1 8 11-14h-7l1-6z"/></svg>
				</span>
				<span>
					<strong><?php esc_html_e( 'كهربائي طوارئ', 'jabbar-electrician' ); ?></strong>
					<span><?php esc_html_e( 'اتصل عند حدوث أي عطل مفاجئ', 'jabbar-electrician' ); ?></span>
				</span>
			</div>
		</div>
	</div>
</section>
