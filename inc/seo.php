<?php
/**
 * Lightweight SEO fallbacks. These only run when no SEO plugin is detected,
 * so the theme never fights Yoast/RankMath/AIOSEO/SEOPress for control of
 * meta description, canonical URL, or Open Graph tags.
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Output a meta description tag when no SEO plugin handles it.
 */
function jabbar_meta_description() {
	if ( jabbar_seo_plugin_active() ) {
		return;
	}

	$description = '';

	if ( is_singular() ) {
		global $post;
		if ( has_excerpt( $post ) ) {
			$description = get_the_excerpt( $post );
		} else {
			$description = jabbar_excerpt( $post->post_content, 30 );
		}
	} elseif ( is_tax( 'service_category' ) || is_category() || is_tag() ) {
		$description = term_description();
		$description = jabbar_excerpt( $description, 30 );
	} elseif ( is_front_page() ) {
		$description = get_bloginfo( 'description' );
		if ( '' === $description ) {
			$description = __( 'جبار سباك كهربائي — خدمات الكهرباء والسباكة للمنازل والفلل والمحلات في مكان واحد. اتصل الآن أو تواصل عبر واتساب.', 'jabbar-theme' );
		}
	}

	if ( '' !== $description ) {
		echo '<meta name="description" content="' . esc_attr( $description ) . '" />' . "\n";
	}
}
add_action( 'wp_head', 'jabbar_meta_description', 1 );

/**
 * Output a canonical URL tag when no SEO plugin handles it.
 */
function jabbar_canonical_url() {
	if ( jabbar_seo_plugin_active() ) {
		return;
	}

	$url = '';
	if ( is_singular() ) {
		$url = get_permalink();
	} elseif ( is_home() || is_front_page() ) {
		$url = home_url( '/' );
	} elseif ( is_tax() || is_category() || is_tag() ) {
		$url = get_term_link( get_queried_object() );
	}

	if ( $url && ! is_wp_error( $url ) ) {
		echo '<link rel="canonical" href="' . esc_url( $url ) . '" />' . "\n";
	}
}
add_action( 'wp_head', 'jabbar_canonical_url', 1 );

/**
 * Basic Open Graph tags when no SEO plugin handles it. Kept minimal on purpose.
 */
function jabbar_open_graph_tags() {
	if ( jabbar_seo_plugin_active() || ! is_singular() ) {
		return;
	}

	global $post;
	$title = get_the_title( $post );
	$image = has_post_thumbnail( $post ) ? get_the_post_thumbnail_url( $post, 'jabbar-hero' ) : '';

	echo '<meta property="og:type" content="website" />' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '" />' . "\n";
	echo '<meta property="og:url" content="' . esc_url( get_permalink( $post ) ) . '" />' . "\n";
	if ( $image ) {
		echo '<meta property="og:image" content="' . esc_url( $image ) . '" />' . "\n";
	}
	echo '<meta property="og:locale" content="ar_SA" />' . "\n";
}
add_action( 'wp_head', 'jabbar_open_graph_tags', 2 );
