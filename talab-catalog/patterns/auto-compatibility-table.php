<?php
/**
 * Title: Auto parts: Sample compatibility table
 * Slug: talab-catalog/auto-compatibility-table
 * Categories: talab-catalog-auto
 * Description: Editable table showing how a merchant lists part codes and verified vehicle fitment. Includes an explicit demo-data disclaimer.
 *
 * @package Talab_Catalog
 */
?>
<!-- wp:group {"align":"full","backgroundColor":"surface","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:heading {"level":2} -->
	<h2 class="wp-block-heading"><?php echo esc_html__( 'Vehicle compatibility table (example)', 'talab-catalog' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:paragraph {"textColor":"muted"} -->
	<p class="has-muted-color has-text-color"><?php echo esc_html__( 'Show clear fitment data entered from your verified merchant records. Always confirm exact engine and trim before shipping.', 'talab-catalog' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:table {"hasFixedLayout":false,"className":"is-style-catalog-specs"} -->
	<figure class="wp-block-table is-style-catalog-specs"><table><thead><tr><th><?php echo esc_html__( 'Part code', 'talab-catalog' ); ?></th><th><?php echo esc_html__( 'Make', 'talab-catalog' ); ?></th><th><?php echo esc_html__( 'Model', 'talab-catalog' ); ?></th><th><?php echo esc_html__( 'Years', 'talab-catalog' ); ?></th><th><?php echo esc_html__( 'Position / note', 'talab-catalog' ); ?></th></tr></thead><tbody><tr><td><code>DEMO-CL01</code></td><td><?php echo esc_html__( 'Renault', 'talab-catalog' ); ?></td><td><?php echo esc_html__( 'Logan', 'talab-catalog' ); ?></td><td>2017–2019</td><td><?php echo esc_html__( 'Manual transmission (sample entry)', 'talab-catalog' ); ?></td></tr><tr><td><code>DEMO-SH02</code></td><td><?php echo esc_html__( 'Renault', 'talab-catalog' ); ?></td><td><?php echo esc_html__( 'Logan', 'talab-catalog' ); ?></td><td>2017–2020</td><td><?php echo esc_html__( 'Front left / right (sample entry)', 'talab-catalog' ); ?></td></tr><tr><td><code>DEMO-BRK-FR-2026-04A</code></td><td><?php echo esc_html__( 'Nissan', 'talab-catalog' ); ?></td><td><?php echo esc_html__( 'Sunny N17', 'talab-catalog' ); ?></td><td>2018–2021</td><td><?php echo esc_html__( 'Front axle (sample entry)', 'talab-catalog' ); ?></td></tr></tbody></table><figcaption class="wp-element-caption"><?php echo esc_html__( 'Notice: Rows above are illustrative demo data only and not verified mechanical fitment. Replace with your supplier catalog data.', 'talab-catalog' ); ?></figcaption></figure>
	<!-- /wp:table -->
</div>
<!-- /wp:group -->
