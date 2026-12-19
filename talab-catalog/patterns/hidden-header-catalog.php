<?php
/**
 * Title: Full catalog header
 * Slug: talab-catalog/hidden-header-catalog
 * Inserter: no
 *
 * @package Talab_Catalog
 */

$talab_catalog_shop_url = function_exists( 'talab_catalog_get_shop_url' ) ? talab_catalog_get_shop_url() : '';
?>
<!-- wp:group {"className":"tc-header-sticky","backgroundColor":"base","style":{"border":{"bottom":{"color":"var:preset|color|outline","width":"1px"}},"spacing":{"padding":{"top":"0.85rem","bottom":"0.85rem","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group tc-header-sticky has-base-background-color has-background" style="border-bottom-color:var(--wp--preset--color--outline);border-bottom-width:1px;padding-top:0.85rem;padding-right:var(--wp--preset--spacing--40);padding-bottom:0.85rem;padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"},"style":{"spacing":{"blockGap":"1rem"}}} -->
	<div class="wp-block-group">
		<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"},"style":{"spacing":{"blockGap":"0.7rem"}}} -->
		<div class="wp-block-group">
			<!-- wp:site-logo {"width":40,"shouldSyncIcon":true} /-->
			<!-- wp:site-title {"level":0} /-->
		</div>
		<!-- /wp:group -->

		<!-- wp:navigation {"layout":{"type":"flex","justifyContent":"center","orientation":"horizontal"}} /-->

		<!-- wp:group {"className":"tc-header-actions","layout":{"type":"flex","flexWrap":"nowrap"},"style":{"spacing":{"blockGap":"0.6rem"}}} -->
		<div class="wp-block-group tc-header-actions">
			<?php if ( '' !== $talab_catalog_shop_url ) : ?>
			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"style":{"spacing":{"padding":{"top":"0.52rem","bottom":"0.52rem","left":"1.15rem","right":"1.15rem"}}},"fontSize":"small"} -->
				<div class="wp-block-button has-custom-font-size has-small-font-size"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $talab_catalog_shop_url ); ?>" style="padding-top:0.52rem;padding-right:1.15rem;padding-bottom:0.52rem;padding-left:1.15rem"><?php echo esc_html__( 'Browse catalog', 'talab-catalog' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
			<?php endif; ?>
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
