<?php
/**
 * "Why Us" section — image plus 5 editable trust points.
 *
 * @package Jabber_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$image_id  = jabber_opt( 'jabber_whyus_image' );
$image_url = $image_id ? wp_get_attachment_image_url( $image_id, 'jabber-square' ) : '';
$icons     = array( 1 => 'checked', 2 => 'clock', 3 => 'layers', 4 => 'home', 5 => 'phone' );
?>
<section class="why-us" id="why-us" aria-labelledby="why-heading">
	<div class="container why-grid">
		<div class="why-visual reveal">
			<?php if ( $image_url ) : ?>
				<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( jabber_opt( 'jabber_whyus_heading' ) ); ?>" loading="lazy" decoding="async" />
			<?php endif; ?>
		</div>
		<div class="why-content reveal">
			<span class="eyebrow"><?php echo esc_html( jabber_opt( 'jabber_whyus_eyebrow' ) ); ?></span>
			<h2 id="why-heading"><?php echo esc_html( jabber_opt( 'jabber_whyus_heading' ) ); ?></h2>
			<p class="text-lg" style="margin-bottom:30px;"><?php echo esc_html( jabber_opt( 'jabber_whyus_text' ) ); ?></p>
			<div class="why-list">
				<?php for ( $i = 1; $i <= 5; $i++ ) : ?>
					<div class="why-item">
						<span class="icon-circle"><?php jabber_icon( $icons[ $i ] ); ?></span>
						<div>
							<h4><?php echo esc_html( jabber_opt( "jabber_whyus{$i}_title" ) ); ?></h4>
							<p><?php echo esc_html( jabber_opt( "jabber_whyus{$i}_text" ) ); ?></p>
						</div>
					</div>
				<?php endfor; ?>
			</div>
		</div>
	</div>
</section>
