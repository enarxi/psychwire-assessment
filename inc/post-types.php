<?php
/**
 * The Course post type and its meta fields.
 *
 * Courses are ordinary posts so an editor can add, edit or reorder them in the admin
 * without touching code. The front page lists them with a Query Loop, and the meta
 * values reach the page through the Block Bindings API (no custom block, no JS).
 *
 * @package psychwire-assessment
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers the `course` post type and its meta.
 */
function alex_rivera_register_course(): void {
	register_post_type(
		'course',
		array(
			'labels'              => array(
				'name'          => __( 'Courses', 'psychwire-assessment' ),
				'singular_name' => __( 'Course', 'psychwire-assessment' ),
				'add_new_item'  => __( 'Add New Course', 'psychwire-assessment' ),
				'edit_item'     => __( 'Edit Course', 'psychwire-assessment' ),
				'menu_name'     => __( 'Courses', 'psychwire-assessment' ),
			),
			'public'              => false,  // No single course pages: the one-page site lists them.
			'show_ui'             => true,
			'show_in_rest'        => true,   // Needed by the block editor and Block Bindings.
			'menu_icon'           => 'dashicons-welcome-learn-more',
			'menu_position'       => 20,
			'supports'            => array( 'title', 'excerpt', 'custom-fields', 'page-attributes' ),
			'has_archive'         => false,
			'rewrite'             => false,
			'exclude_from_search' => true,
		)
	);

	foreach ( alex_rivera_course_fields() as $key => $field ) {
		register_post_meta(
			'course',
			$key,
			array(
				'type'              => $field['type'],
				'label'             => $field['label'],
				'description'       => $field['schema'],
				'single'            => true,
				'default'           => '',
				'show_in_rest'      => true,
				'sanitize_callback' => $field['sanitize'],
				'auth_callback'     => static fn(): bool => current_user_can( 'edit_posts' ),
			)
		);
	}
}
add_action( 'init', 'alex_rivera_register_course' );

/**
 * A course "permalink" is its course_link meta, so the Post Title block links there.
 *
 * Courses have no single pages of their own (public => false).
 *
 * @param string  $link Default link.
 * @param WP_Post $post Post object.
 * @return string
 */
function alex_rivera_course_link( string $link, WP_Post $post ): string {
	if ( 'course' !== $post->post_type ) {
		return $link;
	}
	$course_link = (string) get_post_meta( $post->ID, 'course_link', true );
	return '' !== $course_link ? $course_link : '#';
}
add_filter( 'post_type_link', 'alex_rivera_course_link', 10, 2 );

/**
 * Lets the Query Loop list courses.
 *
 * Core only honours a Query Loop's post type when that type is publicly viewable.
 * Courses are deliberately not (no single pages), so restore the type here, for
 * Query Loops that ask for courses and nothing else.
 *
 * @param array    $query Query vars built from the block.
 * @param WP_Block $block The Query Loop's Post Template block.
 * @return array
 */
function alex_rivera_query_courses( array $query, WP_Block $block ): array {
	if ( 'course' === ( $block->context['query']['postType'] ?? '' ) ) {
		$query['post_type']   = 'course';
		$query['post_status'] = 'publish';
	}
	return $query;
}
add_filter( 'query_loop_block_query_vars', 'alex_rivera_query_courses', 10, 2 );
