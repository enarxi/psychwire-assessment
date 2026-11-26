<?php
/**
 * SEO and AEO: meta description, canonical, Open Graph and JSON-LD.
 *
 * Written in the theme on purpose (the brief rules out plugins that clutter the admin).
 * Everything is built from inc/config.php and the Course posts, so the structured data
 * always matches what the page shows.
 *
 * @package psychwire-assessment
 */

defined( 'ABSPATH' ) || exit;

/**
 * Meta description for the front page: name, title and the first sentence of the bio.
 *
 * @return string
 */
function alex_rivera_meta_description(): string {
	$person         = alex_rivera_person();
	$first_sentence = strtok( $person['bio'], '.' ) . '.';
	return $person['name'] . ', ' . $person['job_title'] . '. ' . $first_sentence;
}

/**
 * Prints description, canonical and Open Graph tags on the front page.
 */
function alex_rivera_head_meta(): void {
	if ( ! is_front_page() ) {
		return;
	}

	$person      = alex_rivera_person();
	$url         = home_url( '/' );
	$description = alex_rivera_meta_description();
	$image       = get_theme_file_uri( $person['image'] );

	printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );

	// Core prints a canonical link only on singular views; the front page may be the posts index.
	if ( ! is_singular() ) {
		printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $url ) );
	}

	$og = array(
		'og:type'        => 'profile',
		'og:title'       => $person['name'] . ' – ' . $person['job_title'],
		'og:description' => $description,
		'og:url'         => $url,
		'og:image'       => $image,
		'og:image:alt'   => $person['image_alt'],
		'og:locale'      => 'en_AU',
	);
	foreach ( $og as $property => $content ) {
		printf( '<meta property="%s" content="%s">' . "\n", esc_attr( $property ), esc_attr( $content ) );
	}
	echo '<meta name="twitter:card" content="summary">' . "\n";
}
add_action( 'wp_head', 'alex_rivera_head_meta', 1 );

/**
 * Builds the JSON-LD graph: the WebSite, Dr Rivera as a Person, and one Course per Course post.
 *
 * @return array
 */
function alex_rivera_schema_graph(): array {
	$person    = alex_rivera_person();
	$home      = home_url( '/' );
	$person_id = $home . '#person';

	$graph = array(
		array(
			'@type'      => 'WebSite',
			'@id'        => $home . '#website',
			'url'        => $home,
			'name'       => $person['name'],
			'inLanguage' => 'en-AU',
			'about'      => array( '@id' => $person_id ),
		),
		array(
			'@type'           => 'Person',
			'@id'             => $person_id,
			'name'            => $person['name'],
			'honorificPrefix' => 'Dr',
			'jobTitle'        => $person['job_title'],
			'description'     => $person['bio'],
			'email'           => 'mailto:' . $person['email'],
			'url'             => $home,
			'image'           => get_theme_file_uri( $person['image'] ),
			'knowsAbout'      => $person['knows_about'],
			'address'         => array(
				'@type'           => 'PostalAddress',
				'addressLocality' => $person['locality'],
				'addressRegion'   => $person['region'],
				'addressCountry'  => $person['country'],
			),
		),
	);

	$courses = get_posts(
		array(
			'post_type'      => 'course',
			'post_status'    => 'publish',
			'posts_per_page' => 20,
			'orderby'        => 'menu_order',
			'order'          => 'ASC',
			'no_found_rows'  => true,
		)
	);

	foreach ( $courses as $course ) {
		$link      = (string) get_post_meta( $course->ID, 'course_link', true );
		$duration  = (string) get_post_meta( $course->ID, 'course_duration', true );
		$frequency = (string) get_post_meta( $course->ID, 'course_frequency', true );

		$instance = array(
			'@type'      => 'CourseInstance',
			'courseMode' => 'Online',
			'instructor' => array( '@id' => $person_id ),
		);
		if ( '' !== $duration && '' === $frequency ) {
			$instance['courseWorkload'] = $duration;
		}
		if ( '' !== $frequency ) {
			$instance['courseSchedule'] = array(
				'@type'           => 'Schedule',
				'repeatFrequency' => $frequency,
				'duration'        => $duration,
			);
		}

		$item = array(
			'@type'             => 'Course',
			'@id'               => $home . '#course-' . $course->post_name,
			'name'              => get_the_title( $course ),
			'description'       => wp_strip_all_tags( $course->post_excerpt ),
			'provider'          => array( '@id' => $person_id ),
			'inLanguage'        => 'en-AU',
			'hasCourseInstance' => $instance,
		);
		// "#" is a placeholder, not a real course page, so it is left out of the data.
		if ( '' !== $link && '#' !== $link ) {
			$item['url'] = $link;
		}

		$graph[] = $item;
	}

	return array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);
}

/**
 * Prints the JSON-LD script on the front page.
 */
function alex_rivera_print_schema(): void {
	if ( ! is_front_page() ) {
		return;
	}
	$json = wp_json_encode(
		alex_rivera_schema_graph(),
		JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP
	);
	if ( false === $json ) {
		return;
	}
	echo '<script type="application/ld+json">' . $json . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON encoded with JSON_HEX_TAG, safe inside a script element.
}
add_action( 'wp_head', 'alex_rivera_print_schema', 20 );
