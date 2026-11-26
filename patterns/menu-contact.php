<?php
/**
 * Title: Menu contact
 * Slug: psychwire-assessment/menu-contact
 * Categories: call-to-action
 * Inserter: no
 * Description: Her email button at the foot of the phone menu drawer, within thumb reach.
 *
 * @package psychwire-assessment
 */

defined( 'ABSPATH' ) || exit;

$alex_rivera = alex_rivera_person();
?>
<!-- wp:buttons {"className":"ar-drawer__contact"} -->
<div class="wp-block-buttons ar-drawer__contact">
	<!-- wp:button {"className":"ar-email"} -->
	<div class="wp-block-button ar-email"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( 'mailto:' . $alex_rivera['email'] ); ?>"><?php echo esc_html( $alex_rivera['email'] ); ?></a></div>
	<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
