<?php
/**
 * Title: Custom furniture: Wide collection showcase
 * Slug: talab-catalog/furniture-collection
 * Categories: talab-catalog-furniture
 * Description: Two-column wide photo showcase with minimal card text and “Request price by size” actions. Replace with a live WooCommerce grid filtered by your furniture category.
 *
 * @package Talab_Catalog
 */
?>
<!-- wp:group {"align":"full","backgroundColor":"base","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull has-base-background-color has-background" id="furniture-collection" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:group {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"680px"}} -->
	<div class="wp-block-group" style="margin-bottom:var(--wp--preset--spacing--50)">
		<!-- wp:heading {"level":2} -->
		<h2 class="wp-block-heading"><?php echo esc_html__( 'Selected designs', 'talab-catalog' ); ?></h2>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"textColor":"muted"} -->
		<p class="has-muted-color has-text-color"><?php echo esc_html__( 'Wide photography with only the essential dimensions. Add color and width options as registered WooCommerce product attributes.', 'talab-catalog' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|50"}}}} -->
	<div class="wp-block-columns">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-editorial-card","style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group is-style-editorial-card">
				<!-- wp:image {"sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":"14px"}}} -->
				<figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/furniture-hero-living.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Tailored beige linen three-seater sofa in living room', 'talab-catalog' ); ?>" style="border-radius:14px"/></figure>
				<!-- /wp:image -->
				<!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"}} -->
				<div class="wp-block-group">
					<!-- wp:heading {"level":3} -->
					<h3 class="wp-block-heading"><?php echo esc_html__( 'Noor tailored sofa', 'talab-catalog' ); ?></h3>
					<!-- /wp:heading -->
					<!-- wp:paragraph {"className":"is-style-sku-code","fontSize":"small"} -->
					<p class="is-style-sku-code has-small-font-size">DEMO-FUR-SF01</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
				<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
				<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html__( 'Shown at 240 cm width · Beige linen · Natural oak base', 'talab-catalog' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:buttons -->
				<div class="wp-block-buttons">
					<!-- wp:button {"className":"is-style-outline","fontSize":"small"} -->
					<div class="wp-block-button has-custom-font-size is-style-outline has-small-font-size"><a class="wp-block-button__link wp-element-button" href="#catalog-inquiry"><?php echo esc_html__( 'Request price by size', 'talab-catalog' ); ?></a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-editorial-card","style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group is-style-editorial-card">
				<!-- wp:image {"sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":"14px"}}} -->
				<figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/furniture-sofa-olive.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Tailored deep olive velvet sofa with walnut base', 'talab-catalog' ); ?>" style="border-radius:14px"/></figure>
				<!-- /wp:image -->
				<!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"}} -->
				<div class="wp-block-group">
					<!-- wp:heading {"level":3} -->
					<h3 class="wp-block-heading"><?php echo esc_html__( 'Wadi velvet sofa', 'talab-catalog' ); ?></h3>
					<!-- /wp:heading -->
					<!-- wp:paragraph {"className":"is-style-sku-code","fontSize":"small"} -->
					<p class="is-style-sku-code has-small-font-size">DEMO-FUR-SF02</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
				<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
				<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html__( 'Shown at 240 cm width · Olive velvet · Smoked walnut legs', 'talab-catalog' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:buttons -->
				<div class="wp-block-buttons">
					<!-- wp:button {"className":"is-style-outline","fontSize":"small"} -->
					<div class="wp-block-button has-custom-font-size is-style-outline has-small-font-size"><a class="wp-block-button__link wp-element-button" href="#catalog-inquiry"><?php echo esc_html__( 'Request price by size', 'talab-catalog' ); ?></a></div>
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
