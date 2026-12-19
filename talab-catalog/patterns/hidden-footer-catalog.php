<?php
/**
 * Title: Full catalog footer
 * Slug: talab-catalog/hidden-footer-catalog
 * Inserter: no
 *
 * @package Talab_Catalog
 */

$talab_catalog_policy_ids = array( (int) get_option( 'wp_page_for_privacy_policy' ) );

if ( function_exists( 'wc_get_page_id' ) ) {
	$talab_catalog_policy_ids[] = (int) wc_get_page_id( 'terms' );
	$talab_catalog_policy_ids[] = (int) wc_get_page_id( 'refund_returns' );
}

$talab_catalog_policies_page = get_page_by_path( 'policies' );
if ( $talab_catalog_policies_page instanceof WP_Post ) {
	$talab_catalog_policy_ids[] = $talab_catalog_policies_page->ID;
}

$talab_catalog_policy_ids = array_filter(
	array_unique( $talab_catalog_policy_ids ),
	static function ( $talab_catalog_page_id ) {
		return $talab_catalog_page_id > 0 && 'publish' === get_post_status( $talab_catalog_page_id );
	}
);
?>
<!-- wp:group {"backgroundColor":"surface","style":{"border":{"top":{"color":"var:preset|color|outline","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group has-surface-background-color has-background" style="border-top-color:var(--wp--preset--color--outline);border-top-width:1px;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|50"}}}} -->
	<div class="wp-block-columns">
		<!-- wp:column {"width":"34%"} -->
		<div class="wp-block-column" style="flex-basis:34%">
			<!-- wp:site-title {"level":0} /-->
			<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
			<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html__( 'Browse products by code, category, and specifications, then request a clear quotation tailored to your quantities.', 'talab-catalog' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"22%"} -->
		<div class="wp-block-column" style="flex-basis:22%">
			<!-- wp:heading {"level":3,"fontSize":"medium"} -->
			<h3 class="wp-block-heading has-medium-font-size"><?php echo esc_html__( 'Catalog links', 'talab-catalog' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:navigation {"overlayMenu":"never","ariaLabel":"<?php echo esc_attr__( 'Footer navigation', 'talab-catalog' ); ?>","fontSize":"small","layout":{"type":"flex","orientation":"vertical"}} /-->
		</div>
		<!-- /wp:column -->

		<?php if ( ! empty( $talab_catalog_policy_ids ) ) : ?>
		<!-- wp:column {"width":"22%"} -->
		<div class="wp-block-column" style="flex-basis:22%">
			<!-- wp:heading {"level":3,"fontSize":"medium"} -->
			<h3 class="wp-block-heading has-medium-font-size"><?php echo esc_html__( 'Policies', 'talab-catalog' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:list {"fontSize":"small"} -->
			<ul class="wp-block-list has-small-font-size">
				<?php foreach ( $talab_catalog_policy_ids as $talab_catalog_policy_id ) : ?>
				<!-- wp:list-item -->
				<li><a href="<?php echo esc_url( get_permalink( $talab_catalog_policy_id ) ); ?>"><?php echo esc_html( get_the_title( $talab_catalog_policy_id ) ); ?></a></li>
				<!-- /wp:list-item -->
				<?php endforeach; ?>
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:column -->
		<?php endif; ?>

		<!-- wp:column {"width":"22%"} -->
		<div class="wp-block-column" style="flex-basis:22%">
			<!-- wp:heading {"level":3,"fontSize":"medium"} -->
			<h3 class="wp-block-heading has-medium-font-size"><?php echo esc_html__( 'Quotations & support', 'talab-catalog' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
			<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html__( 'Replace this text in the Site Editor with your working hours, showroom city, and quotation response window.', 'talab-catalog' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"fontSize":"small"} -->
			<p class="has-small-font-size"><strong><?php echo esc_html__( 'Saturday – Thursday · 9:00 – 18:00', 'talab-catalog' ); ?></strong></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:separator {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|30"}}}} -->
	<hr class="wp-block-separator has-alpha-channel-opacity" style="margin-top:var(--wp--preset--spacing--50);margin-bottom:var(--wp--preset--spacing--30)"/>
	<!-- /wp:separator -->

	<!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"},"textColor":"muted","fontSize":"small"} -->
	<div class="wp-block-group has-muted-color has-text-color has-small-font-size">
		<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap"},"style":{"spacing":{"blockGap":"0.35rem"}}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"fontSize":"small"} -->
			<p class="has-small-font-size">© <?php echo esc_html( gmdate( 'Y' ) ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:site-title {"level":0,"isLink":false,"fontSize":"small"} /-->
			<!-- wp:paragraph {"fontSize":"small"} -->
			<p class="has-small-font-size"><?php echo esc_html__( '· All rights reserved.', 'talab-catalog' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:paragraph {"fontSize":"small"} -->
		<p class="has-small-font-size"><a href="<?php echo esc_url( 'https://ahmed-abdelhamed.com/talab-catalog/' ); ?>" rel="noopener"><?php echo esc_html__( 'Built with Talab Catalog', 'talab-catalog' ); ?></a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
