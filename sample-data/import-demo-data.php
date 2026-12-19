<?php
/**
 * Seeds an isolated local WordPress + WooCommerce site with Talab Catalog demo data.
 *
 * Run via WP-CLI:
 *   wp eval-file sample-data/import-demo-data.php --path=/path/to/wp
 *
 * Keep this script outside the production theme ZIP.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'WooCommerce' ) ) {
	echo "WooCommerce must be active to import demo products.\n";
	return;
}

require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

$json_path = __DIR__ . '/demo-catalog-data.json';
if ( ! file_exists( $json_path ) ) {
	echo "Missing demo-catalog-data.json\n";
	return;
}

$data = json_decode( (string) file_get_contents( $json_path ), true );
if ( ! is_array( $data ) ) {
	echo "Invalid JSON\n";
	return;
}

// 1. Register global WooCommerce attributes for furniture demo.
$attr_defs = array(
	'width'  => 'العرض',
	'fabric' => 'القماش واللون',
);
foreach ( $attr_defs as $slug => $label ) {
	$tax = 'pa_' . $slug;
	if ( ! taxonomy_exists( $tax ) ) {
		wc_create_attribute(
			array(
				'name'         => $label,
				'slug'         => $slug,
				'type'         => 'select',
				'order_by'     => 'menu_order',
				'has_archives' => false,
			)
		);
		register_taxonomy( $tax, array( 'product' ), array( 'hierarchical' => false, 'label' => $label ) );
	}
}
delete_transient( 'wc_attribute_taxonomies' );

// 2. Create categories (parents then children).
$cat_ids = array();
foreach ( $data['categories'] as $cat ) {
	$parent_id = ( '' !== $cat['parent'] && isset( $cat_ids[ $cat['parent'] ] ) ) ? $cat_ids[ $cat['parent'] ] : 0;
	$existing  = get_term_by( 'slug', $cat['slug'], 'product_cat' );
	if ( $existing && ! is_wp_error( $existing ) ) {
		$cat_ids[ $cat['slug'] ] = (int) $existing->term_id;
	} else {
		$res = wp_insert_term(
			$cat['name'],
			'product_cat',
			array(
				'slug'   => $cat['slug'],
				'parent' => $parent_id,
			)
		);
		if ( ! is_wp_error( $res ) ) {
			$cat_ids[ $cat['slug'] ] = (int) $res['term_id'];
		}
	}
}
echo 'Categories ready: ' . count( $cat_ids ) . "\n";

// 3. Helper to sideload/cache local sample image once.
$img_cache = array();
$get_img_id = static function ( $filename ) use ( &$img_cache ) {
	if ( '' === $filename ) {
		return 0;
	}
	if ( isset( $img_cache[ $filename ] ) ) {
		return $img_cache[ $filename ];
	}
	$src = __DIR__ . '/images/' . $filename;
	if ( ! file_exists( $src ) ) {
		return 0;
	}
	$existing = get_posts(
		array(
			'post_type'      => 'attachment',
			'meta_key'       => '_tc_demo_file',
			'meta_value'     => $filename,
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);
	if ( ! empty( $existing ) ) {
		$img_cache[ $filename ] = (int) $existing[0];
		return $img_cache[ $filename ];
	}
	$upload = wp_upload_bits( $filename, null, (string) file_get_contents( $src ) );
	if ( ! empty( $upload['error'] ) ) {
		return 0;
	}
	$filetype = wp_check_filetype( $filename, null );
	$att_id   = wp_insert_attachment(
		array(
			'post_mime_type' => $filetype['type'],
			'post_title'     => sanitize_file_name( pathinfo( $filename, PATHINFO_FILENAME ) ),
			'post_content'   => '',
			'post_status'    => 'inherit',
		),
		$upload['file']
	);
	if ( is_wp_error( $att_id ) ) {
		return 0;
	}
	$meta = wp_generate_attachment_metadata( $att_id, $upload['file'] );
	wp_update_attachment_metadata( $att_id, $meta );
	update_post_meta( $att_id, '_tc_demo_file', $filename );
	$img_cache[ $filename ] = (int) $att_id;
	return (int) $att_id;
};

// 4. Create products.
$created = 0;
foreach ( $data['products'] as $item ) {
	$existing_id = wc_get_product_id_by_sku( $item['sku'] );
	if ( $existing_id ) {
		continue;
	}

	if ( 'variable' === $item['type'] ) {
		$product = new WC_Product_Variable();
	} else {
		$product = new WC_Product_Simple();
		if ( '' !== (string) $item['price'] ) {
			$product->set_regular_price( (string) $item['price'] );
		}
	}

	$product->set_name( $item['name'] );
	$product->set_sku( $item['sku'] );
	$product->set_status( 'publish' );
	$product->set_catalog_visibility( 'visible' );
	$product->set_short_description( $item['short_desc'] );
	$product->set_description( $item['desc'] );
	$product->set_stock_status( $item['stock'] );

	$term_ids = array();
	foreach ( $item['categories'] as $slug ) {
		if ( isset( $cat_ids[ $slug ] ) ) {
			$term_ids[] = $cat_ids[ $slug ];
		}
	}
	$product->set_category_ids( $term_ids );

	$img_id = $get_img_id( $item['image'] );
	if ( $img_id ) {
		$product->set_image_id( $img_id );
	}

	if ( 'variable' === $item['type'] && ! empty( $item['attributes'] ) ) {
		$wc_attrs  = array();
		$slug_maps = array();
		$pos       = 0;
		foreach ( $item['attributes'] as $tax => $def ) {
			$opt_slugs = array();
			$opt_ids   = array();
			foreach ( $def['terms'] as $tname ) {
				$t = term_exists( $tname, $tax );
				if ( ! $t ) {
					$t = wp_insert_term( $tname, $tax );
				}
				if ( ! is_wp_error( $t ) ) {
					$tid  = is_array( $t ) ? (int) $t['term_id'] : (int) $t;
					$tobj = get_term( $tid, $tax );
					if ( $tobj && ! is_wp_error( $tobj ) ) {
						$opt_ids[]                  = $tid;
						$opt_slugs[]                = $tobj->slug;
						$slug_maps[ $tax ][ $tname ] = $tobj->slug;
					}
				}
			}
			$attr_obj = new WC_Product_Attribute();
			$attr_obj->set_id( wc_attribute_taxonomy_id_by_name( $tax ) );
			$attr_obj->set_name( $tax );
			$attr_obj->set_options( $opt_ids );
			$attr_obj->set_position( $pos++ );
			$attr_obj->set_visible( true );
			$attr_obj->set_variation( true );
			$wc_attrs[] = $attr_obj;
		}
		$product->set_attributes( $wc_attrs );
	}

	$pid = $product->save();
	if ( ! empty( $item['meta'] ) ) {
		foreach ( $item['meta'] as $mk => $mv ) {
			update_post_meta( $pid, $mk, $mv );
		}
	}

	if ( 'variable' === $item['type'] && ! empty( $item['variations'] ) ) {
		foreach ( $item['variations'] as $v ) {
			$var = new WC_Product_Variation();
			$var->set_parent_id( $pid );
			$var->set_sku( $v['sku'] );
			$var->set_status( 'publish' );
			$var->set_stock_status( 'instock' );
			if ( '' !== (string) $v['price'] ) {
				$var->set_regular_price( (string) $v['price'] );
			}
			$v_attrs = array();
			foreach ( $slug_maps as $tax => $map ) {
				if ( isset( $v[ $tax ] ) && isset( $map[ $v[ $tax ] ] ) ) {
					$v_attrs[ $tax ] = $map[ $v[ $tax ] ];
				}
			}
			$var->set_attributes( $v_attrs );
			$var->save();
		}
		WC_Product_Variable::sync( $pid );
	}

	++$created;
}
delete_transient( 'tcq_ymm_index_v1' );
echo "Products created: {$created}\n";

// 5. Ensure Shop page exists.
$shop_id = wc_get_page_id( 'shop' );
if ( $shop_id <= 0 || 'publish' !== get_post_status( $shop_id ) ) {
	$shop_id = wp_insert_post(
		array(
			'post_type'   => 'page',
			'post_title'  => 'الكتالوج',
			'post_name'   => 'shop',
			'post_status' => 'publish',
		)
	);
	update_option( 'woocommerce_shop_page_id', $shop_id );
} else {
	wp_update_post( array( 'ID' => $shop_id, 'post_title' => 'الكتالوج' ) );
}

// 6. Create 3 isolated live demo pages (each displays ONLY its own niche via category slug).
$upsert_page = static function ( $slug, $title, $content, $template = 'page-catalog' ) {
	$existing = get_page_by_path( $slug );
	$args     = array(
		'post_type'    => 'page',
		'post_name'    => $slug,
		'post_title'   => $title,
		'post_content' => $content,
		'post_status'  => 'publish',
	);
	if ( $existing ) {
		$args['ID'] = $existing->ID;
		$id         = wp_update_post( $args );
	} else {
		$id = wp_insert_post( $args );
	}
	if ( $id && ! is_wp_error( $id ) && '' !== $template ) {
		update_post_meta( $id, '_wp_page_template', $template );
	}
	return $id;
};

$auto_content = <<<'HTML'
<!-- wp:pattern {"slug":"talab-catalog/hero-auto-parts"} /-->
<!-- wp:group {"align":"full","backgroundColor":"surface","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
<!-- wp:heading {"level":2,"fontSize":"large"} -->
<h2 class="wp-block-heading has-large-font-size">صفّي القطع حسب سيارتك</h2>
<!-- /wp:heading -->
<!-- wp:shortcode -->
[tcq_ymm_filter]
<!-- /wp:shortcode -->
</div>
<!-- /wp:group -->
<!-- wp:pattern {"slug":"talab-catalog/auto-categories"} /-->
<!-- wp:group {"align":"full","backgroundColor":"base","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull has-base-background-color has-background" id="auto-featured-parts" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)">
<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">قطع الغيار المتاحة للتسعير</h2>
<!-- /wp:heading -->
<!-- wp:shortcode -->
[tcq_catalog_grid category="auto-parts" columns="3" filter_ymm="yes"]
<!-- /wp:shortcode -->
</div>
<!-- /wp:group -->
<!-- wp:pattern {"slug":"talab-catalog/auto-part-inquiry"} /-->
<!-- wp:pattern {"slug":"talab-catalog/quote-steps"} /-->
<!-- wp:pattern {"slug":"talab-catalog/catalog-faq"} /-->
HTML;

$furniture_content = <<<'HTML'
<!-- wp:pattern {"slug":"talab-catalog/hero-custom-furniture"} /-->
<!-- wp:pattern {"slug":"talab-catalog/furniture-rooms"} /-->
<!-- wp:group {"align":"full","backgroundColor":"base","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull has-base-background-color has-background" id="furniture-collection" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--40)">
<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">مجموعة الأثاث حسب الطلب</h2>
<!-- /wp:heading -->
<!-- wp:shortcode -->
[tcq_catalog_grid category="custom-furniture" columns="3" style="editorial"]
<!-- /wp:shortcode -->
</div>
<!-- /wp:group -->
<!-- wp:pattern {"slug":"talab-catalog/furniture-materials-guide"} /-->
<!-- wp:pattern {"slug":"talab-catalog/furniture-measurement-table"} /-->
<!-- wp:pattern {"slug":"talab-catalog/quote-steps"} /-->
HTML;

$wholesale_content = <<<'HTML'
<!-- wp:pattern {"slug":"talab-catalog/hero-wholesale-supplies"} /-->
<!-- wp:pattern {"slug":"talab-catalog/wholesale-categories"} /-->
<!-- wp:group {"align":"full","backgroundColor":"surface","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" id="wholesale-quick-order" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)">
<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">جدول الطلب السريع بالكرتونة</h2>
<!-- /wp:heading -->
<!-- wp:shortcode -->
[tcq_quick_order category="wholesale-supplies"]
<!-- /wp:shortcode -->
</div>
<!-- /wp:group -->
<!-- wp:pattern {"slug":"talab-catalog/wholesale-supply-terms"} /-->
<!-- wp:pattern {"slug":"talab-catalog/quote-steps"} /-->
HTML;

$p_auto = $upsert_page( 'demo-auto-parts', 'ديمو قطع غيار السيارات', $auto_content );
$upsert_page( 'demo-custom-furniture', 'ديمو الأثاث والتفصيل', $furniture_content );
$upsert_page( 'demo-wholesale-supplies', 'ديمو توريدات الجملة', $wholesale_content );

// Pure theme-only static starter pages (for testing standalone / Gutenberg validation).
$upsert_page( 'starter-auto-parts', 'نموذج قطع الغيار (ثابت)', '<!-- wp:pattern {"slug":"talab-catalog/page-auto-parts"} /-->' );
$upsert_page( 'starter-custom-furniture', 'نموذج الأثاث (ثابت)', '<!-- wp:pattern {"slug":"talab-catalog/page-custom-furniture"} /-->' );
$upsert_page( 'starter-wholesale-supplies', 'نموذج توريدات الجملة (ثابت)', '<!-- wp:pattern {"slug":"talab-catalog/page-wholesale-supplies"} /-->' );
$upsert_page( 'policies', 'سياسات التسعير والخصوصية', '<!-- wp:pattern {"slug":"talab-catalog/catalog-policies"} /-->', 'page' );

echo "Demo & starter pages created. Primary demo ID: {$p_auto}\n";
