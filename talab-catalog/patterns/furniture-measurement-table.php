<?php
/**
 * Title: Custom furniture: Centimeter measurement guide
 * Slug: talab-catalog/furniture-measurement-table
 * Categories: talab-catalog-furniture
 * Description: Standard dimensions table in centimeters plus quick measuring tips before sending a custom furniture quote request.
 *
 * @package Talab_Catalog
 */
?>
<!-- wp:group {"align":"full","backgroundColor":"base","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|50"}}}} -->
	<div class="wp-block-columns">
		<!-- wp:column {"width":"60%"} -->
		<div class="wp-block-column" style="flex-basis:60%">
			<!-- wp:heading {"level":2} -->
			<h2 class="wp-block-heading"><?php echo esc_html__( 'Standard dimensions (cm)', 'talab-catalog' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:table {"hasFixedLayout":false,"className":"is-style-catalog-specs"} -->
			<figure class="wp-block-table is-style-catalog-specs"><table><thead><tr><th><?php echo esc_html__( 'Piece type', 'talab-catalog' ); ?></th><th><?php echo esc_html__( 'Width (cm)', 'talab-catalog' ); ?></th><th><?php echo esc_html__( 'Depth (cm)', 'talab-catalog' ); ?></th><th><?php echo esc_html__( 'Height (cm)', 'talab-catalog' ); ?></th></tr></thead><tbody><tr><td><?php echo esc_html__( '3-seater sofa', 'talab-catalog' ); ?></td><td>200 / 240 / 280</td><td>92</td><td>82</td></tr><tr><td><?php echo esc_html__( 'Dining table (6–8)', 'talab-catalog' ); ?></td><td>180 / 220</td><td>100</td><td>75</td></tr><tr><td><?php echo esc_html__( 'Upholstered bed', 'talab-catalog' ); ?></td><td>160 / 180 / 200</td><td>215</td><td>110</td></tr></tbody></table><figcaption class="wp-element-caption"><?php echo esc_html__( 'Sample dimensions only. Edit to match your workshop standards.', 'talab-catalog' ); ?></figcaption></figure>
			<!-- /wp:table -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"40%"} -->
		<div class="wp-block-column" style="flex-basis:40%">
			<!-- wp:group {"className":"is-style-section-surface","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"default"}} -->
			<div class="wp-block-group is-style-section-surface" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
				<!-- wp:group {"className":"tc-icon-badge tc-icon-ruler","layout":{"type":"default"}} -->
				<div class="wp-block-group tc-icon-badge tc-icon-ruler"></div>
				<!-- /wp:group -->
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php echo esc_html__( 'How to measure your space', 'talab-catalog' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:list {"className":"is-style-check-list","fontSize":"small"} -->
				<ul class="wp-block-list is-style-check-list has-small-font-size">
					<!-- wp:list-item -->
					<li><?php echo esc_html__( 'Measure wall width and leave 15–20 cm clearance on each side.', 'talab-catalog' ); ?></li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li><?php echo esc_html__( 'Check doorway, hallway, staircase, and elevator dimensions.', 'talab-catalog' ); ?></li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li><?php echo esc_html__( 'Add a short note for non-standard widths if your quote plugin supports custom notes.', 'talab-catalog' ); ?></li>
					<!-- /wp:list-item -->
				</ul>
				<!-- /wp:list -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
