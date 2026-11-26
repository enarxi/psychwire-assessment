<?php
/**
 * Title: Courses
 * Slug: psychwire-assessment/courses
 * Categories: query
 * Inserter: no
 * Description: Lists the Course posts. Hours and delivery mode come from course meta through the Block Bindings API (source "psychwire-assessment/course", see inc/blocks.php).
 * In the HTML the hours come before the badge, so screen readers hear "6 hours, online" as in the brief; CSS shows the badge first.
 *
 * @package psychwire-assessment
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","anchor":"courses","className":"ar-courses","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"0"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained","contentSize":"66rem"}} -->
<section class="wp-block-group ar-courses" id="courses" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:0">
	<!-- wp:heading {"anchor":"courses-title"} -->
	<h2 class="wp-block-heading" id="courses-title"><?php esc_html_e( 'Courses', 'psychwire-assessment' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:query {"queryId":2,"query":{"perPage":20,"pages":0,"offset":0,"postType":"course","order":"asc","orderBy":"menu_order","inherit":false}} -->
	<div class="wp-block-query">
		<!-- wp:post-template {"className":"ar-course-list","layout":{"type":"grid","minimumColumnWidth":"16rem"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
			<!-- wp:group {"tagName":"article","className":"ar-course","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","orientation":"vertical"}} -->
			<article class="wp-block-group ar-course">
				<!-- wp:post-title {"level":3,"isLink":true} /-->

				<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"psychwire-assessment/course","args":{"key":"course_hours"}}}},"className":"ar-course__hours"} -->
				<p class="ar-course__hours"></p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"psychwire-assessment/course","args":{"key":"course_mode"}}}},"className":"ar-course__badge"} -->
				<p class="ar-course__badge"></p>
				<!-- /wp:paragraph -->

				<!-- wp:post-excerpt {"excerptLength":60} /-->
			</article>
			<!-- /wp:group -->
		<!-- /wp:post-template -->
	</div>
	<!-- /wp:query -->
</section>
<!-- /wp:group -->
