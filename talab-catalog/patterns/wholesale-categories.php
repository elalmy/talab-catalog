<?php
/**
 * Title: Wholesale supplies: Packaging categories
 * Slug: talab-catalog/wholesale-categories
 * Categories: talab-catalog-wholesale
 * Description: Three packaging supply categories: cups, food containers, and packaging bags.
 *
 * @package Talab_Catalog
 */

$talab_catalog_cups_url = function_exists( 'talab_catalog_get_category_url' ) ? talab_catalog_get_category_url( 'cups', '#wholesale-quick-order' ) : '#wholesale-quick-order';
$talab_catalog_food_url = function_exists( 'talab_catalog_get_category_url' ) ? talab_catalog_get_category_url( 'food-containers', '#wholesale-quick-order' ) : '#wholesale-quick-order';
$talab_catalog_bags_url = function_exists( 'talab_catalog_get_category_url' ) ? talab_catalog_get_category_url( 'packaging-bags', '#wholesale-quick-order' ) : '#wholesale-quick-order';
?>
<!-- wp:group {"align":"full","backgroundColor":"base","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull has-base-background-color has-background" id="wholesale-categories" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:heading {"level":2,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}}} -->
	<h2 class="wp-block-heading" style="margin-bottom:var(--wp--preset--spacing--40)"><?php echo esc_html__( 'Supply departments', 'talab-catalog' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-columns">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-catalog-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","right":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30"},"blockGap":"0.6rem"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group is-style-catalog-card" style="padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)">
				<!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"is-style-catalog-frame"} -->
				<figure class="wp-block-image size-large is-style-catalog-frame"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/wholesale-cat-cups.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Stacks of blank white and kraft double-wall paper coffee cups with snap lids', 'talab-catalog' ); ?>"/></figure>
				<!-- /wp:image -->
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php echo esc_html__( 'Cups & lids', 'talab-catalog' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
				<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html__( 'Hot double-wall and cold cups · Ordered by carton.', 'talab-catalog' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size"><a href="<?php echo esc_url( $talab_catalog_cups_url ); ?>"><strong><?php echo esc_html__( 'Browse cups', 'talab-catalog' ); ?></strong></a></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-catalog-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","right":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30"},"blockGap":"0.6rem"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group is-style-catalog-card" style="padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)">
				<!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"is-style-catalog-frame"} -->
				<figure class="wp-block-image size-large is-style-catalog-frame"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/wholesale-cat-containers.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Blank kraft takeaway food boxes and salad bowls with clear lids', 'talab-catalog' ); ?>"/></figure>
				<!-- /wp:image -->
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php echo esc_html__( 'Food containers', 'talab-catalog' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
				<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html__( 'Kraft meal boxes, clamshells, and bowls · Ordered by carton.', 'talab-catalog' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size"><a href="<?php echo esc_url( $talab_catalog_food_url ); ?>"><strong><?php echo esc_html__( 'Browse food containers', 'talab-catalog' ); ?></strong></a></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-catalog-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","right":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30"},"blockGap":"0.6rem"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group is-style-catalog-card" style="padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)">
				<!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"is-style-catalog-frame"} -->
				<figure class="wp-block-image size-large is-style-catalog-frame"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/wholesale-cat-bags.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Blank kraft and white paper carrier bags with twisted handles', 'talab-catalog' ); ?>"/></figure>
				<!-- /wp:image -->
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php echo esc_html__( 'Packaging bags', 'talab-catalog' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
				<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html__( 'Twisted-handle kraft and takeaway bags · Ordered by carton.', 'talab-catalog' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size"><a href="<?php echo esc_url( $talab_catalog_bags_url ); ?>"><strong><?php echo esc_html__( 'Browse packaging bags', 'talab-catalog' ); ?></strong></a></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
