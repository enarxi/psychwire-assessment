<?php
/**
 * Single source of truth for the site's fixed content and the course data model.
 *
 * The page patterns, the seeder and the JSON-LD all read from here, so the visible
 * page and the structured data cannot drift apart. Content is the supplied brief, verbatim.
 *
 * @package psychwire-assessment
 */

defined( 'ABSPATH' ) || exit;

/**
 * Details about Dr Alex Rivera.
 *
 * @return array{name:string, job_title:string, bio:string, email:string, locality:string, region:string, country:string, knows_about:string, image:string, image_alt:string, image_width:int, image_height:int, hero_image:string, hero_width:int, hero_height:int}
 */
function alex_rivera_person(): array {
	return array(
		'name'         => 'Dr Alex Rivera',
		'job_title'    => 'Clinical Psychologist and Trainer',
		'bio'          => 'Dr Alex Rivera is a clinical psychologist based in Sydney, Australia. For the past 12 years she has trained psychologists, counsellors and social workers in Acceptance and Commitment Therapy, a practical approach that helps people handle difficult thoughts and feelings and act on what matters to them.',
		'email'        => 'hello@example.com',
		'locality'     => 'Sydney',
		'region'       => 'NSW',
		'country'      => 'AU',
		'knows_about'  => 'Acceptance and Commitment Therapy',
		'image'        => 'assets/images/alex-rivera.webp',
		'image_alt'    => 'Dr Alex Rivera smiling, wearing a grey blazer, standing by an office window.',
		'image_width'  => 640,
		'image_height' => 800,
		// Same photo with the background removed, for the hero band. The original above
		// stays for Open Graph and JSON-LD, where a transparent image can show on black.
		'hero_image'   => 'assets/images/alex-rivera-cutout.webp',
		'hero_width'   => 432,
		'hero_height'  => 698,
	);
}

/**
 * Meta fields stored on each Course post.
 *
 * One definition drives register_post_meta(), sanitising, the seeder and the JSON-LD.
 *
 * @return array<string, array{label:string, type:string, sanitize:callable, schema:string}>
 */
function alex_rivera_course_fields(): array {
	return array(
		'course_hours'     => array(
			'label'    => __( 'Hours (shown in italics)', 'psychwire-assessment' ),
			'type'     => 'string',
			'sanitize' => 'sanitize_text_field',
			'schema'   => 'Plain text, e.g. "6 hours" or "1.5 hours a month".',
		),
		'course_mode'      => array(
			'label'    => __( 'Delivery (shown as a badge)', 'psychwire-assessment' ),
			'type'     => 'string',
			'sanitize' => 'sanitize_text_field',
			'schema'   => 'Plain text, e.g. "online".',
		),
		'course_link'      => array(
			'label'    => __( 'Course link', 'psychwire-assessment' ),
			'type'     => 'string',
			'sanitize' => 'alex_rivera_sanitize_course_link',
			'schema'   => 'URL or "#" while the course page does not exist yet.',
		),
		'course_duration'  => array(
			'label'    => __( 'Duration (ISO 8601)', 'psychwire-assessment' ),
			'type'     => 'string',
			'sanitize' => 'sanitize_text_field',
			'schema'   => 'ISO 8601 duration for structured data, e.g. "PT6H".',
		),
		'course_frequency' => array(
			'label'    => __( 'Repeat frequency (ISO 8601)', 'psychwire-assessment' ),
			'type'     => 'string',
			'sanitize' => 'sanitize_text_field',
			'schema'   => 'Only for repeating courses, e.g. "P1M" for monthly. Empty otherwise.',
		),
	);
}

/**
 * Starter courses, from the brief.
 *
 * The brief's "Length" column (e.g. "6 hours, online") is stored as two fields with the
 * same words, hours and delivery mode, so the page can show the mode as a badge.
 *
 * @return array<int, array{title:string, description:string, meta:array<string,string>}>
 */
function alex_rivera_starter_courses(): array {
	return array(
		array(
			'title'       => 'Introduction to Acceptance and Commitment Therapy',
			'description' => 'The core ideas and skills, for practitioners new to the approach.',
			'meta'        => array(
				'course_hours'     => '6 hours',
				'course_mode'      => 'online',
				'course_link'      => '#',
				'course_duration'  => 'PT6H',
				'course_frequency' => '',
			),
		),
		array(
			'title'       => 'Acceptance and Commitment Therapy for Anxiety',
			'description' => 'How to apply the approach with clients experiencing anxiety.',
			'meta'        => array(
				'course_hours'     => '4 hours',
				'course_mode'      => 'online',
				'course_link'      => '#',
				'course_duration'  => 'PT4H',
				'course_frequency' => '',
			),
		),
		array(
			'title'       => 'Acceptance and Commitment Therapy Supervision',
			'description' => 'Monthly group sessions to discuss cases and build confidence.',
			'meta'        => array(
				'course_hours'     => '1.5 hours a month',
				'course_mode'      => 'online',
				'course_link'      => '#',
				'course_duration'  => 'PT1H30M',
				'course_frequency' => 'P1M',
			),
		),
	);
}

/**
 * Allows a real URL or a bare "#" placeholder.
 *
 * @param mixed $value Raw value.
 * @return string
 */
function alex_rivera_sanitize_course_link( $value ): string {
	$value = trim( (string) $value );
	if ( '#' === $value ) {
		return '#';
	}
	return esc_url_raw( $value );
}
