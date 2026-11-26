<?php
/**
 * Small server-side tweaks to core block output.
 *
 * @package psychwire-assessment
 */

defined( 'ABSPATH' ) || exit;

/**
 * Names each page section after its heading for assistive tech.
 *
 * A Group block rendered as <section id="x"> gets aria-labelledby="x-title" when the
 * section contains a heading with that id. Keeps patterns plain core blocks.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 * @return string
 */
function alex_rivera_label_sections( string $block_content, array $block ): string {
	if ( 'section' !== ( $block['attrs']['tagName'] ?? '' ) ) {
		return $block_content;
	}

	$section_id = (string) ( $block['attrs']['anchor'] ?? '' );
	if ( '' === $section_id || ! str_contains( $block_content, 'id="' . $section_id . '-title"' ) ) {
		return $block_content;
	}

	$processor = new WP_HTML_Tag_Processor( $block_content );
	if ( $processor->next_tag( 'section' ) ) {
		$processor->set_attribute( 'aria-labelledby', $section_id . '-title' );
	}
	return $processor->get_updated_html();
}
add_filter( 'render_block_core/group', 'alex_rivera_label_sections', 10, 2 );

/**
 * Adds size and loading hints to the hero photo when it renders.
 *
 * The photo is a theme file, not a Media Library image, so core adds no width/height or
 * fetchpriority to it. Adding them in the saved block markup would make the Image block
 * invalid in the editor, so they are added here, on output only.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 * @return string
 */
function alex_rivera_hero_image_attributes( string $block_content, array $block ): string {
	if ( ! str_contains( (string) ( $block['attrs']['className'] ?? '' ), 'ar-hero__photo' ) ) {
		return $block_content;
	}

	$person    = alex_rivera_person();
	$processor = new WP_HTML_Tag_Processor( $block_content );
	if ( $processor->next_tag( 'img' ) ) {
		$processor->set_attribute( 'width', (string) $person['hero_width'] );   // Reserves space: no layout shift.
		$processor->set_attribute( 'height', (string) $person['hero_height'] );
		$processor->set_attribute( 'fetchpriority', 'high' );                  // Largest image above the fold.
		$processor->set_attribute( 'decoding', 'async' );
		$processor->remove_attribute( 'loading' );                             // Never lazy-load the hero.
	}
	return $processor->get_updated_html();
}
add_filter( 'render_block_core/image', 'alex_rivera_hero_image_attributes', 10, 2 );

/**
 * Registers the "Course details" Block Bindings source.
 *
 * Core's post-meta source only returns meta for publicly viewable posts, and courses
 * have no public single pages. This source reads only the course fields defined in
 * inc/config.php, only from published courses, so nothing else can be exposed.
 */
function alex_rivera_register_binding_source(): void {
	register_block_bindings_source(
		'psychwire-assessment/course',
		array(
			'label'              => __( 'Course details', 'psychwire-assessment' ),
			'uses_context'       => array( 'postId', 'postType' ),
			'get_value_callback' => 'alex_rivera_course_binding_value',
		)
	);
}
add_action( 'init', 'alex_rivera_register_binding_source' );

/**
 * Returns one course field for a bound block.
 *
 * @param array    $source_args    Binding args, e.g. array( 'key' => 'course_length' ).
 * @param WP_Block $block_instance The bound block.
 * @return string|null Escaped value, or null to leave the block's own content.
 */
function alex_rivera_course_binding_value( array $source_args, WP_Block $block_instance ): ?string {
	$key     = (string) ( $source_args['key'] ?? '' );
	$post_id = (int) ( $block_instance->context['postId'] ?? 0 );

	if ( ! $post_id || ! array_key_exists( $key, alex_rivera_course_fields() ) ) {
		return null;
	}
	if ( 'course' !== get_post_type( $post_id ) || 'publish' !== get_post_status( $post_id ) ) {
		return null;
	}

	return esc_html( (string) get_post_meta( $post_id, $key, true ) );
}
