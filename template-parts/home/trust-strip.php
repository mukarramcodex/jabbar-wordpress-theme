<?php
/**
 * Trust strip — 4 quick trust indicators below the hero.
 *
 * @package Jabber_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$icons = array( 1 => 'layers', 2 => 'clock', 3 => 'checked', 4 => 'phone' );
?>
<section class="trust-strip" aria-label="<?php esc_attr_e( 'أبرز مزايا الخدمة', 'jabber-theme' ); ?>">
	<div class="container">
		<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
			<div class="trust-strip-item">
				<span class="icon-circle"><?php jabber_icon( $icons[ $i ] ); ?></span>
				<span>
					<strong><?php echo esc_html( jabber_opt( "jabber_trust{$i}_title" ) ); ?></strong>
					<span><?php echo esc_html( jabber_opt( "jabber_trust{$i}_text" ) ); ?></span>
				</span>
			</div>
		<?php endfor; ?>
	</div>
</section>
