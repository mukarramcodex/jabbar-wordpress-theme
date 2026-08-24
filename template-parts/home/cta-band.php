<?php
/**
 * CTA band between Process and Contact.
 *
 * @package Jabber_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="cta-band" aria-labelledby="cta-heading">
	<div class="container">
		<div>
			<h2 id="cta-heading"><?php echo esc_html( jabber_opt( 'jabber_cta_heading' ) ); ?></h2>
			<p><?php echo esc_html( jabber_opt( 'jabber_cta_text' ) ); ?></p>
		</div>
		<div class="cta-band-actions">
			<a href="<?php jabber_tel_href(); ?>" class="btn btn-primary">
				<?php jabber_icon( 'phone' ); ?>
				<?php echo esc_html( jabber_opt( 'jabber_hero_cta_primary', __( 'اتصل الآن', 'jabber-theme' ) ) ); ?> — <?php echo esc_html( jabber_phone_display() ); ?>
			</a>
			<button type="button" class="btn btn-outline" data-open-modal><?php echo esc_html( jabber_opt( 'jabber_hero_cta_secondary', __( 'اطلب خدمة كهربائية', 'jabber-theme' ) ) ); ?></button>
		</div>
	</div>
</section>
