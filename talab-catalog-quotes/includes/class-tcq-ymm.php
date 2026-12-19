<?php
/**
 * Year / Make / Model vehicle compatibility index, filtering, and product tab.
 *
 * Uses strictly recorded exact tuples per product — never synthesizes cross-product combinations.
 *
 * @package Talab_Catalog_Quotes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class TCQ_YMM {

	public static function init() {
		add_filter( 'woocommerce_product_tabs', array( __CLASS__, 'add_compatibility_tab' ) );
		add_action( 'save_post_product', array( __CLASS__, 'flush_index' ) );
		add_action( 'deleted_post', array( __CLASS__, 'flush_index' ) );
	}

	public static function flush_index() {
		delete_transient( 'tcq_ymm_index_v1' );
	}

	/**
	 * Builds cascading index: make => model => [years...] from published products only.
	 *
	 * @return array<string, array<string, string[]>>
	 */
	public static function get_index() {
		$cached = get_transient( 'tcq_ymm_index_v1' );
		if ( is_array( $cached ) ) {
			return $cached;
		}

		$query = new WP_Query(
			array(
				'post_type'      => 'product',
				'post_status'    => 'publish',
				'posts_per_page' => 250,
				'fields'         => 'ids',
				'no_found_rows'  => true,
				'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
					array(
						'key'     => '_tcq_fitment',
						'value'   => '',
						'compare' => '!=',
					),
				),
			)
		);

		$index = array();
		foreach ( $query->posts as $pid ) {
			$rows = TCQ_Product_Meta::get_fitment_rows( (int) $pid );
			foreach ( $rows as $row ) {
				$make  = $row['make'];
				$model = $row['model'];
				$year  = $row['year'];
				if ( ! isset( $index[ $make ] ) ) {
					$index[ $make ] = array();
				}
				if ( ! isset( $index[ $make ][ $model ] ) ) {
					$index[ $make ][ $model ] = array();
				}
				if ( ! in_array( $year, $index[ $make ][ $model ], true ) ) {
					$index[ $make ][ $model ][] = $year;
				}
			}
		}

		ksort( $index );
		foreach ( $index as $make => &$models ) {
			ksort( $models );
			foreach ( $models as $model => &$years ) {
				rsort( $years, SORT_NATURAL );
			}
		}

		set_transient( 'tcq_ymm_index_v1', $index, HOUR_IN_SECONDS );
		return $index;
	}

	/**
	 * Reads current sanitized YMM filter values from the URL query string.
	 *
	 * @return array<string, string>
	 */
	public static function get_request_selection() {
		// phpcs:disable WordPress.Security.NonceVerification.Recommended
		$make  = isset( $_GET['tcq_make'] ) ? sanitize_text_field( wp_unslash( $_GET['tcq_make'] ) ) : '';
		$model = isset( $_GET['tcq_model'] ) ? sanitize_text_field( wp_unslash( $_GET['tcq_model'] ) ) : '';
		$year  = isset( $_GET['tcq_year'] ) ? sanitize_text_field( wp_unslash( $_GET['tcq_year'] ) ) : '';
		$trim  = isset( $_GET['tcq_trim'] ) ? sanitize_text_field( wp_unslash( $_GET['tcq_trim'] ) ) : '';
		// phpcs:enable
		return array(
			'make'  => $make,
			'model' => $model,
			'year'  => $year,
			'trim'  => $trim,
		);
	}

	/**
	 * Checks whether a product matches the supplied exact Make/Model/Year filter.
	 *
	 * @param int                   $product_id Product ID.
	 * @param array<string, string> $sel        Selection array.
	 * @return bool
	 */
	public static function product_matches( $product_id, $sel ) {
		if ( '' === $sel['make'] && '' === $sel['model'] && '' === $sel['year'] ) {
			return true;
		}
		$rows = TCQ_Product_Meta::get_fitment_rows( $product_id );
		foreach ( $rows as $row ) {
			if ( '' !== $sel['make'] && $row['make'] !== $sel['make'] ) {
				continue;
			}
			if ( '' !== $sel['model'] && $row['model'] !== $sel['model'] ) {
				continue;
			}
			if ( '' !== $sel['year'] && $row['year'] !== $sel['year'] ) {
				continue;
			}
			return true;
		}
		return false;
	}

	public static function add_compatibility_tab( $tabs ) {
		global $product;
		if ( ! $product instanceof WC_Product ) {
			return $tabs;
		}
		$rows = TCQ_Product_Meta::get_fitment_rows( $product->get_id() );
		if ( empty( $rows ) ) {
			return $tabs;
		}
		$tabs['tcq_compatibility'] = array(
			'title'    => __( 'Vehicle compatibility', 'talab-catalog-quotes' ),
			'priority' => 25,
			'callback' => array( __CLASS__, 'render_compatibility_tab' ),
		);
		return $tabs;
	}

	public static function render_compatibility_tab() {
		global $product;
		if ( ! $product instanceof WC_Product ) {
			return;
		}
		$rows = TCQ_Product_Meta::get_fitment_rows( $product->get_id() );
		if ( empty( $rows ) ) {
			return;
		}
		echo '<h2>' . esc_html__( 'Vehicle compatibility', 'talab-catalog-quotes' ) . '</h2>';
		echo '<p class="tcq-fitment-note">' . esc_html__( 'Compatibility entries are supplied by the merchant. Please confirm your exact trim and transmission before final purchase.', 'talab-catalog-quotes' ) . '</p>';
		echo '<div class="tcq-table-wrap"><table class="tcq-table"><thead><tr>';
		echo '<th>' . esc_html__( 'Make', 'talab-catalog-quotes' ) . '</th>';
		echo '<th>' . esc_html__( 'Model', 'talab-catalog-quotes' ) . '</th>';
		echo '<th>' . esc_html__( 'Year', 'talab-catalog-quotes' ) . '</th>';
		echo '<th>' . esc_html__( 'Note', 'talab-catalog-quotes' ) . '</th>';
		echo '</tr></thead><tbody>';
		foreach ( $rows as $row ) {
			echo '<tr>';
			echo '<td>' . esc_html( $row['make'] ) . '</td>';
			echo '<td>' . esc_html( $row['model'] ) . '</td>';
			echo '<td><bdi dir="ltr">' . esc_html( $row['year'] ) . '</bdi></td>';
			echo '<td>' . esc_html( '' !== $row['note'] ? $row['note'] : '—' ) . '</td>';
			echo '</tr>';
		}
		echo '</tbody></table></div>';
	}
}
