<?php
/**
 * Title: Wholesale supplies: Quick-order sample table
 * Slug: talab-catalog/wholesale-quick-order-table
 * Categories: talab-catalog-wholesale
 * Description: Scannable desktop table showing SKU, capacity, order unit (carton), pieces per carton, and minimum quantity. Scrolls cleanly on small screens; replace with a live quick-order plugin block for interactive quantities.
 *
 * @package Talab_Catalog
 */
?>
<!-- wp:group {"align":"full","backgroundColor":"surface","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" id="wholesale-quick-order" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:group {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}},"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group" style="margin-bottom:var(--wp--preset--spacing--40)">
		<!-- wp:group {"style":{"spacing":{"blockGap":"0.3rem"}},"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:heading {"level":2} -->
			<h2 class="wp-block-heading"><?php echo esc_html__( 'Quick-order sample sheet', 'talab-catalog' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"muted"} -->
			<p class="has-muted-color has-text-color"><?php echo esc_html__( 'Quantities are quoted per carton. The column “Pieces / carton” is informational and kept separate from your requested carton count.', 'talab-catalog' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button {"className":"is-style-accent-cta","fontSize":"small"} -->
			<div class="wp-block-button has-custom-font-size is-style-accent-cta has-small-font-size"><a class="wp-block-button__link wp-element-button" href="#catalog-inquiry"><?php echo esc_html__( 'Request wholesale price', 'talab-catalog' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->

	<!-- wp:table {"hasFixedLayout":false,"className":"is-style-catalog-specs"} -->
	<figure class="wp-block-table is-style-catalog-specs"><table><thead><tr><th><?php echo esc_html__( 'SKU', 'talab-catalog' ); ?></th><th><?php echo esc_html__( 'Item', 'talab-catalog' ); ?></th><th><?php echo esc_html__( 'Capacity / size', 'talab-catalog' ); ?></th><th><?php echo esc_html__( 'Order unit', 'talab-catalog' ); ?></th><th><?php echo esc_html__( 'Pieces / carton', 'talab-catalog' ); ?></th><th><?php echo esc_html__( 'Min. order', 'talab-catalog' ); ?></th></tr></thead><tbody><tr><td><code>DEMO-CUP-12OZ</code></td><td><?php echo esc_html__( 'Double-wall paper coffee cup', 'talab-catalog' ); ?></td><td>12 oz (350 ml)</td><td><?php echo esc_html__( 'Carton', 'talab-catalog' ); ?></td><td>100</td><td><?php echo esc_html__( '1 carton', 'talab-catalog' ); ?></td></tr><tr><td><code>DEMO-BOX-900ML</code></td><td><?php echo esc_html__( 'Kraft takeaway meal box', 'talab-catalog' ); ?></td><td>900 ml</td><td><?php echo esc_html__( 'Carton', 'talab-catalog' ); ?></td><td>50</td><td><?php echo esc_html__( '1 carton', 'talab-catalog' ); ?></td></tr><tr><td><code>DEMO-BAG-KRAFT-M</code></td><td><?php echo esc_html__( 'Kraft carrier bag (twisted handle)', 'talab-catalog' ); ?></td><td>26 × 14 × 32 cm</td><td><?php echo esc_html__( 'Carton', 'talab-catalog' ); ?></td><td>250</td><td><?php echo esc_html__( '2 cartons', 'talab-catalog' ); ?></td></tr></tbody></table><figcaption class="wp-element-caption"><?php echo esc_html__( 'Sample sheet only. Replace with your own SKUs or an interactive quick-order plugin block when collecting live carton quantities.', 'talab-catalog' ); ?></figcaption></figure>
	<!-- /wp:table -->
</div>
<!-- /wp:group -->
