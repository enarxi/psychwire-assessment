<?php
/**
 * Title: About
 * Slug: psychwire-assessment/about
 * Categories: text
 * Inserter: no
 * Description: The bio. Heading in a narrow left column, bio in a wide right column, so the
 * section uses the full width while lines stay easy to read (Styler T4). Stacks on phones.
 *
 * @package psychwire-assessment
 */

defined( 'ABSPATH' ) || exit;

$alex_rivera = alex_rivera_person();
?>
<!-- wp:group {"tagName":"section","anchor":"about","className":"ar-about","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"0"}}},"layout":{"type":"constrained","contentSize":"66rem"}} -->
<section class="wp-block-group ar-about" id="about" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:0">
	<!-- wp:columns {"className":"ar-about__columns","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50","top":"var:preset|spacing|30"}}}} -->
	<div class="wp-block-columns ar-about__columns">
		<!-- wp:column {"width":"30%"} -->
		<div class="wp-block-column" style="flex-basis:30%">
			<!-- wp:heading {"anchor":"about-title"} -->
			<h2 class="wp-block-heading" id="about-title"><?php esc_html_e( 'About', 'psychwire-assessment' ); ?></h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"70%"} -->
		<div class="wp-block-column" style="flex-basis:70%">
			<!-- wp:paragraph {"className":"ar-about__bio"} -->
			<p class="ar-about__bio"><?php echo esc_html( $alex_rivera['bio'] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->
