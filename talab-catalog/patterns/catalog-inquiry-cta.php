<?php
/**
 * Title: Shared: Catalog inquiry & quote box CTA
 * Slug: talab-catalog/catalog-inquiry-cta
 * Categories: talab-catalog-sections
 * Description: Closing inquiry banner with an editable slot for a quote list plugin, WhatsApp button, or contact form block.
 *
 * @package Talab_Catalog
 */

$talab_catalog_shop_url = function_exists( 'talab_catalog_get_shop_url' ) ? talab_catalog_get_shop_url() : '';
?>
<!-- wp:group {"align":"full","backgroundColor":"surface","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" id="catalog-inquiry" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:group {"className":"is-style-section-dark","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"760px"}} -->
	<div class="wp-block-group is-style-section-dark" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--50)">
		<!-- wp:heading {"textAlign":"center","level":2,"textColor":"base"} -->
		<h2 class="wp-block-heading has-text-align-center has-base-color has-text-color"><?php echo esc_html__( 'Ready to prepare your quotation request?', 'talab-catalog' ); ?></h2>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"align":"center","textColor":"base"} -->
		<p class="has-text-align-center has-base-color has-text-color"><?php echo esc_html__( 'Merchants: edit this section in the Block Editor to insert your quote list plugin block, a contact form, or a link to your preferred inquiry channel.', 'talab-catalog' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
		<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)">
			<?php if ( '' !== $talab_catalog_shop_url ) : ?>
			<!-- wp:button {"className":"is-style-accent-cta"} -->
			<div class="wp-block-button is-style-accent-cta"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $talab_catalog_shop_url ); ?>"><?php echo esc_html__( 'Browse all products', 'talab-catalog' ); ?></a></div>
			<!-- /wp:button -->
			<?php endif; ?>
			<!-- wp:button {"textColor":"base","className":"is-style-outline"} -->
			<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-base-color has-text-color wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html__( 'Return to top', 'talab-catalog' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
