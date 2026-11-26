<?php
/**
 * Theme bootstrap.
 *
 * Every feature lives in its own file under inc/, split by concern.
 * This file only loads them, in order.
 *
 * @package psychwire-assessment
 */

defined( 'ABSPATH' ) || exit;

define( 'ALEX_RIVERA_VERSION', '1.1.0' );

$alex_rivera_includes = array(
	'inc/config.php',      // Single source of truth: person details and course meta schema.
	'inc/setup.php',       // Theme supports, styles, language, skip link.
	'inc/post-types.php',  // Course post type and its meta fields.
	'inc/blocks.php',      // Small server-side block output tweaks.
	'inc/seo.php',         // Meta description, canonical, Open Graph, JSON-LD.
	'inc/seed.php',        // Creates the starter content once, on theme activation.
);

foreach ( $alex_rivera_includes as $alex_rivera_file ) {
	require_once get_theme_file_path( $alex_rivera_file );
}

unset( $alex_rivera_includes, $alex_rivera_file );
