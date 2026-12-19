<?php
/**
 * Title: Catalog search box
 * Slug: talab-catalog/hidden-search-box
 * Inserter: no
 *
 * @package Talab_Catalog
 */

$talab_catalog_is_wc = class_exists( 'WooCommerce' );
?>
<?php if ( $talab_catalog_is_wc ) : ?>
<!-- wp:search {"label":"<?php echo esc_attr__( 'Search catalog', 'talab-catalog' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr__( 'Search by item name or SKU...', 'talab-catalog' ); ?>","buttonText":"<?php echo esc_attr__( 'Search', 'talab-catalog' ); ?>","buttonPosition":"button-inside","buttonUseIcon":false,"query":{"postType":"product"}} /-->
<?php else : ?>
<!-- wp:search {"label":"<?php echo esc_attr__( 'Search site', 'talab-catalog' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr__( 'Search by keyword or part number...', 'talab-catalog' ); ?>","buttonText":"<?php echo esc_attr__( 'Search', 'talab-catalog' ); ?>","buttonPosition":"button-inside","buttonUseIcon":false} /-->
<?php endif; ?>
