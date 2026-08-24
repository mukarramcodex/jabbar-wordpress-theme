<?php
/**
 * "How it works" — 4 numbered steps.
 *
 * @package Jabber_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="process" id="process" aria-labelledby="process-heading">
	<div class="container">
		<div class="section-head center reveal">
			<span class="eyebrow"><?php echo esc_html( jabber_opt( 'jabber_process_eyebrow' ) ); ?></span>
			<h2 id="process-heading"><?php echo esc_html( jabber_opt( 'jabber_process_heading' ) ); ?></h2>
		</div>
		<div class="process-grid">
			<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
				<div class="process-step reveal">
					<span class="num"><?php echo esc_html( str_pad( (string) $i, 2, '0', STR_PAD_LEFT ) ); ?></span>
					<h4><?php echo esc_html( jabber_opt( "jabber_process{$i}_title" ) ); ?></h4>
					<p><?php echo esc_html( jabber_opt( "jabber_process{$i}_text" ) ); ?></p>
				</div>
			<?php endfor; ?>
		</div>
	</div>
</section>
