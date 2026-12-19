<?php
/**
 * Title: Product layout: Wholesale supplies
 * Slug: talab-catalog/product-detail-wholesale
 * Categories: talab-catalog-product
 * Template Types: single-product
 * Description: Dynamic WooCommerce single-product layout tailored for wholesale packaging items with SKU prominence, packing details, and ordering notes.
 *
 * @package Talab_Catalog
 */
?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<main class="wp-block-group" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:woocommerce/breadcrumbs /-->
	<!-- wp:woocommerce/store-notices /-->

	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"},"margin":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|50"}}}} -->
	<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--30);margin-bottom:var(--wp--preset--spacing--50)">
		<!-- wp:column {"width":"42%"} -->
		<div class="wp-block-column" style="flex-basis:42%">
			<!-- wp:woocommerce/product-image-gallery /-->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"58%"} -->
		<div class="wp-block-column" style="flex-basis:58%">
			<!-- wp:paragraph {"className":"is-style-badge-soft","fontSize":"small"} -->
			<p class="is-style-badge-soft has-small-font-size"><?php echo esc_html__( 'Wholesale supply · Ordered by carton', 'talab-catalog' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:woocommerce/product-sku {"fontSize":"small"} /-->
			<!-- wp:post-title {"level":1,"__woocommerceNamespace":"woocommerce/product-title"} /-->
			<!-- wp:woocommerce/product-stock-indicator /-->
			<!-- wp:woocommerce/product-price {"fontSize":"x-large"} /-->
			<!-- wp:post-excerpt {"__woocommerceNamespace":"woocommerce/product-summary","excerptLength":120} /-->
			<!-- wp:woocommerce/add-to-cart-form /-->
			<!-- wp:woocommerce/product-meta /-->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:woocommerce/product-details {"align":"wide"} /-->
	<!-- wp:pattern {"slug":"talab-catalog/wholesale-supply-terms"} /-->
</main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
