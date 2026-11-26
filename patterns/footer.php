<?php
/**
 * Title: Footer
 * Slug: psychwire-assessment/footer
 * Categories: footer
 * Inserter: no
 * Description: Her name, title and email on the left; a "Sections" column with the page links on the right.
 *
 * @package psychwire-assessment
 */

defined( 'ABSPATH' ) || exit;

$alex_rivera = alex_rivera_person();
?>
<!-- wp:group {"className":"ar-footer","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"top"},"style":{"spacing":{"blockGap":"var:preset|spacing|50"}}} -->
<div class="wp-block-group ar-footer">
	<!-- wp:group {"className":"ar-footer__identity","layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
	<div class="wp-block-group ar-footer__identity">
		<!-- wp:paragraph {"className":"ar-footer__name"} -->
		<p class="ar-footer__name"><?php echo esc_html( $alex_rivera['name'] ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph {"className":"ar-footer__role"} -->
		<p class="ar-footer__role"><?php echo esc_html( $alex_rivera['job_title'] ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph {"className":"ar-footer__email"} -->
		<p class="ar-footer__email"><a class="ar-email-link" href="<?php echo esc_url( 'mailto:' . $alex_rivera['email'] ); ?>"><?php echo esc_html( $alex_rivera['email'] ); ?></a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"ar-footer__sections","layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
	<div class="wp-block-group ar-footer__sections">
		<!-- wp:paragraph {"className":"ar-footer__title"} -->
		<p class="ar-footer__title" id="footer-sections-title"><?php esc_html_e( 'Sections', 'psychwire-assessment' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:navigation {"overlayMenu":"never","ariaLabel":"Footer","layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"0"}}} -->
			<!-- wp:navigation-link {"label":"About","url":"#about","kind":"custom","isTopLevelLink":true} /-->
			<!-- wp:navigation-link {"label":"Courses","url":"#courses","kind":"custom","isTopLevelLink":true} /-->
			<!-- wp:navigation-link {"label":"Contact","url":"#contact","kind":"custom","isTopLevelLink":true} /-->
		<!-- /wp:navigation -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
