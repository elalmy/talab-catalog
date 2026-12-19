<?php
/**
 * Title: Wholesale supplies: Compact B2B hero
 * Slug: talab-catalog/hero-wholesale-supplies
 * Categories: talab-catalog-wholesale
 * Description: Fast, practical opening for restaurants and cafes with search, jump links to cups/containers/bags, and a quick-order table shortcut.
 *
 * @package Talab_Catalog
 */

$talab_catalog_is_wc = class_exists( 'WooCommerce' );
?>
<!-- wp:group {"align":"full","backgroundColor":"surface","style":{"border":{"bottom":{"color":"var:preset|color|outline","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="border-bottom-color:var(--wp--preset--color--outline);border-bottom-width:1px;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|50"}}}} -->
	<div class="wp-block-columns are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center","width":"58%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:58%">
			<!-- wp:paragraph {"className":"is-style-badge-soft","fontSize":"small"} -->
			<p class="is-style-badge-soft has-small-font-size"><?php echo esc_html__( 'Wholesale B2B catalog · Carton-based quotation', 'talab-catalog' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":1} -->
			<h1 class="wp-block-heading"><?php echo esc_html__( 'Build your supply list and request wholesale pricing', 'talab-catalog' ); ?></h1>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"muted"} -->
			<p class="has-muted-color has-text-color"><?php echo esc_html__( 'Compare item codes, capacities, pieces per carton, and minimum order quantities on one screen, then send your carton list.', 'talab-catalog' ); ?></p>
			<!-- /wp:paragraph -->

			<?php if ( $talab_catalog_is_wc ) : ?>
			<!-- wp:search {"label":"<?php echo esc_attr__( 'Search wholesale supplies', 'talab-catalog' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr__( 'Search by SKU, cup size, or container...', 'talab-catalog' ); ?>","buttonText":"<?php echo esc_attr__( 'Search', 'talab-catalog' ); ?>","buttonPosition":"button-inside","buttonUseIcon":false,"query":{"postType":"product"}} /-->
			<?php else : ?>
			<!-- wp:search {"label":"<?php echo esc_attr__( 'Search wholesale supplies', 'talab-catalog' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr__( 'Search by SKU, cup size, or container...', 'talab-catalog' ); ?>","buttonText":"<?php echo esc_attr__( 'Search', 'talab-catalog' ); ?>","buttonPosition":"button-inside","buttonUseIcon":false} /-->
			<?php endif; ?>

			<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
			<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--30)">
				<!-- wp:button {"className":"is-style-accent-cta","fontSize":"small"} -->
				<div class="wp-block-button has-custom-font-size is-style-accent-cta has-small-font-size"><a class="wp-block-button__link wp-element-button" href="#wholesale-quick-order"><?php echo esc_html__( 'Open quick-order table', 'talab-catalog' ); ?></a></div>
				<!-- /wp:button -->
				<!-- wp:button {"className":"is-style-outline","fontSize":"small"} -->
				<div class="wp-block-button has-custom-font-size is-style-outline has-small-font-size"><a class="wp-block-button__link wp-element-button" href="#wholesale-categories"><?php echo esc_html__( 'Browse categories', 'talab-catalog' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center","width":"42%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:42%">
			<!-- wp:image {"sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":"14px"}}} -->
			<figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/wholesale-hero-packaging.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Unbranded kraft takeaway food boxes, paper coffee cups with lids, and kraft carrier bags', 'talab-catalog' ); ?>" style="border-radius:14px"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
