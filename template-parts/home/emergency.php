<?php
/**
 * Emergency call-out band.
 *
 * @package Jabber_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="emergency" id="emergency" aria-labelledby="emergency-heading">
	<div class="container emergency-inner">
		<span class="icon-badge"><?php jabber_icon( 'bolt' ); ?></span>
		<h2 id="emergency-heading"><?php echo esc_html( jabber_opt( 'jabber_emergency_heading' ) ); ?></h2>
		<p><?php echo esc_html( jabber_opt( 'jabber_emergency_text' ) ); ?></p>
		<a href="<?php jabber_tel_href(); ?>" class="emergency-phone">
			<?php jabber_icon( 'phone' ); ?>
			<?php echo esc_html( jabber_phone_display() ); ?>
		</a>
	</div>
</section>
