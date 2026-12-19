<?php
/**
 * Server-side validation of quote items before adding or preparing a WhatsApp message.
 *
 * @package Talab_Catalog_Quotes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class TCQ_Ajax {

	public static function init() {
		add_action( 'wp_ajax_tcq_validate_items', array( __CLASS__, 'validate_items' ) );
		add_action( 'wp_ajax_nopriv_tcq_validate_items', array( __CLASS__, 'validate_items' ) );
	}

	/**
	 * Validates an array of client-submitted quote lines against live WooCommerce records.
	 */
	public static function validate_items() {
		check_ajax_referer( 'tcq_nonce', 'nonce' );

		$raw_items = isset( $_POST['items'] ) ? wp_unslash( $_POST['items'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$decoded   = is_string( $raw_items ) ? json_decode( $raw_items, true ) : array();
		if ( ! is_array( $decoded ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid quote list payload.', 'talab-catalog-quotes' ) ), 400 );
		}

		// Cap payload size defensively.
		$decoded   = array_slice( $decoded, 0, 60 );
		$validated = array();
		$warnings  = array();

		foreach ( $decoded as $entry ) {
			if ( ! is_array( $entry ) ) {
				continue;
			}
			$product_id   = isset( $entry['product_id'] ) ? absint( $entry['product_id'] ) : 0;
			$variation_id = isset( $entry['variation_id'] ) ? absint( $entry['variation_id'] ) : 0;
			$qty          = isset( $entry['qty'] ) ? absint( $entry['qty'] ) : 1;
			$note         = isset( $entry['note'] ) ? sanitize_text_field( (string) $entry['note'] ) : '';
			$client_attrs = isset( $entry['attributes'] ) && is_array( $entry['attributes'] ) ? $entry['attributes'] : array();
			$client_key   = isset( $entry['key'] ) ? substr( wp_check_invalid_utf8( (string) $entry['key'] ), 0, 300 ) : '';

			$product = $product_id > 0 ? wc_get_product( $product_id ) : false;
			if ( ! $product instanceof WC_Product || 'publish' !== $product->get_status() ) {
				$warnings[] = __( 'An item previously in your list is no longer available and was flagged for removal.', 'talab-catalog-quotes' );
				$validated[] = array(
					'key'     => $client_key,
					'status'  => 'removed',
					'message' => __( 'No longer available', 'talab-catalog-quotes' ),
				);
				continue;
			}

			$target = $product;
			$resolved_attrs = array();

			if ( $product->is_type( 'variable' ) ) {
				if ( $variation_id > 0 ) {
					$variation = wc_get_product( $variation_id );
					if ( ! $variation instanceof WC_Product_Variation || (int) $variation->get_parent_id() !== $product_id || 'publish' !== $variation->get_status() ) {
						$warnings[] = sprintf(
							/* translators: %s: Product name. */
							__( 'Selected option for “%s” is no longer available.', 'talab-catalog-quotes' ),
							$product->get_name()
						);
						$validated[] = array(
							'key'     => $client_key,
							'status'  => 'removed',
							'message' => __( 'Option no longer available', 'talab-catalog-quotes' ),
						);
						continue;
					}
					$target = $variation;
					foreach ( $variation->get_variation_attributes() as $attr_key => $attr_val ) {
						$tax_name = str_replace( 'attribute_', '', $attr_key );
						$label    = wc_attribute_label( $tax_name, $product );
						$val_use  = '' !== $attr_val ? $attr_val : ( isset( $client_attrs[ $attr_key ]['raw'] ) ? sanitize_text_field( (string) $client_attrs[ $attr_key ]['raw'] ) : '' );
						if ( '' !== $val_use && taxonomy_exists( $tax_name ) ) {
							$term = get_term_by( 'slug', $val_use, $tax_name );
							if ( $term && ! is_wp_error( $term ) ) {
								$val_display = $term->name;
							} else {
								$val_display = $val_use;
							}
						} else {
							$val_display = $val_use;
						}
						if ( '' !== $val_display ) {
							$resolved_attrs[ sanitize_text_field( $attr_key ) ] = array(
								'label' => $label,
								'value' => $val_display,
								'raw'   => $val_use,
							);
						}
					}
				} else {
					// Variable product without variation_id cannot be validated.
					$validated[] = array(
						'key'     => $client_key,
						'status'  => 'invalid',
						'message' => __( 'Please choose all required options first.', 'talab-catalog-quotes' ),
					);
					continue;
				}
			}

			$meta    = TCQ_Product_Meta::get_meta( $product_id );
			$min_qty = max( 1, (int) $meta['min_qty'] );
			$qty     = max( $min_qty, $qty );
			$in_stock = $target->is_in_stock();

			if ( ! $in_stock ) {
				$warnings[] = sprintf(
					/* translators: %s: Product name. */
					__( '“%s” is currently out of stock.', 'talab-catalog-quotes' ),
					$product->get_name()
				);
			}

			$sku = $target->get_sku();
			if ( '' === $sku ) {
				$sku = $product->get_sku();
			}

			ksort( $resolved_attrs );
			$attr_sig = array();
			foreach ( $resolved_attrs as $ak => $av ) {
				$attr_sig[] = $ak . '=' . $av['raw'];
			}
			$norm_note     = function_exists( 'mb_strtolower' ) ? mb_strtolower( trim( $note ) ) : strtolower( trim( $note ) );
			$canonical_key = $product_id . '|' . $variation_id . '|' . implode( ';', $attr_sig ) . '|' . $norm_note;

			$validated[] = array(
				'key'          => $canonical_key,
				'client_key'   => $client_key,
				'status'       => $in_stock ? 'ok' : 'out_of_stock',
				'product_id'   => $product_id,
				'variation_id' => $variation_id,
				'name'         => $product->get_name(),
				'sku'          => $sku,
				'url'          => wp_get_shortlink( $product_id ) ? wp_get_shortlink( $product_id ) : get_permalink( $product_id ),
				'attributes'   => $resolved_attrs,
				'qty'          => $qty,
				'min_qty'      => $min_qty,
				'unit'         => $meta['unit'],
				'pcs_per_unit' => $meta['pcs_per_unit'],
				'note'         => $note,
				'in_stock'     => $in_stock,
			);
		}

		wp_send_json_success(
			array(
				'items'    => $validated,
				'warnings' => array_values( array_unique( $warnings ) ),
			)
		);
	}
}
