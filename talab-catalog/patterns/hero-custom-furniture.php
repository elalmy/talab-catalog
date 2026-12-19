<?php
/**
 * Title: Custom furniture: Room-led editorial hero
 * Slug: talab-catalog/hero-custom-furniture
 * Categories: talab-catalog-furniture
 * Description: Calm, spacious opening with interior room photography and a headline focused on made-to-order sizing and quotation.
 *
 * @package Talab_Catalog
 */
?>
<!-- wp:group {"align":"full","backgroundColor":"base","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:group {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"780px"}} -->
	<div class="wp-block-group" style="margin-bottom:var(--wp--preset--spacing--40)">
		<!-- wp:paragraph {"align":"center","className":"is-style-badge-soft","fontSize":"small"} -->
		<p class="has-text-align-center is-style-badge-soft has-small-font-size"><?php echo esc_html__( 'Made to order · Tailored dimensions & fabrics', 'talab-catalog' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"textAlign":"center","level":1} -->
		<h1 class="wp-block-heading has-text-align-center"><?php echo esc_html__( 'Choose the design you like and request its price in your size', 'talab-catalog' ); ?></h1>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"align":"center","textColor":"muted"} -->
		<p class="has-text-align-center has-muted-color has-text-color"><?php echo esc_html__( 'Explore calm, customizable pieces by room. Pick your registered width, fabric, and finish, then ask for a tailored quotation.', 'talab-catalog' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
		<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)">
			<!-- wp:button -->
			<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#furniture-collection"><?php echo esc_html__( 'Request price by size', 'talab-catalog' ); ?></a></div>
			<!-- /wp:button -->
			<!-- wp:button {"className":"is-style-outline"} -->
			<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#furniture-rooms"><?php echo esc_html__( 'Browse by room', 'talab-catalog' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->

	<!-- wp:image {"align":"wide","sizeSlug":"large","linkDestination":"none","className":"tc-hero-room","style":{"border":{"radius":"18px"}}} -->
	<figure class="wp-block-image alignwide size-large has-custom-border tc-hero-room"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/furniture-hero-living.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Sunlit modern living room with a bespoke beige linen three-seater sofa on a natural oak base', 'talab-catalog' ); ?>" style="border-radius:18px"/></figure>
	<!-- /wp:image -->
</div>
<!-- /wp:group -->
