<?php
/**
 * Service card — used on service archive, taxonomy archive, and "related services".
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$short_desc   = get_post_meta( get_the_ID(), '_jabbar_short_desc', true );
$icon_group   = get_post_meta( get_the_ID(), '_jabbar_icon_group', true );
$is_emergency = get_post_meta( get_the_ID(), '_jabbar_is_emergency', true );
?>
<article <?php post_class( 'service-card service-card--' . esc_attr( $icon_group ? $icon_group : 'general' ) ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a href="<?php the_permalink(); ?>" class="service-card__thumb">
			<?php the_post_thumbnail( 'jabbar-service-thumb', array( 'loading' => 'lazy', 'alt' => get_the_title() ) ); ?>
			<?php if ( $is_emergency ) : ?><span class="service-card__badge"><?php esc_html_e( 'طوارئ', 'jabbar-theme' ); ?></span><?php endif; ?>
		</a>
	<?php endif; ?>
	<div class="service-card__body">
		<h3 class="service-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p class="service-card__desc">
			<?php echo esc_html( $short_desc ? jabbar_excerpt( $short_desc, 18 ) : jabbar_excerpt( get_the_excerpt(), 18 ) ); ?>
		</p>
		<a href="<?php the_permalink(); ?>" class="service-card__link"><?php esc_html_e( 'التفاصيل', 'jabbar-theme' ); ?> &laquo;</a>
	</div>
</article>
