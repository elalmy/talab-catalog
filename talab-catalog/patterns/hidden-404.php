<?php
/**
 * Title: 404 page content
 * Slug: talab-catalog/hidden-404
 * Inserter: no
 *
 * @package Talab_Catalog
 */
?>
<!-- wp:group {"className":"is-style-section-surface","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"620px"}} -->
<div class="wp-block-group is-style-section-surface" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--50)">
	<!-- wp:paragraph {"align":"center","className":"is-style-badge-soft","fontSize":"small"} -->
	<p class="has-text-align-center is-style-badge-soft has-small-font-size">404</p>
	<!-- /wp:paragraph -->
	<!-- wp:heading {"textAlign":"center","level":1,"fontSize":"x-large"} -->
	<h1 class="wp-block-heading has-text-align-center has-x-large-font-size"><?php echo esc_html__( 'We could not find that page or item', 'talab-catalog' ); ?></h1>
	<!-- /wp:heading -->
	<!-- wp:paragraph {"align":"center","textColor":"muted"} -->
	<p class="has-text-align-center has-muted-color has-text-color"><?php echo esc_html__( 'The link may have moved, or the item code may have changed. Search the catalog below or go back to the home page.', 'talab-catalog' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:pattern {"slug":"talab-catalog/hidden-search-box"} /-->
	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
	<div class="wp-block-buttons">
		<!-- wp:button -->
		<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html__( 'Go to home page', 'talab-catalog' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
