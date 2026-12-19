<?php
/**
 * Title: Shared: Catalog FAQ accordion
 * Slug: talab-catalog/catalog-faq
 * Categories: talab-catalog-sections
 * Description: Accessible FAQ accordion using core/details blocks covering pricing on request, availability, compatibility, and custom orders.
 *
 * @package Talab_Catalog
 */
?>
<!-- wp:group {"align":"full","backgroundColor":"base","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"840px"}} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:heading {"textAlign":"center","level":2,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}}} -->
	<h2 class="wp-block-heading has-text-align-center" style="margin-bottom:var(--wp--preset--spacing--40)"><?php echo esc_html__( 'Frequently asked questions', 'talab-catalog' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:details -->
	<details class="wp-block-details"><summary><?php echo esc_html__( 'Why are some items marked “Price on request”?', 'talab-catalog' ); ?></summary><!-- wp:paragraph -->
	<p><?php echo esc_html__( 'Prices for spare parts, custom dimensions, and wholesale cartons can change with supplier stock, finishes, and order volume. Sending your list lets the merchant reply with a current price.', 'talab-catalog' ); ?></p>
	<!-- /wp:paragraph --></details>
	<!-- /wp:details -->

	<!-- wp:details -->
	<details class="wp-block-details"><summary><?php echo esc_html__( 'Does sending a quote request place a confirmed order?', 'talab-catalog' ); ?></summary><!-- wp:paragraph -->
	<p><?php echo esc_html__( 'No. It prepares a summary of your selected items and quantities for you to review and send. The order is only confirmed after the merchant checks stock and you approve the quote.', 'talab-catalog' ); ?></p>
	<!-- /wp:paragraph --></details>
	<!-- /wp:details -->

	<!-- wp:details -->
	<details class="wp-block-details"><summary><?php echo esc_html__( 'Can I include multiple items or two colors of the same design?', 'talab-catalog' ); ?></summary><!-- wp:paragraph -->
	<p><?php echo esc_html__( 'Yes. Add each item or option (such as two different fabric colors or widths) with its own quantity so they stay listed clearly on separate lines.', 'talab-catalog' ); ?></p>
	<!-- /wp:paragraph --></details>
	<!-- /wp:details -->

	<!-- wp:details -->
	<details class="wp-block-details"><summary><?php echo esc_html__( 'What if I am not using WhatsApp on this device?', 'talab-catalog' ); ?></summary><!-- wp:paragraph -->
	<p><?php echo esc_html__( 'You can copy the formatted quote summary with one click (when using a compatible quote plugin) or reach out through the merchant’s listed contact page.', 'talab-catalog' ); ?></p>
	<!-- /wp:paragraph --></details>
	<!-- /wp:details -->
</div>
<!-- /wp:group -->
