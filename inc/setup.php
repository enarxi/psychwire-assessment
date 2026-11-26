<?php
/**
 * Theme supports, styles, document language and the skip link.
 *
 * @package psychwire-assessment
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers theme supports.
 */
function alex_rivera_setup(): void {
	add_theme_support( 'title-tag' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'style.css' );

	// Patterns come from this theme only; no remote pattern directory in the inserter.
	remove_theme_support( 'core-block-patterns' );
}
add_action( 'after_setup_theme', 'alex_rivera_setup' );

/**
 * Enqueues the theme stylesheet. No JavaScript is loaded by the theme.
 */
function alex_rivera_enqueue_styles(): void {
	wp_enqueue_style(
		'psychwire-assessment',
		get_stylesheet_uri(),
		array(),
		ALEX_RIVERA_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'alex_rivera_enqueue_styles' );

/**
 * Preloads the two self-hosted fonts, so the heading (the largest text) paints in its
 * real font as early as possible. The @font-face rules come from theme.json.
 */
function alex_rivera_preload_fonts(): void {
	foreach ( array( 'source-serif-4-latin-wght.woff2', 'source-sans-3-latin-wght.woff2' ) as $font ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( get_theme_file_uri( 'assets/fonts/' . $font ) )
		);
	}
}
add_action( 'wp_head', 'alex_rivera_preload_fonts', 2 );

/**
 * The page content is Australian English, so declare it even if the admin language differs.
 *
 * @param string $output Attributes for the <html> tag.
 * @return string
 */
function alex_rivera_language_attributes( string $output ): string {
	return (string) preg_replace( '/lang="[^"]*"/', 'lang="en-AU"', $output );
}
add_filter( 'language_attributes', 'alex_rivera_language_attributes' );

/**
 * Replaces core's JavaScript skip link with a plain HTML one, so it works without JS.
 */
function alex_rivera_skip_link(): void {
	printf(
		'<a class="skip-link" href="#main">%s</a>',
		esc_html__( 'Skip to content', 'psychwire-assessment' )
	);
}
add_action( 'wp_body_open', 'alex_rivera_skip_link', 5 );
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_block_template_skip_link' );
remove_action( 'wp_footer', 'the_block_template_skip_link' );

// The page needs no JavaScript: drop core's emoji polyfill (modern browsers render emoji natively).
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
