<?php
/**
 * Title: No results found
 * Slug: talab-catalog/hidden-no-results
 * Inserter: no
 *
 * @package Talab_Catalog
 */

$talab_catalog_shop_url = function_exists( 'talab_catalog_get_shop_url' ) ? talab_catalog_get_shop_url() : '';
?>
<!-- wp:group {"className":"is-style-section-surface","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"620px"}} -->
<div class="wp-block-group is-style-section-surface" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:heading {"textAlign":"center","level":2,"fontSize":"large"} -->
	<h2 class="wp-block-heading has-text-align-center has-large-font-size"><?php echo esc_html__( 'No matching items found', 'talab-catalog' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:paragraph {"align":"center","textColor":"muted"} -->
	<p class="has-text-align-center has-muted-color has-text-color"><?php echo esc_html__( 'Try a shorter keyword, double-check the part number or SKU, or browse the main catalog.', 'talab-catalog' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
	<div class="wp-block-buttons">
		<?php if ( '' !== $talab_catalog_shop_url ) : ?>
		<!-- wp:button -->
		<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $talab_catalog_shop_url ); ?>"><?php echo esc_html__( 'View all products', 'talab-catalog' ); ?></a></div>
		<!-- /wp:button -->
		<?php endif; ?>
		<!-- wp:button {"className":"is-style-outline"} -->
		<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html__( 'Return to home', 'talab-catalog' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
