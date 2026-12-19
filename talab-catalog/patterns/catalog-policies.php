<?php
/**
 * Title: Shared: Quotation & catalog policies
 * Slug: talab-catalog/catalog-policies
 * Categories: talab-catalog-sections
 * Description: Editable policy page template covering quote validity, lead time, custom orders, and privacy notice.
 *
 * @package Talab_Catalog
 */
?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"800px"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)">
	<!-- wp:paragraph {"className":"is-style-badge-outline","fontSize":"small"} -->
	<p class="is-style-badge-outline has-small-font-size"><?php echo esc_html__( 'Sample policy text — edit before publishing', 'talab-catalog' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:heading {"level":2} -->
	<h2 class="wp-block-heading"><?php echo esc_html__( 'Quotation validity', 'talab-catalog' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:paragraph -->
	<p><?php echo esc_html__( 'State how long your quoted prices remain valid (for example, 48 hours or 7 days) and note that availability is rechecked at confirmation.', 'talab-catalog' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:heading {"level":2} -->
	<h2 class="wp-block-heading"><?php echo esc_html__( 'Lead time & delivery', 'talab-catalog' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:paragraph -->
	<p><?php echo esc_html__( 'Explain typical preparation times for in-stock spare parts, made-to-order furniture, and bulk carton orders, plus delivery coverage.', 'talab-catalog' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:heading {"level":2} -->
	<h2 class="wp-block-heading"><?php echo esc_html__( 'Privacy & messaging', 'talab-catalog' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:paragraph -->
	<p><?php echo esc_html__( 'Inform visitors that when they choose to open WhatsApp from a quote plugin, their prepared item list is handed to WhatsApp for them to review and send. Explain what optional details you request.', 'talab-catalog' ); ?></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
