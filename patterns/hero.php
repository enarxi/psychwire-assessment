<?php
/**
 * Title: Hero
 * Slug: psychwire-assessment/hero
 * Categories: text
 * Inserter: no
 * Description: Full-width band with a cut-out photo on the left and her name and title on the right.
 *
 * The text column comes first in the HTML, so screen readers and phones get the name
 * before the photo; CSS puts the photo on the left from tablet width up.
 *
 * Photo: Christina @ wocintechchat.com on Unsplash (unsplash.com/photos/0Zx1bDv5BNY),
 * background removed. Free under the Unsplash licence; credited here and in the README.
 *
 * @package psychwire-assessment
 */

defined( 'ABSPATH' ) || exit;

$alex_rivera = alex_rivera_person();
?>
<!-- wp:group {"tagName":"section","anchor":"intro","align":"full","className":"ar-hero","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"0"}}},"layout":{"type":"constrained","contentSize":"66rem"}} -->
<section class="wp-block-group alignfull ar-hero" id="intro" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:0">
	<!-- wp:columns {"className":"ar-hero__columns","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50","top":"var:preset|spacing|50"}}}} -->
	<div class="wp-block-columns ar-hero__columns">
		<!-- wp:column {"verticalAlignment":"center","width":"50%","className":"ar-hero__text","style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
		<div class="wp-block-column is-vertically-aligned-center ar-hero__text" style="flex-basis:50%">
			<!-- wp:heading {"level":1,"anchor":"intro-title"} -->
			<h1 class="wp-block-heading" id="intro-title"><?php echo esc_html( $alex_rivera['name'] ); ?></h1>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"className":"ar-hero__role"} -->
			<p class="ar-hero__role"><?php echo esc_html( $alex_rivera['job_title'] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"bottom","width":"50%","className":"ar-hero__media"} -->
		<div class="wp-block-column is-vertically-aligned-bottom ar-hero__media" style="flex-basis:50%">
			<!-- wp:image {"width":"<?php echo (int) $alex_rivera['hero_width']; ?>px","height":"<?php echo (int) $alex_rivera['hero_height']; ?>px","sizeSlug":"full","linkDestination":"none","className":"ar-hero__photo"} -->
			<figure class="wp-block-image size-full is-resized ar-hero__photo"><img src="<?php echo esc_url( get_theme_file_uri( $alex_rivera['hero_image'] ) ); ?>" alt="<?php echo esc_attr( $alex_rivera['image_alt'] ); ?>" style="width:<?php echo (int) $alex_rivera['hero_width']; ?>px;height:<?php echo (int) $alex_rivera['hero_height']; ?>px"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->
