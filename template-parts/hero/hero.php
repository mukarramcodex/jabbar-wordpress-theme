<?php
/**
 * Homepage hero section.
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hero_image_id  = jabbar_opt( 'jabbar_hero_image' );
$hero_image_url = $hero_image_id ? wp_get_attachment_image_url( $hero_image_id, 'jabbar-hero' ) : '';
?>
<section class="hero">
	<div class="container hero__inner">
		<div class="hero__content">
			<p class="hero__eyebrow"><?php echo esc_html( jabbar_opt( 'jabbar_business_name', get_bloginfo( 'name' ) ) ); ?></p>
			<h1 class="hero__heading"><?php echo esc_html( jabbar_opt( 'jabbar_hero_heading', __( 'خدمات الكهرباء والسباكة باحترافية وسرعة', 'jabbar-theme' ) ) ); ?></h1>
			<p class="hero__subheading"><?php echo esc_html( jabbar_opt( 'jabbar_hero_subheading' ) ); ?></p>

			<div class="hero__actions">
				<a href="<?php jabbar_tel_href(); ?>" class="btn btn--accent btn--lg">
					<?php echo jabbar_get_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<?php echo esc_html( jabbar_opt( 'jabbar_hero_cta_primary', __( 'اتصل الآن', 'jabbar-theme' ) ) ); ?>
				</a>
				<a href="<?php jabbar_whatsapp_href(); ?>" class="btn btn--whatsapp btn--lg" target="_blank" rel="noopener noreferrer">
					<?php echo jabbar_get_icon( 'whatsapp' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<?php echo esc_html( jabbar_opt( 'jabbar_hero_cta_secondary', __( 'تواصل عبر واتساب', 'jabbar-theme' ) ) ); ?>
				</a>
			</div>

			<p class="hero__phone-visible">
				<?php echo jabbar_get_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<a href="<?php jabbar_tel_href(); ?>"><?php echo esc_html( jabbar_phone_display() ); ?></a>
			</p>
		</div>

		<?php if ( $hero_image_url ) : ?>
		<div class="hero__media">
			<img
				src="<?php echo esc_url( $hero_image_url ); ?>"
				alt="<?php echo esc_attr( jabbar_opt( 'jabbar_business_name', get_bloginfo( 'name' ) ) ); ?>"
				width="1600" height="900"
				fetchpriority="high"
				decoding="async"
			/>
		</div>
		<?php endif; ?>
	</div>
</section>
