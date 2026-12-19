<?php
/**
 * Title: Minimal footer
 * Slug: talab-catalog/hidden-footer-minimal
 * Inserter: no
 *
 * @package Talab_Catalog
 */
?>
<!-- wp:group {"backgroundColor":"surface","style":{"border":{"top":{"color":"var:preset|color|outline","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1140px"}} -->
<div class="wp-block-group has-surface-background-color has-background" style="border-top-color:var(--wp--preset--color--outline);border-top-width:1px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:group {"layout":{"type":"flex","justifyContent":"center","flexWrap":"wrap"},"textColor":"muted","fontSize":"small","style":{"spacing":{"blockGap":"0.4rem"}}} -->
	<div class="wp-block-group has-muted-color has-text-color has-small-font-size">
		<!-- wp:paragraph {"fontSize":"small"} -->
		<p class="has-small-font-size">© <?php echo esc_html( gmdate( 'Y' ) ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:site-title {"level":0,"isLink":false,"fontSize":"small"} /-->
		<!-- wp:paragraph {"fontSize":"small"} -->
		<p class="has-small-font-size"><?php echo esc_html__( '· All rights reserved.', 'talab-catalog' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
