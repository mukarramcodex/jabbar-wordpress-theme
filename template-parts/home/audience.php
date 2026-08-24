<?php
/**
 * "Who we serve" — two audience cards (homes/villas vs shops/facilities),
 * each with an editable bullet list stored as one line-per-item textarea.
 *
 * @package Jabber_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$card1_items = jabber_lines_to_array( jabber_opt( 'jabber_audience1_items' ) );
$card2_items = jabber_lines_to_array( jabber_opt( 'jabber_audience2_items' ) );
?>
<section class="audience" aria-labelledby="audience-heading">
	<div class="container">
		<div class="section-head center reveal">
			<span class="eyebrow"><?php echo esc_html( jabber_opt( 'jabber_audience_eyebrow' ) ); ?></span>
			<h2 id="audience-heading"><?php echo esc_html( jabber_opt( 'jabber_audience_heading' ) ); ?></h2>
		</div>
		<div class="audience-grid">
			<div class="audience-card reveal">
				<span class="icon-tile"><?php jabber_icon( 'home' ); ?></span>
				<h3><?php echo esc_html( jabber_opt( 'jabber_audience1_title' ) ); ?></h3>
				<p><?php echo esc_html( jabber_opt( 'jabber_audience1_text' ) ); ?></p>
				<?php if ( ! empty( $card1_items ) ) : ?>
				<ul>
					<?php foreach ( $card1_items as $item ) : ?>
						<li><?php jabber_icon( 'check' ); ?><?php echo esc_html( $item ); ?></li>
					<?php endforeach; ?>
				</ul>
				<?php endif; ?>
			</div>
			<div class="audience-card alt reveal">
				<span class="icon-tile"><?php jabber_icon( 'building' ); ?></span>
				<h3><?php echo esc_html( jabber_opt( 'jabber_audience2_title' ) ); ?></h3>
				<p><?php echo esc_html( jabber_opt( 'jabber_audience2_text' ) ); ?></p>
				<?php if ( ! empty( $card2_items ) ) : ?>
				<ul>
					<?php foreach ( $card2_items as $item ) : ?>
						<li><?php jabber_icon( 'check' ); ?><?php echo esc_html( $item ); ?></li>
					<?php endforeach; ?>
				</ul>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
