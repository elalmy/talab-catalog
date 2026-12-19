<?php
/**
 * Title: Auto parts: Featured sample parts
 * Slug: talab-catalog/auto-parts-list
 * Categories: talab-catalog-auto
 * Description: Three sample spare-part cards displaying LTR part numbers, manufacturer label, availability tag, and quotation anchor. Replace with the Live WooCommerce products grid when using WooCommerce.
 *
 * @package Talab_Catalog
 */

$talab_catalog_shop_url = function_exists( 'talab_catalog_get_shop_url' ) ? talab_catalog_get_shop_url() : '';
?>
<!-- wp:group {"align":"full","backgroundColor":"base","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull has-base-background-color has-background" id="auto-featured-parts" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:group {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}},"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group" style="margin-bottom:var(--wp--preset--spacing--40)">
		<!-- wp:group {"style":{"spacing":{"blockGap":"0.3rem"}},"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:heading {"level":2} -->
			<h2 class="wp-block-heading"><?php echo esc_html__( 'Sample featured parts', 'talab-catalog' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"muted"} -->
			<p class="has-muted-color has-text-color"><?php echo esc_html__( 'Sample entries showing code, manufacturer, and stock status. Replace with your own items or a live WooCommerce grid.', 'talab-catalog' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<?php if ( '' !== $talab_catalog_shop_url ) : ?>
		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button {"className":"is-style-outline","fontSize":"small"} -->
			<div class="wp-block-button has-custom-font-size is-style-outline has-small-font-size"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $talab_catalog_shop_url ); ?>"><?php echo esc_html__( 'Open full catalog', 'talab-catalog' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
		<?php endif; ?>
	</div>
	<!-- /wp:group -->

	<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-columns">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-catalog-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","right":"var:preset|spacing|30","bottom":"var:preset|spacing|40","left":"var:preset|spacing|30"},"blockGap":"0.65rem"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group is-style-catalog-card" style="padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--30)">
				<!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"is-style-catalog-frame"} -->
				<figure class="wp-block-image size-large is-style-catalog-frame"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/auto-hero-clutch.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Complete clutch kit sample item', 'talab-catalog' ); ?>"/></figure>
				<!-- /wp:image -->
				<!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"}} -->
				<div class="wp-block-group">
					<!-- wp:paragraph {"className":"is-style-sku-code","fontSize":"small"} -->
					<p class="is-style-sku-code has-small-font-size">DEMO-CL01</p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph {"className":"is-style-badge-soft","fontSize":"small"} -->
					<p class="is-style-badge-soft has-small-font-size"><?php echo esc_html__( 'In stock', 'talab-catalog' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
				<!-- wp:heading {"level":3,"fontSize":"large"} -->
				<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Complete clutch kit (3 pieces)', 'talab-catalog' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
				<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html__( 'Manufacturer: Sample Aftermarket · Unit: Set', 'talab-catalog' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size"><strong><?php echo esc_html__( 'Price on request', 'talab-catalog' ); ?></strong></p>
				<!-- /wp:paragraph -->
				<!-- wp:buttons -->
				<div class="wp-block-buttons">
					<!-- wp:button {"width":100,"fontSize":"small"} -->
					<div class="wp-block-button has-custom-width wp-block-button__width-100 has-custom-font-size has-small-font-size"><a class="wp-block-button__link wp-element-button" href="#catalog-inquiry"><?php echo esc_html__( 'Add to quote request', 'talab-catalog' ); ?></a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-catalog-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","right":"var:preset|spacing|30","bottom":"var:preset|spacing|40","left":"var:preset|spacing|30"},"blockGap":"0.65rem"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group is-style-catalog-card" style="padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--30)">
				<!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"is-style-catalog-frame"} -->
				<figure class="wp-block-image size-large is-style-catalog-frame"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/auto-cat-suspension.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Front shock absorber sample item', 'talab-catalog' ); ?>"/></figure>
				<!-- /wp:image -->
				<!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"}} -->
				<div class="wp-block-group">
					<!-- wp:paragraph {"className":"is-style-sku-code","fontSize":"small"} -->
					<p class="is-style-sku-code has-small-font-size">DEMO-SH02</p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph {"className":"is-style-badge-soft","fontSize":"small"} -->
					<p class="is-style-badge-soft has-small-font-size"><?php echo esc_html__( 'In stock', 'talab-catalog' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
				<!-- wp:heading {"level":3,"fontSize":"large"} -->
				<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Front gas shock absorber', 'talab-catalog' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
				<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html__( 'Manufacturer: Sample Aftermarket · Unit: Piece', 'talab-catalog' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size"><strong><?php echo esc_html__( 'Price on request', 'talab-catalog' ); ?></strong></p>
				<!-- /wp:paragraph -->
				<!-- wp:buttons -->
				<div class="wp-block-buttons">
					<!-- wp:button {"width":100,"fontSize":"small"} -->
					<div class="wp-block-button has-custom-width wp-block-button__width-100 has-custom-font-size has-small-font-size"><a class="wp-block-button__link wp-element-button" href="#catalog-inquiry"><?php echo esc_html__( 'Add to quote request', 'talab-catalog' ); ?></a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-catalog-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","right":"var:preset|spacing|30","bottom":"var:preset|spacing|40","left":"var:preset|spacing|30"},"blockGap":"0.65rem"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group is-style-catalog-card" style="padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--30)">
				<!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"is-style-catalog-frame"} -->
				<figure class="wp-block-image size-large is-style-catalog-frame"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/auto-cat-brakes.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Front ceramic brake pad set sample item', 'talab-catalog' ); ?>"/></figure>
				<!-- /wp:image -->
				<!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"}} -->
				<div class="wp-block-group">
					<!-- wp:paragraph {"className":"is-style-sku-code","fontSize":"small"} -->
					<p class="is-style-sku-code has-small-font-size">DEMO-BRK-FR-2026-04A</p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph {"className":"is-style-badge-outline","fontSize":"small"} -->
					<p class="is-style-badge-outline has-small-font-size"><?php echo esc_html__( 'Check stock', 'talab-catalog' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
				<!-- wp:heading {"level":3,"fontSize":"large"} -->
				<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Front ceramic brake pads', 'talab-catalog' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
				<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html__( 'Manufacturer: Sample OEM-Grade · Unit: Set', 'talab-catalog' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size"><strong><?php echo esc_html__( 'Price on request', 'talab-catalog' ); ?></strong></p>
				<!-- /wp:paragraph -->
				<!-- wp:buttons -->
				<div class="wp-block-buttons">
					<!-- wp:button {"width":100,"fontSize":"small"} -->
					<div class="wp-block-button has-custom-width wp-block-button__width-100 has-custom-font-size has-small-font-size"><a class="wp-block-button__link wp-element-button" href="#catalog-inquiry"><?php echo esc_html__( 'Add to quote request', 'talab-catalog' ); ?></a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
