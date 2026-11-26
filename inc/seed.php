<?php
/**
 * Starter content, created once when the theme is activated.
 *
 * A fresh WordPress install plus this theme gives the same site every time.
 * The run is idempotent: an option flag stops reruns, and existing courses
 * with the same title are never duplicated.
 *
 * @package psychwire-assessment
 */

defined( 'ABSPATH' ) || exit;

const ALEX_RIVERA_SEED_OPTION = 'alex_rivera_seeded_version';

/**
 * Seeds courses and site identity on theme activation, and once per theme version.
 *
 * Runs again only when the theme version changes, so an update can add new course
 * fields to existing courses. It never overwrites a value an editor has set.
 */
function alex_rivera_seed(): void {
	if ( ALEX_RIVERA_VERSION === get_option( ALEX_RIVERA_SEED_OPTION ) ) {
		return;
	}

	$person = alex_rivera_person();

	// Site title and tagline feed the <title> tag and the header.
	update_option( 'blogname', $person['name'] );
	update_option( 'blogdescription', $person['job_title'] );

	foreach ( alex_rivera_starter_courses() as $order => $course ) {
		$existing = get_posts(
			array(
				'post_type'      => 'course',
				'post_status'    => 'any',
				'title'          => $course['title'],
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);
		if ( $existing ) {
			// Fill only fields that are missing (e.g. added in a later theme version).
			foreach ( $course['meta'] as $key => $value ) {
				if ( ! metadata_exists( 'post', $existing[0], $key ) ) {
					update_post_meta( $existing[0], $key, $value );
				}
			}
			continue;
		}

		$post_id = wp_insert_post(
			array(
				'post_type'    => 'course',
				'post_status'  => 'publish',
				'post_title'   => $course['title'],
				'post_excerpt' => $course['description'],
				'menu_order'   => $order + 1,
				'meta_input'   => $course['meta'],
			),
			true
		);

		if ( is_wp_error( $post_id ) ) {
			return; // Leave the flag unset so the next activation can try again.
		}
	}

	update_option( ALEX_RIVERA_SEED_OPTION, ALEX_RIVERA_VERSION, false );
}
add_action( 'after_switch_theme', 'alex_rivera_seed' );
add_action( 'admin_init', 'alex_rivera_seed' ); // Picks up a theme update without re-activating.
