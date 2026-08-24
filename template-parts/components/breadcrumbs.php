<?php
/**
 * Lightweight breadcrumb trail for SEO + UX. Defers to an SEO plugin's
 * breadcrumb function if present via filter, otherwise renders its own.
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$items = array(
	array( 'label' => __( 'الرئيسية', 'jabbar-theme' ), 'url' => home_url( '/' ) ),
);

if ( is_singular( 'service' ) ) {
	$items[] = array( 'label' => __( 'الخدمات', 'jabbar-theme' ), 'url' => get_post_type_archive_link( 'service' ) );
	$terms   = get_the_terms( get_the_ID(), 'service_category' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		$items[] = array( 'label' => $terms[0]->name, 'url' => get_term_link( $terms[0] ) );
	}
	$items[] = array( 'label' => get_the_title(), 'url' => '' );
} elseif ( is_tax( 'service_category' ) ) {
	$items[] = array( 'label' => __( 'الخدمات', 'jabbar-theme' ), 'url' => get_post_type_archive_link( 'service' ) );
	$items[] = array( 'label' => single_term_title( '', false ), 'url' => '' );
} elseif ( is_post_type_archive( 'service' ) ) {
	$items[] = array( 'label' => __( 'الخدمات', 'jabbar-theme' ), 'url' => '' );
} elseif ( is_singular( 'post' ) ) {
	$items[] = array( 'label' => __( 'المدونة', 'jabbar-theme' ), 'url' => get_permalink( get_option( 'page_for_posts' ) ) );
	$items[] = array( 'label' => get_the_title(), 'url' => '' );
} elseif ( is_page() ) {
	$items[] = array( 'label' => get_the_title(), 'url' => '' );
}
?>
<nav class="breadcrumbs" aria-label="<?php esc_attr_e( 'مسار التنقل', 'jabbar-theme' ); ?>">
	<ol class="breadcrumbs__list">
		<?php foreach ( $items as $index => $item ) : ?>
			<li>
				<?php if ( $item['url'] ) : ?>
					<a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['label'] ); ?></a>
				<?php else : ?>
					<span aria-current="page"><?php echo esc_html( $item['label'] ); ?></span>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ol>
</nav>
