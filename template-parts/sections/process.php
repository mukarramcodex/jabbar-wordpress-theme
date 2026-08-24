<?php
/**
 * "How We Work" process section — 4 fixed, fully editable steps.
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$icons = array( 1 => 'phone', 2 => 'search', 3 => 'tools', 4 => 'siren' );
?>
<section class="section process">
	<div class="container">
		<div class="section-heading">
			<h2><?php echo esc_html( jabbar_opt( 'jabbar_process_heading', __( 'كيف نعمل', 'jabbar-theme' ) ) ); ?></h2>
		</div>

		<div class="process__grid">
			<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
				<div class="process-step reveal">
					<span class="process-step__number"><?php echo esc_html( $i ); ?></span>
					<span class="process-step__icon"><?php echo jabbar_get_icon( $icons[ $i ] ); // phpcs:ignore WordPress.Security.EscapeOutput -- local trusted SVG file. ?></span>
					<h3 class="process-step__title"><?php echo esc_html( jabbar_opt( "jabbar_process_step{$i}_title" ) ); ?></h3>
					<p class="process-step__text"><?php echo esc_html( jabbar_opt( "jabbar_process_step{$i}_text" ) ); ?></p>
					<?php if ( $i < 4 ) : ?><span class="process-step__connector" aria-hidden="true"></span><?php endif; ?>
				</div>
			<?php endfor; ?>
		</div>
	</div>
</section>
