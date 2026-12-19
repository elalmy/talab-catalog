<?php
/**
 * Title: Auto parts: System categories grid
 * Slug: talab-catalog/auto-categories
 * Categories: talab-catalog-auto
 * Description: Three core automotive part categories (suspension, brakes, and filters) with an editable slot for a Year/Make/Model filter plugin.
 *
 * @package Talab_Catalog
 */

$talab_catalog_susp_url    = function_exists( 'talab_catalog_get_category_url' ) ? talab_catalog_get_category_url( 'suspension', '#auto-featured-parts' ) : '#auto-featured-parts';
$talab_catalog_brakes_url  = function_exists( 'talab_catalog_get_category_url' ) ? talab_catalog_get_category_url( 'brakes', '#auto-featured-parts' ) : '#auto-featured-parts';
$talab_catalog_filters_url = function_exists( 'talab_catalog_get_category_url' ) ? talab_catalog_get_category_url( 'filters', '#auto-featured-parts' ) : '#auto-featured-parts';
?>
<!-- wp:group {"align":"full","backgroundColor":"surface","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" id="auto-categories" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:group {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}},"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group" style="margin-bottom:var(--wp--preset--spacing--40)">
		<!-- wp:group {"style":{"spacing":{"blockGap":"0.35rem"}},"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:heading {"level":2} -->
			<h2 class="wp-block-heading"><?php echo esc_html__( 'Browse by part system', 'talab-catalog' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"muted"} -->
			<p class="has-muted-color has-text-color"><?php echo esc_html__( 'Start with the vehicle section, or insert a Year/Make/Model filter plugin block above this grid.', 'talab-catalog' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

	<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-columns">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-catalog-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","right":"var:preset|spacing|30","bottom":"var:preset|spacing|40","left":"var:preset|spacing|30"},"blockGap":"0.7rem"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group is-style-catalog-card" style="padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--30)">
				<!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"is-style-catalog-frame"} -->
				<figure class="wp-block-image size-large is-style-catalog-frame"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/auto-cat-suspension.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Pair of unbranded matte-black front shock absorbers and suspension springs', 'talab-catalog' ); ?>"/></figure>
				<!-- /wp:image -->
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php echo esc_html__( 'Suspension & steering', 'talab-catalog' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
				<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html__( 'Shock absorbers, control arms, clutch kits, mounts, and front-end components.', 'talab-catalog' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size"><a href="<?php echo esc_url( $talab_catalog_susp_url ); ?>"><strong><?php echo esc_html__( 'View suspension parts', 'talab-catalog' ); ?></strong></a></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-catalog-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","right":"var:preset|spacing|30","bottom":"var:preset|spacing|40","left":"var:preset|spacing|30"},"blockGap":"0.7rem"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group is-style-catalog-card" style="padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--30)">
				<!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"is-style-catalog-frame"} -->
				<figure class="wp-block-image size-large is-style-catalog-frame"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/auto-cat-brakes.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Ventilated steel automotive brake rotor next to ceramic brake pads', 'talab-catalog' ); ?>"/></figure>
				<!-- /wp:image -->
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php echo esc_html__( 'Brakes & rotors', 'talab-catalog' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
				<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html__( 'Front and rear brake pads, ventilated rotors, drums, and brake hardware.', 'talab-catalog' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size"><a href="<?php echo esc_url( $talab_catalog_brakes_url ); ?>"><strong><?php echo esc_html__( 'View brake parts', 'talab-catalog' ); ?></strong></a></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-catalog-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","right":"var:preset|spacing|30","bottom":"var:preset|spacing|40","left":"var:preset|spacing|30"},"blockGap":"0.7rem"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group is-style-catalog-card" style="padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--30)">
				<!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"is-style-catalog-frame"} -->
				<figure class="wp-block-image size-large is-style-catalog-frame"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/auto-cat-filters.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Automotive maintenance filter set with air, oil, and cabin filters', 'talab-catalog' ); ?>"/></figure>
				<!-- /wp:image -->
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php echo esc_html__( 'Filters & maintenance', 'talab-catalog' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
				<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html__( 'Engine air filters, spin-on oil filters, cabin filters, and service kits.', 'talab-catalog' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"fontSize":"small"} -->
				<p class="has-small-font-size"><a href="<?php echo esc_url( $talab_catalog_filters_url ); ?>"><strong><?php echo esc_html__( 'View filter parts', 'talab-catalog' ); ?></strong></a></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
