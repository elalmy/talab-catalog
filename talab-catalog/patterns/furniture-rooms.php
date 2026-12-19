<?php
/**
 * Title: Custom furniture: Browse by room
 * Slug: talab-catalog/furniture-rooms
 * Categories: talab-catalog-furniture
 * Description: Minimal three-column room grid (living room, dining room, bedroom) with generous spacing and wide imagery.
 *
 * @package Talab_Catalog
 */

$talab_catalog_sofas_url   = function_exists( 'talab_catalog_get_category_url' ) ? talab_catalog_get_category_url( 'sofas', '#furniture-collection' ) : '#furniture-collection';
$talab_catalog_dining_url  = function_exists( 'talab_catalog_get_category_url' ) ? talab_catalog_get_category_url( 'dining', '#furniture-collection' ) : '#furniture-collection';
$talab_catalog_bedroom_url = function_exists( 'talab_catalog_get_category_url' ) ? talab_catalog_get_category_url( 'bedrooms', '#furniture-collection' ) : '#furniture-collection';
?>
<!-- wp:group {"align":"full","backgroundColor":"surface","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" id="furniture-rooms" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:heading {"level":2,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}}} -->
	<h2 class="wp-block-heading" style="margin-bottom:var(--wp--preset--spacing--40)"><?php echo esc_html__( 'Browse by room', 'talab-catalog' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|50"}}}} -->
	<div class="wp-block-columns">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-editorial-card","style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group is-style-editorial-card">
				<!-- wp:image {"sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":"12px"}}} -->
				<figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/furniture-sofa-olive.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Living room with a custom olive velvet sofa', 'talab-catalog' ); ?>" style="border-radius:12px"/></figure>
				<!-- /wp:image -->
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><a href="<?php echo esc_url( $talab_catalog_sofas_url ); ?>"><?php echo esc_html__( 'Sofas & living rooms', 'talab-catalog' ); ?></a></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
				<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html__( '200 to 300 cm widths · Linen & velvet', 'talab-catalog' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-editorial-card","style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group is-style-editorial-card">
				<!-- wp:image {"sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":"12px"}}} -->
				<figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/furniture-room-dining.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Natural oak dining table and six upholstered chairs in a bright room', 'talab-catalog' ); ?>" style="border-radius:12px"/></figure>
				<!-- /wp:image -->
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><a href="<?php echo esc_url( $talab_catalog_dining_url ); ?>"><?php echo esc_html__( 'Dining tables & sets', 'talab-catalog' ); ?></a></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
				<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html__( '6 to 10 seats · Natural oak & walnut', 'talab-catalog' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-editorial-card","style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group is-style-editorial-card">
				<!-- wp:image {"sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":"12px"}}} -->
				<figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/furniture-room-bedroom.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Serene bedroom with upholstered bed frame and oak nightstands', 'talab-catalog' ); ?>" style="border-radius:12px"/></figure>
				<!-- /wp:image -->
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><a href="<?php echo esc_url( $talab_catalog_bedroom_url ); ?>"><?php echo esc_html__( 'Bedrooms & beds', 'talab-catalog' ); ?></a></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
				<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html__( '160 to 200 cm mattresses · Matching storage', 'talab-catalog' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
