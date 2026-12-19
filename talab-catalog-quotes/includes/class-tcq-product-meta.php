<?php
/**
 * WooCommerce product metadata for catalog units, wholesale packing, and vehicle fitment.
 *
 * @package Talab_Catalog_Quotes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class TCQ_Product_Meta {

	public static function init() {
		add_filter( 'woocommerce_product_data_tabs', array( __CLASS__, 'add_product_tab' ) );
		add_action( 'woocommerce_product_data_panels', array( __CLASS__, 'render_product_panel' ) );
		add_action( 'woocommerce_admin_process_product_object', array( __CLASS__, 'save_product_meta' ) );

		// Ensure product search queries also match SKU safely without regex rewriting.
		add_filter( 'posts_join', array( __CLASS__, 'search_sku_join' ), 10, 2 );
		add_filter( 'posts_search', array( __CLASS__, 'search_sku_clause' ), 9, 2 );
		add_filter( 'posts_distinct', array( __CLASS__, 'search_sku_distinct' ), 10, 2 );
	}

	public static function add_product_tab( $tabs ) {
		$tabs['tcq_catalog'] = array(
			'label'    => __( 'Catalog & Quote', 'talab-catalog-quotes' ),
			'target'   => 'tcq_catalog_product_data',
			'class'    => array(),
			'priority' => 65,
		);
		return $tabs;
	}

	public static function render_product_panel() {
		global $post;
		$product_id = $post instanceof WP_Post ? $post->ID : 0;
		wp_nonce_field( 'tcq_save_product_meta', 'tcq_product_meta_nonce' );
		?>
		<div id="tcq_catalog_product_data" class="panel woocommerce_options_panel">
			<div class="options_group">
				<?php
				woocommerce_wp_text_input(
					array(
						'id'          => '_tcq_order_unit',
						'label'       => __( 'Order unit', 'talab-catalog-quotes' ),
						'placeholder' => __( 'e.g. piece, set, carton', 'talab-catalog-quotes' ),
						'desc_tip'    => true,
						'description' => __( 'Unit attached to the requested quantity in the quote list and WhatsApp message.', 'talab-catalog-quotes' ),
						'value'       => get_post_meta( $product_id, '_tcq_order_unit', true ),
					)
				);

				woocommerce_wp_text_input(
					array(
						'id'                => '_tcq_pcs_per_unit',
						'label'             => __( 'Pieces per unit (info)', 'talab-catalog-quotes' ),
						'type'              => 'number',
						'custom_attributes' => array(
							'min'  => '0',
							'step' => '1',
						),
						'desc_tip'          => true,
						'description'       => __( 'Optional informational count inside one carton or pack (for example, 100 cups per carton). Never multiplied into the requested carton quantity.', 'talab-catalog-quotes' ),
						'value'             => get_post_meta( $product_id, '_tcq_pcs_per_unit', true ),
					)
				);

				woocommerce_wp_text_input(
					array(
						'id'                => '_tcq_min_qty',
						'label'             => __( 'Minimum order quantity', 'talab-catalog-quotes' ),
						'type'              => 'number',
						'custom_attributes' => array(
							'min'  => '1',
							'step' => '1',
						),
						'desc_tip'          => true,
						'description'       => __( 'Minimum number of order units a customer can add to the quote list.', 'talab-catalog-quotes' ),
						'value'             => get_post_meta( $product_id, '_tcq_min_qty', true ),
					)
				);

				woocommerce_wp_text_input(
					array(
						'id'          => '_tcq_capacity_label',
						'label'       => __( 'Capacity / size label', 'talab-catalog-quotes' ),
						'placeholder' => __( 'e.g. 12 oz (350 ml)', 'talab-catalog-quotes' ),
						'value'       => get_post_meta( $product_id, '_tcq_capacity_label', true ),
					)
				);

				woocommerce_wp_text_input(
					array(
						'id'          => '_tcq_manufacturer',
						'label'       => __( 'Manufacturer / brand', 'talab-catalog-quotes' ),
						'placeholder' => __( 'e.g. Sample Aftermarket', 'talab-catalog-quotes' ),
						'value'       => get_post_meta( $product_id, '_tcq_manufacturer', true ),
					)
				);

				woocommerce_wp_text_input(
					array(
						'id'          => '_tcq_button_label',
						'label'       => __( 'Custom button label', 'talab-catalog-quotes' ),
						'placeholder' => __( 'Leave blank to use default', 'talab-catalog-quotes' ),
						'value'       => get_post_meta( $product_id, '_tcq_button_label', true ),
					)
				);
				?>
			</div>
			<div class="options_group">
				<?php
				woocommerce_wp_textarea_input(
					array(
						'id'          => '_tcq_fitment',
						'label'       => __( 'Vehicle compatibility', 'talab-catalog-quotes' ),
						'placeholder' => "Renault|Logan|2018|Manual\nRenault|Sandero|2019|Manual",
						'rows'        => 5,
						'description' => __( 'One verified compatibility tuple per line: Make|Model|Year|Optional note. Only exact entered combinations appear in the vehicle filter.', 'talab-catalog-quotes' ),
						'value'       => get_post_meta( $product_id, '_tcq_fitment', true ),
					)
				);
				?>
			</div>
		</div>
		<?php
	}

	public static function save_product_meta( $product ) {
		if ( ! isset( $_POST['tcq_product_meta_nonce'] ) ) {
			return;
		}
		$nonce = sanitize_text_field( wp_unslash( $_POST['tcq_product_meta_nonce'] ) );
		if ( ! wp_verify_nonce( $nonce, 'tcq_save_product_meta' ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $product->get_id() ) ) {
			return;
		}

		$text_fields = array(
			'_tcq_order_unit',
			'_tcq_capacity_label',
			'_tcq_manufacturer',
			'_tcq_button_label',
		);

		foreach ( $text_fields as $key ) {
			$val = isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '';
			$product->update_meta_data( $key, $val );
		}

		$pcs = isset( $_POST['_tcq_pcs_per_unit'] ) ? absint( wp_unslash( $_POST['_tcq_pcs_per_unit'] ) ) : 0;
		$min = isset( $_POST['_tcq_min_qty'] ) ? absint( wp_unslash( $_POST['_tcq_min_qty'] ) ) : 1;
		$product->update_meta_data( '_tcq_pcs_per_unit', $pcs );
		$product->update_meta_data( '_tcq_min_qty', max( 1, $min ) );

		$fitment = isset( $_POST['_tcq_fitment'] ) ? sanitize_textarea_field( wp_unslash( $_POST['_tcq_fitment'] ) ) : '';
		$product->update_meta_data( '_tcq_fitment', $fitment );

		delete_transient( 'tcq_ymm_index_v1' );
	}

	/**
	 * Parses _tcq_fitment lines into structured associative tuples.
	 *
	 * @param int $product_id Product ID.
	 * @return array<int, array<string, string>>
	 */
	public static function get_fitment_rows( $product_id ) {
		$raw = (string) get_post_meta( $product_id, '_tcq_fitment', true );
		if ( '' === trim( $raw ) ) {
			return array();
		}
		$lines = preg_split( '/\r\n|\r|\n/', $raw );
		$rows  = array();
		foreach ( $lines as $line ) {
			$line = trim( $line );
			if ( '' === $line ) {
				continue;
			}
			$parts = array_map( 'trim', explode( '|', $line ) );
			if ( count( $parts ) < 3 || '' === $parts[0] || '' === $parts[1] || '' === $parts[2] ) {
				continue;
			}
			$rows[] = array(
				'make'  => $parts[0],
				'model' => $parts[1],
				'year'  => $parts[2],
				'note'  => isset( $parts[3] ) ? $parts[3] : '',
			);
		}
		return $rows;
	}

	/**
	 * Returns sanitized catalog metadata for a product.
	 *
	 * @param int $product_id Product ID.
	 * @return array<string, mixed>
	 */
	public static function get_meta( $product_id ) {
		$min = absint( get_post_meta( $product_id, '_tcq_min_qty', true ) );
		return array(
			'unit'         => (string) get_post_meta( $product_id, '_tcq_order_unit', true ),
			'pcs_per_unit' => absint( get_post_meta( $product_id, '_tcq_pcs_per_unit', true ) ),
			'min_qty'      => $min > 0 ? $min : 1,
			'capacity'     => (string) get_post_meta( $product_id, '_tcq_capacity_label', true ),
			'manufacturer' => (string) get_post_meta( $product_id, '_tcq_manufacturer', true ),
			'button_label' => (string) get_post_meta( $product_id, '_tcq_button_label', true ),
		);
	}

	private static function is_product_search( $query ) {
		if ( is_admin() || ! $query instanceof WP_Query || ! $query->is_search() ) {
			return false;
		}
		$post_type = $query->get( 'post_type' );
		if ( 'product' === $post_type || ( is_array( $post_type ) && in_array( 'product', $post_type, true ) ) ) {
			return '' !== trim( (string) $query->get( 's' ) );
		}
		return false;
	}

	public static function search_sku_join( $join, $query ) {
		global $wpdb;
		if ( ! self::is_product_search( $query ) ) {
			return $join;
		}
		if ( false === strpos( $join, 'tcq_sku_meta' ) ) {
			$join .= " LEFT JOIN {$wpdb->postmeta} AS tcq_sku_meta ON ({$wpdb->posts}.ID = tcq_sku_meta.post_id AND tcq_sku_meta.meta_key = '_sku') ";
		}
		return $join;
	}

	/**
	 * Extends WP_Query's search clause with a prepared SKU LIKE predicate.
	 *
	 * Wraps the entire core search predicate from posts_search instead of matching
	 * user-controlled SQL with a regex, avoiding both preg_replace backreference
	 * expansion ($0 / \0) and premature truncation on ")" characters in the query.
	 *
	 * @param string   $search Existing SQL search clause.
	 * @param WP_Query $query  Current query instance.
	 * @return string
	 */
	public static function search_sku_clause( $search, $query ) {
		global $wpdb;
		if ( ! self::is_product_search( $query ) || ! is_string( $search ) ) {
			return $search;
		}

		$trimmed = trim( $search );
		if ( 0 !== strpos( $trimmed, 'AND (' ) ) {
			return $search;
		}

		$term = trim( (string) $query->get( 's' ) );
		if ( '' === $term ) {
			return $search;
		}

		$like = '%' . $wpdb->esc_like( $term ) . '%';
		$cond = $wpdb->prepare( '(tcq_sku_meta.meta_value LIKE %s)', $like );
		if ( ! is_string( $cond ) || '' === $cond ) {
			return $search;
		}

		// Keep WordPress's trailing post_password guard outside the OR group for logged-out users.
		$pwd_clause = "AND ({$wpdb->posts}.post_password = '')";
		$has_pwd    = false;
		$pwd_len    = strlen( $pwd_clause );
		if ( strlen( $trimmed ) > $pwd_len && substr( $trimmed, -$pwd_len ) === $pwd_clause ) {
			$has_pwd = true;
			$trimmed = rtrim( substr( $trimmed, 0, -$pwd_len ) );
		}

		$inner = ltrim( substr( $trimmed, 4 ) ); // Strip exact leading "AND ".
		return ' AND ((' . $inner . ') OR ' . $cond . ')' . ( $has_pwd ? ' ' . $pwd_clause : '' ) . ' ';
	}

	public static function search_sku_distinct( $distinct, $query ) {
		if ( self::is_product_search( $query ) ) {
			return 'DISTINCT';
		}
		return $distinct;
	}
}
