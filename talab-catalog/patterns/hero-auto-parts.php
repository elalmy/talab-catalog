<?php
/**
 * Title: Auto parts: Search-first hero
 * Slug: talab-catalog/hero-auto-parts
 * Categories: talab-catalog-auto, featured
 * Description: Opening banner putting part name and SKU search first, with a quick vehicle-filter slot and a “Don’t know the part number?” path.
 *
 * @package Talab_Catalog
 */

$talab_catalog_is_wc = class_exists( 'WooCommerce' );
?>
<!-- wp:group {"align":"full","backgroundColor":"primary","textColor":"base","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull has-base-color has-primary-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
	<div class="wp-block-columns are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center","width":"62%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:62%">
			<!-- wp:paragraph {"className":"is-style-badge-status","fontSize":"small"} -->
			<p class="is-style-badge-status has-small-font-size"><?php echo esc_html__( 'Auto parts catalog · Quotation by part code', 'talab-catalog' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":1,"textColor":"base"} -->
			<h1 class="wp-block-heading has-base-color has-text-color"><?php echo esc_html__( 'Looking for a spare part? Start with its name or part number', 'talab-catalog' ); ?></h1>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"textColor":"base"} -->
			<p class="has-base-color has-text-color"><?php echo esc_html__( 'Search by part name or SKU, check specifications and availability, and collect the parts you need for one clear price quote.', 'talab-catalog' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|30"}}},"layout":{"type":"default"}} -->
			<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--40);margin-bottom:var(--wp--preset--spacing--30)">
				<?php if ( $talab_catalog_is_wc ) : ?>
				<!-- wp:search {"label":"<?php echo esc_attr__( 'Search by part name or SKU', 'talab-catalog' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr__( 'Example: clutch kit or DEMO-CL01', 'talab-catalog' ); ?>","buttonText":"<?php echo esc_attr__( 'Find part', 'talab-catalog' ); ?>","buttonPosition":"button-inside","buttonUseIcon":false,"backgroundColor":"secondary","textColor":"base","query":{"postType":"product"}} /-->
				<?php else : ?>
				<!-- wp:search {"label":"<?php echo esc_attr__( 'Search by part name or code', 'talab-catalog' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr__( 'Example: clutch kit or DEMO-CL01', 'talab-catalog' ); ?>","buttonText":"<?php echo esc_attr__( 'Find part', 'talab-catalog' ); ?>","buttonPosition":"button-inside","buttonUseIcon":false,"backgroundColor":"secondary","textColor":"base"} /-->
				<?php endif; ?>
			</div>
			<!-- /wp:group -->

			<!-- wp:buttons {"style":{"spacing":{"blockGap":"0.75rem"}}} -->
			<div class="wp-block-buttons">
				<!-- wp:button {"className":"is-style-accent-cta","fontSize":"small"} -->
				<div class="wp-block-button has-custom-font-size is-style-accent-cta has-small-font-size"><a class="wp-block-button__link wp-element-button" href="#auto-categories"><?php echo esc_html__( 'Browse by system', 'talab-catalog' ); ?></a></div>
				<!-- /wp:button -->
				<!-- wp:button {"textColor":"base","className":"is-style-outline","fontSize":"small"} -->
				<div class="wp-block-button has-custom-font-size is-style-outline has-small-font-size"><a class="wp-block-button__link has-base-color has-text-color wp-element-button" href="#part-inquiry"><?php echo esc_html__( 'Don’t know the part number?', 'talab-catalog' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center","width":"38%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:38%">
			<!-- wp:image {"sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":"14px"}}} -->
			<figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/auto-hero-clutch.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Unbranded automotive clutch kit including pressure plate, disc, and release bearing', 'talab-catalog' ); ?>" style="border-radius:14px"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
