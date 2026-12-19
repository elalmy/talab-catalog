<?php
/**
 * Title: Auto parts: Don’t know the part number?
 * Slug: talab-catalog/auto-part-inquiry
 * Categories: talab-catalog-auto
 * Description: Helpful path for shoppers who do not have the OEM code yet, listing what details to share and providing a jump to the inquiry section.
 *
 * @package Talab_Catalog
 */
?>
<!-- wp:group {"align":"full","backgroundColor":"base","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull has-base-background-color has-background" id="part-inquiry" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:group {"className":"is-style-section-highlight","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"layout":{"type":"default"}} -->
	<div class="wp-block-group is-style-section-highlight" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)">
		<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|50"}}}} -->
		<div class="wp-block-columns are-vertically-aligned-center">
			<!-- wp:column {"verticalAlignment":"center","width":"64%"} -->
			<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:64%">
				<!-- wp:paragraph {"className":"is-style-badge-status","fontSize":"small"} -->
				<p class="is-style-badge-status has-small-font-size"><?php echo esc_html__( 'Need help finding a code?', 'talab-catalog' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":2} -->
				<h2 class="wp-block-heading"><?php echo esc_html__( 'Don’t know the part number?', 'talab-catalog' ); ?></h2>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"textColor":"muted"} -->
				<p class="has-muted-color has-text-color"><?php echo esc_html__( 'Send a short message with the basic vehicle details below so the merchant can confirm the right part before quoting.', 'talab-catalog' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:list {"className":"is-style-check-list","fontSize":"small"} -->
				<ul class="wp-block-list is-style-check-list has-small-font-size">
					<!-- wp:list-item -->
					<li><?php echo esc_html__( 'Vehicle make, model, and model year.', 'talab-catalog' ); ?></li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li><?php echo esc_html__( 'Transmission type or engine size when relevant.', 'talab-catalog' ); ?></li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li><?php echo esc_html__( 'A clear name or photo of the old part (only share extra numbers if you choose to).', 'talab-catalog' ); ?></li>
					<!-- /wp:list-item -->
				</ul>
				<!-- /wp:list -->
			</div>
			<!-- /wp:column -->

			<!-- wp:column {"verticalAlignment":"center","width":"36%"} -->
			<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:36%">
				<!-- wp:group {"className":"tc-plugin-slot","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"default"}} -->
				<div class="wp-block-group tc-plugin-slot" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
					<!-- wp:paragraph {"fontSize":"small"} -->
					<p class="has-small-font-size"><strong><?php echo esc_html__( 'Inquiry channel slot', 'talab-catalog' ); ?></strong></p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
					<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html__( 'Replace this box with a link to your contact page, a form plugin block, or your configured quote plugin.', 'talab-catalog' ); ?></p>
					<!-- /wp:paragraph -->
					<!-- wp:buttons -->
					<div class="wp-block-buttons">
						<!-- wp:button {"width":100,"className":"is-style-accent-cta","fontSize":"small"} -->
						<div class="wp-block-button has-custom-width wp-block-button__width-100 has-custom-font-size is-style-accent-cta has-small-font-size"><a class="wp-block-button__link wp-element-button" href="#catalog-inquiry"><?php echo esc_html__( 'Go to inquiry options', 'talab-catalog' ); ?></a></div>
						<!-- /wp:button -->
					</div>
					<!-- /wp:buttons -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:column -->
		</div>
		<!-- /wp:columns -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
