<?php
/**
 * Title: CTA Banner
 * Slug: solarpro/cta-banner
 * Categories: featured, call-to-action
 * Description: Highlighted call-to-action using SolarPro tokens.
 *
 * @package SolarPro
 */
?>
<!-- wp:group {"align":"full","className":"solarpro-cta-banner","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl","left":"var:preset|spacing|md","right":"var:preset|spacing|md"}},"color":{"background":"var:preset|color|ink"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull solarpro-cta-banner has-ink-background-color has-background" style="padding-top:var(--wp--preset--spacing--xl);padding-right:var(--wp--preset--spacing--md);padding-bottom:var(--wp--preset--spacing--xl);padding-left:var(--wp--preset--spacing--md)">
	<!-- wp:heading {"textAlign":"center","textColor":"sand","fontSize":"x-large"} -->
	<h2 class="wp-block-heading has-text-align-center has-sand-color has-text-color has-x-large-font-size">Ready to go solar?</h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","textColor":"sand"} -->
	<p class="has-text-align-center has-sand-color has-text-color">Get a clear assessment of your roof, usage, and savings potential.</p>
	<!-- /wp:paragraph -->

	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
	<div class="wp-block-buttons">
		<!-- wp:button {"backgroundColor":"sun","textColor":"ink"} -->
		<div class="wp-block-button"><a class="wp-block-button__link has-ink-color has-sun-background-color has-text-color has-background wp-element-button">Book a consult</a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
