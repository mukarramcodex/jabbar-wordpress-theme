<?php
/**
 * Shared pagination component.
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$links = paginate_links(
	array(
		'prev_text' => __( 'السابق', 'jabbar-theme' ),
		'next_text' => __( 'التالي', 'jabbar-theme' ),
		'type'      => 'array',
	)
);

if ( empty( $links ) ) {
	return;
}
?>
<nav class="pagination" aria-label="<?php esc_attr_e( 'تصفح الصفحات', 'jabbar-theme' ); ?>">
	<ul class="pagination__list">
		<?php foreach ( $links as $link ) : ?>
			<li><?php echo wp_kses_post( $link ); ?></li>
		<?php endforeach; ?>
	</ul>
</nav>
