<?php
/**
 * Hero section, matching the uploaded design: circuit-line SVG background,
 * badge, three-part heading with a highlighted phrase, CTAs, trust items,
 * and the floating badge over the hero image.
 *
 * @package Jabber_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hero_image_id  = jabber_opt( 'jabber_hero_image' );
$hero_image_url = $hero_image_id ? wp_get_attachment_image_url( $hero_image_id, 'jabber-hero' ) : '';
$trust_items    = jabber_lines_to_array( jabber_opt( 'jabber_hero_trust_items' ) );
?>
<section class="hero" id="home" aria-labelledby="hero-heading">
	<svg class="hero-circuit" viewBox="0 0 1200 700" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
		<g fill="none" stroke="#F6B70C" stroke-width="1.5" stroke-linecap="round">
			<path d="M-50 120 H250 V260 H520 V90 H900 V320 H1250" stroke-dasharray="14 10"/>
			<path d="M-50 480 H180 V360 H430 V560 H760 V400 H1250" stroke-dasharray="14 10"/>
			<path d="M100 -50 V150 H60 V650" stroke-dasharray="14 10"/>
		</g>
		<g fill="#F6B70C">
			<circle cx="250" cy="120" r="4"/><circle cx="520" cy="260" r="4"/><circle cx="900" cy="90" r="4"/>
			<circle cx="180" cy="480" r="4"/><circle cx="430" cy="360" r="4"/><circle cx="760" cy="560" r="4"/>
		</g>
	</svg>

	<div class="container hero-grid">
		<div class="hero-copy">
			<span class="hero-badge">
				<?php jabber_icon( 'clock' ); ?>
				<?php echo esc_html( jabber_opt( 'jabber_hero_badge' ) ); ?>
			</span>
			<h1 id="hero-heading">
				<?php echo esc_html( jabber_opt( 'jabber_hero_heading_before' ) ); ?><em><?php echo esc_html( jabber_opt( 'jabber_hero_heading_highlight' ) ); ?></em> <?php echo esc_html( jabber_opt( 'jabber_hero_heading_after' ) ); ?>
			</h1>
			<p class="lead"><?php echo esc_html( jabber_opt( 'jabber_hero_lead' ) ); ?></p>

			<div class="hero-ctas">
				<a href="<?php jabber_tel_href(); ?>" class="btn btn-primary">
					<?php jabber_icon( 'phone' ); ?>
					<?php echo esc_html( jabber_opt( 'jabber_hero_cta_primary', __( 'اتصل الآن', 'jabber-theme' ) ) ); ?>
				</a>
				<button type="button" class="btn btn-outline" data-open-modal>
					<?php jabber_icon( 'briefcase' ); ?>
					<?php echo esc_html( jabber_opt( 'jabber_hero_cta_secondary', __( 'اطلب خدمة كهربائية', 'jabber-theme' ) ) ); ?>
				</button>
			</div>

			<?php if ( ! empty( $trust_items ) ) : ?>
			<div class="hero-trust">
				<?php foreach ( $trust_items as $item ) : ?>
					<div class="hero-trust-item">
						<?php jabber_icon( 'check' ); ?>
						<?php echo esc_html( $item ); ?>
					</div>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>
		</div>

		<div class="hero-visual">
			<div class="hero-card">
				<?php if ( $hero_image_url ) : ?>
					<img src="<?php echo esc_url( $hero_image_url ); ?>" alt="<?php echo esc_attr( jabber_opt( 'jabber_business_name', get_bloginfo( 'name' ) ) ); ?>" width="1000" height="800" loading="eager" fetchpriority="high" decoding="async" />
				<?php endif; ?>
			</div>
			<div class="hero-float">
				<span class="icon-box"><?php jabber_icon( 'bolt' ); ?></span>
				<span>
					<strong><?php echo esc_html( jabber_opt( 'jabber_hero_float_title' ) ); ?></strong>
					<span><?php echo esc_html( jabber_opt( 'jabber_hero_float_text' ) ); ?></span>
				</span>
			</div>
		</div>
	</div>
</section>
