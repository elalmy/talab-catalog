<?php
/**
 * Title: Empty WooCommerce catalog state
 * Slug: talab-catalog/hidden-wc-empty-catalog
 * Inserter: no
 *
 * @package Talab_Catalog
 */
?>
<!-- wp:group {"className":"is-style-section-surface","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"620px"}} -->
<div class="wp-block-group is-style-section-surface" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:heading {"textAlign":"center","level":2,"fontSize":"large"} -->
	<h2 class="wp-block-heading has-text-align-center has-large-font-size"><?php echo esc_html__( 'No products published in this section yet', 'talab-catalog' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:paragraph {"align":"center","textColor":"muted"} -->
	<p class="has-text-align-center has-muted-color has-text-color"><?php echo esc_html__( 'Add products and assign them to categories in WooCommerce, or check another category in the catalog.', 'talab-catalog' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
	<div class="wp-block-buttons">
		<!-- wp:button {"className":"is-style-outline"} -->
		<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html__( 'Back to home', 'talab-catalog' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
