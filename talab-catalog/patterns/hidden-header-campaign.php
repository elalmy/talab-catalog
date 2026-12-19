<?php
/**
 * Title: Campaign header (minimal)
 * Slug: talab-catalog/hidden-header-campaign
 * Inserter: no
 *
 * @package Talab_Catalog
 */

$talab_catalog_home_url = home_url( '/' );
?>
<!-- wp:group {"className":"tc-header-sticky","backgroundColor":"base","style":{"border":{"bottom":{"color":"var:preset|color|outline","width":"1px"}},"spacing":{"padding":{"top":"0.75rem","bottom":"0.75rem","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1140px"}} -->
<div class="wp-block-group tc-header-sticky has-base-background-color has-background" style="border-bottom-color:var(--wp--preset--color--outline);border-bottom-width:1px;padding-top:0.75rem;padding-right:var(--wp--preset--spacing--40);padding-bottom:0.75rem;padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"}} -->
	<div class="wp-block-group">
		<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"},"style":{"spacing":{"blockGap":"0.65rem"}}} -->
		<div class="wp-block-group">
			<!-- wp:site-logo {"width":36,"shouldSyncIcon":true} /-->
			<!-- wp:site-title {"level":0,"fontSize":"medium"} /-->
		</div>
		<!-- /wp:group -->

		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button {"className":"is-style-outline","style":{"spacing":{"padding":{"top":"0.45rem","bottom":"0.45rem","left":"1rem","right":"1rem"}}},"fontSize":"small"} -->
			<div class="wp-block-button has-custom-font-size is-style-outline has-small-font-size"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $talab_catalog_home_url ); ?>" style="padding-top:0.45rem;padding-right:1rem;padding-bottom:0.45rem;padding-left:1rem"><?php echo esc_html__( 'Back to home', 'talab-catalog' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
