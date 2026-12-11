<?php
/**
 * Plugin Name: Mash Marketing Accessibility Enhancements
 * Description: Adds accessible aria-labels to icon-only social links and provides <main> / <footer> landmarks for multi-container Elementor templates without altering visual layout.
 * Version: 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add accessible aria-labels to icon-only social links in rendered content.
 */
function mash_add_social_icon_aria_labels( $content ) {
	$networks = array(
		'e-fab-facebook'  => 'Facebook',
		'e-fab-twitter'   => 'Twitter',
		'e-fab-linkedin'  => 'LinkedIn',
		'e-fab-instagram' => 'Instagram',
		'e-fab-youtube'   => 'YouTube',
	);

	return preg_replace_callback(
		'/<a\b([^>]*)>(\s*<svg\b[^>]*class="[^"]*?(e-fab-[a-z-]+)[^"]*"[^>]*>.*?<\/svg>\s*)<\/a>/is',
		function ( $matches ) use ( $networks ) {
			$attrs = $matches[1];
			$inner = $matches[2];
			$icon  = $matches[3];

			if ( stripos( $attrs, 'aria-label=' ) !== false ) {
				return $matches[0];
			}

			$label = $networks[ $icon ] ?? ucfirst( str_replace( 'e-fab-', '', $icon ) );
			return '<a' . $attrs . ' aria-label="' . esc_attr( $label ) . '">' . $inner . '</a>';
		},
		$content
	);
}

/**
 * Add semantic <main> landmark and social icon aria-labels on singular Elementor pages.
 */
add_filter( 'the_content', function ( $content ) {
	if ( ! is_singular() || ! in_the_loop() || ! is_main_query() || is_admin() ) {
		return $content;
	}

	$content = mash_add_social_icon_aria_labels( $content );

	$template = get_page_template_slug( get_queried_object_id() );
	if ( 'elementor_header_footer' === $template || 'elementor_canvas' === $template ) {
		if ( stripos( $content, '<main' ) === false ) {
			return '<main id="main" class="mash-main-landmark">' . $content . '</main>';
		}
	}

	return $content;
}, 99 );

/**
 * Wrap Elementor Theme Builder multi-container footer in a single semantic <footer> landmark.
 */
add_action( 'elementor/theme/before_do_footer', function () {
	echo '<footer class="mash-footer-landmark">';
} );
add_action( 'elementor/theme/after_do_footer', function () {
	echo '</footer>';
} );
