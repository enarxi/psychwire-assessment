<?php
/**
 * Title: Contact
 * Slug: psychwire-assessment/contact
 * Categories: call-to-action
 * Inserter: no
 * Description: Her email, written as in the brief ("Email: hello@example.com"), linked with mailto.
 *
 * @package psychwire-assessment
 */

defined( 'ABSPATH' ) || exit;

$alex_rivera = alex_rivera_person();
?>
<!-- wp:group {"tagName":"section","anchor":"contact","className":"ar-contact","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained","contentSize":"66rem"}} -->
<section class="wp-block-group ar-contact" id="contact" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
	<!-- wp:heading {"anchor":"contact-title"} -->
	<h2 class="wp-block-heading" id="contact-title"><?php esc_html_e( 'Contact', 'psychwire-assessment' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"className":"ar-contact__email"} -->
	<p class="ar-contact__email"><?php esc_html_e( 'Email:', 'psychwire-assessment' ); ?> <a class="ar-email-link" href="<?php echo esc_url( 'mailto:' . $alex_rivera['email'] ); ?>"><?php echo esc_html( $alex_rivera['email'] ); ?></a></p>
	<!-- /wp:paragraph -->
</section>
<!-- /wp:group -->
