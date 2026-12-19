<?php
/**
 * Frontend integration: assets, single-product quote box, pricing display, drawer & mobile bar.
 *
 * @package Talab_Catalog_Quotes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class TCQ_Frontend {

	private static $rendered_specs = false;
	private static $rendered_box   = false;

	public static function init() {
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue_assets' ) );
		add_filter( 'woocommerce_get_price_html', array( __CLASS__, 'filter_price_html' ), 20, 2 );
		add_filter( 'woocommerce_is_purchasable', array( __CLASS__, 'filter_is_purchasable' ), 20, 1 );
		add_filter( 'render_block', array( __CLASS__, 'inject_in_block_template' ), 20, 2 );
		if ( ! function_exists( 'wp_is_block_theme' ) || ! wp_is_block_theme() ) {
			add_action( 'woocommerce_single_product_summary', array( __CLASS__, 'render_single_product_specs' ), 22 );
			add_action( 'woocommerce_single_product_summary', array( __CLASS__, 'render_single_product_quote_box' ), 32 );
		}
		add_action( 'wp_footer', array( __CLASS__, 'render_drawer_and_bars' ), 30 );
	}

	/**
	 * Checks whether a variable product has empty prices across all variations yet has at least one in-stock variation.
	 *
	 * @param WC_Product $product Product object.
	 * @return bool
	 */
	private static function is_unpriced_in_stock_variable( $product ) {
		if ( ! $product instanceof WC_Product || ! $product->is_type( 'variable' ) ) {
			return false;
		}
		if ( '' !== $product->get_price() ) {
			return false;
		}
		foreach ( $product->get_children() as $cid ) {
			$child = wc_get_product( $cid );
			if ( $child instanceof WC_Product_Variation && 'publish' === $child->get_status() && $child->is_in_stock() ) {
				return true;
			}
		}
		return false;
	}

	/**
	 * Injects spec strip and quote box inside WooCommerce block templates (FSE themes).
	 *
	 * @param string $content Rendered block HTML.
	 * @param array  $block   Parsed block array.
	 * @return string
	 */
	public static function inject_in_block_template( $content, $block ) {
		if ( ! function_exists( 'is_product' ) || ! is_product() || empty( $block['blockName'] ) ) {
			return $content;
		}
		$product = function_exists( 'wc_get_product' ) ? wc_get_product( get_queried_object_id() ) : false;
		$unpriced_var_ok = $product ? self::is_unpriced_in_stock_variable( $product ) : false;

		if ( 'woocommerce/product-stock-indicator' === $block['blockName'] && $unpriced_var_ok && empty( $block['attrs']['isDescendentOfQueryLoop'] ) ) {
			return '<p class="tcq-stock-wrap"><span class="tcq-stock tcq-stock--in">' . esc_html__( 'In stock', 'talab-catalog-quotes' ) . '</span></p>';
		}
		if ( 'woocommerce/product-price' === $block['blockName'] && ! self::$rendered_specs && empty( $block['attrs']['isDescendentOfQueryLoop'] ) ) {
			ob_start();
			self::render_single_product_specs();
			$specs = (string) ob_get_clean();
			return $content . $specs;
		}
		if ( 'woocommerce/add-to-cart-form' === $block['blockName'] && ! self::$rendered_box ) {
			ob_start();
			self::render_single_product_quote_box();
			$box = (string) ob_get_clean();
			if ( $unpriced_var_ok ) {
				// Suppress WooCommerce's false "currently out of stock" notice caused solely by blank variation prices.
				return $box;
			}
			return $content . $box;
		}
		if ( 'woocommerce/product-meta' === $block['blockName'] && ! self::$rendered_box ) {
			ob_start();
			self::render_single_product_quote_box();
			$box = (string) ob_get_clean();
			return $box . $content;
		}
		return $content;
	}

	public static function enqueue_assets() {
		wp_enqueue_style(
			'tcq-quotes',
			TCQ_PLUGIN_URL . 'assets/css/quotes.css',
			array(),
			TCQ_VERSION
		);

		wp_enqueue_script(
			'tcq-quotes',
			TCQ_PLUGIN_URL . 'assets/js/quotes.js',
			array(),
			TCQ_VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);

		$settings = tcq_get_settings();

		wp_localize_script(
			'tcq-quotes',
			'tcqConfig',
			array(
				'ajaxUrl'         => admin_url( 'admin-ajax.php' ),
				'nonce'           => wp_create_nonce( 'tcq_nonce' ),
				'whatsappNumber'  => tcq_sanitize_whatsapp_number( $settings['whatsapp_number'] ),
				'isAdmin'         => current_user_can( 'manage_options' ),
				'settingsUrl'     => current_user_can( 'manage_options' ) ? admin_url( 'options-general.php?page=talab-catalog-quotes' ) : '',
				'isRtl'           => is_rtl(),
				'greeting'        => $settings['message_greeting'],
				'closing'         => $settings['message_closing'],
				'i18n'            => array(
					'selectModel'       => __( 'Select model', 'talab-catalog-quotes' ),
					'selectYear'        => __( 'Select year', 'talab-catalog-quotes' ),
					'selectOptionsErr'  => __( 'Please select all required product options before adding to your quote list.', 'talab-catalog-quotes' ),
					'outOfStockErr'     => __( 'This item is currently out of stock and cannot be added.', 'talab-catalog-quotes' ),
					'addedNotice'       => __( 'Added to your quote list.', 'talab-catalog-quotes' ),
					'removedNotice'     => __( 'Removed from your quote list.', 'talab-catalog-quotes' ),
					'emptyList'         => __( 'Your quote list is empty. Add items from the catalog to build one message.', 'talab-catalog-quotes' ),
					'vehiclePrefix'     => __( 'Vehicle:', 'talab-catalog-quotes' ),
					'notePrefix'        => __( 'Note:', 'talab-catalog-quotes' ),
					'pcsPerUnitTpl'     => __( '{pcs} pcs / {unit}', 'talab-catalog-quotes' ),
					'defaultUnit'       => __( 'unit', 'talab-catalog-quotes' ),
					'copied'            => __( 'Message copied to clipboard.', 'talab-catalog-quotes' ),
					'copyFallback'      => __( 'Please select and copy the message text above manually.', 'talab-catalog-quotes' ),
					'confirmClear'      => __( 'Clear all items from your quote list?', 'talab-catalog-quotes' ),
					'longMsgWarning'    => __( 'This list is long for a single WhatsApp link. No items were removed — please use “Copy message” and paste it directly into WhatsApp.', 'talab-catalog-quotes' ),
					'outOfStockTag'     => __( 'Out of stock', 'talab-catalog-quotes' ),
					'removeLabel'       => __( 'Remove item', 'talab-catalog-quotes' ),
					'decreaseLabel'     => __( 'Decrease quantity', 'talab-catalog-quotes' ),
					'increaseLabel'     => __( 'Increase quantity', 'talab-catalog-quotes' ),
					'minQtyNote'        => __( 'Min:', 'talab-catalog-quotes' ),
					'validating'        => __( 'Checking latest stock and options...', 'talab-catalog-quotes' ),
					'headerBtnLabel'    => __( 'Quote list', 'talab-catalog-quotes' ),
				),
			)
		);
	}

	/**
	 * Differentiates empty price (Price on request), explicit 0 (shows 0), and opt-in hide_prices.
	 *
	 * @param string     $price_html HTML price.
	 * @param WC_Product $product    Product object.
	 * @return string
	 */
	public static function filter_price_html( $price_html, $product ) {
		if ( ! $product instanceof WC_Product ) {
			return $price_html;
		}
		$settings = tcq_get_settings();
		$label    = '' !== trim( $settings['price_on_request_label'] ) ? $settings['price_on_request_label'] : __( 'Price on request', 'talab-catalog-quotes' );

		if ( ! empty( $settings['hide_prices'] ) ) {
			return '<span class="tcq-price-on-request">' . esc_html( $label ) . '</span>';
		}

		$raw = $product->get_price();
		if ( '' === $raw || '' === trim( wp_strip_all_tags( (string) $price_html ) ) ) {
			return '<span class="tcq-price-on-request">' . esc_html( $label ) . '</span>';
		}

		return $price_html;
	}

	public static function filter_is_purchasable( $purchasable ) {
		$settings = tcq_get_settings();
		if ( ! empty( $settings['catalog_only_mode'] ) ) {
			return false;
		}
		return $purchasable;
	}

	public static function render_single_product_specs() {
		if ( self::$rendered_specs ) {
			return;
		}
		$product = function_exists( 'wc_get_product' ) ? wc_get_product( get_queried_object_id() ) : false;
		if ( ! $product instanceof WC_Product ) {
			return;
		}
		self::$rendered_specs = true;
		$meta  = TCQ_Product_Meta::get_meta( $product->get_id() );
		$items = array();
		if ( '' !== $meta['manufacturer'] ) {
			$items[] = array( __( 'Manufacturer', 'talab-catalog-quotes' ), $meta['manufacturer'] );
		}
		if ( '' !== $meta['capacity'] ) {
			$items[] = array( __( 'Capacity / size', 'talab-catalog-quotes' ), $meta['capacity'] );
		}
		if ( '' !== $meta['unit'] ) {
			$items[] = array( __( 'Order unit', 'talab-catalog-quotes' ), $meta['unit'] );
		}
		if ( $meta['pcs_per_unit'] > 0 ) {
			$items[] = array( __( 'Pieces per unit', 'talab-catalog-quotes' ), (string) $meta['pcs_per_unit'] );
		}
		if ( $meta['min_qty'] > 1 ) {
			$items[] = array( __( 'Minimum order', 'talab-catalog-quotes' ), trim( $meta['min_qty'] . ' ' . $meta['unit'] ) );
		}
		if ( empty( $items ) ) {
			return;
		}
		echo '<dl class="tcq-spec-strip">';
		foreach ( $items as $pair ) {
			echo '<div class="tcq-spec-strip__item"><dt>' . esc_html( $pair[0] ) . '</dt><dd>' . esc_html( $pair[1] ) . '</dd></div>';
		}
		echo '</dl>';
	}

	public static function render_single_product_quote_box() {
		if ( self::$rendered_box ) {
			return;
		}
		$product = function_exists( 'wc_get_product' ) ? wc_get_product( get_queried_object_id() ) : false;
		if ( ! $product instanceof WC_Product ) {
			return;
		}
		self::$rendered_box = true;
		$settings    = tcq_get_settings();
		$pid         = $product->get_id();
		$meta        = TCQ_Product_Meta::get_meta( $pid );
		$in_stock    = $product->is_in_stock();
		$is_variable = $product->is_type( 'variable' );
		$min_qty     = max( 1, (int) $meta['min_qty'] );
		$btn_label   = '' !== $meta['button_label'] ? $meta['button_label'] : $settings['default_button_label'];
		$var_map     = array();
		$var_attrs   = array();
		$needs_fallback_selects = false;
		if ( $is_variable ) {
			$avail = $product->get_available_variations();
			if ( ! empty( $avail ) ) {
				foreach ( $avail as $v ) {
					$var_map[] = array(
						'variation_id' => (int) $v['variation_id'],
						'sku'          => isset( $v['sku'] ) ? (string) $v['sku'] : '',
						'is_in_stock'  => ! empty( $v['is_in_stock'] ),
						'attributes'   => isset( $v['attributes'] ) ? $v['attributes'] : array(),
					);
				}
			} else {
				// Variations without prices (Price on request) still expose their registered options for quoting.
				$needs_fallback_selects = true;
				foreach ( $product->get_children() as $cid ) {
					$child = wc_get_product( $cid );
					if ( ! $child instanceof WC_Product_Variation || 'publish' !== $child->get_status() ) {
						continue;
					}
					$var_map[] = array(
						'variation_id' => (int) $child->get_id(),
						'sku'          => (string) $child->get_sku(),
						'is_in_stock'  => $child->is_in_stock(),
						'attributes'   => $child->get_variation_attributes(),
					);
				}
			}
			$var_attrs = $product->get_variation_attributes();
		}
		?>
		<div class="tcq-single-box" data-tcq-single-box data-product-id="<?php echo esc_attr( (string) $pid ); ?>" data-variable="<?php echo $is_variable ? '1' : '0'; ?>" data-variations="<?php echo esc_attr( wp_json_encode( $var_map ) ); ?>">
			<?php if ( $is_variable && $needs_fallback_selects && ! empty( $var_attrs ) ) : ?>
				<div class="tcq-single-box__attrs" data-tcq-fallback-attrs>
					<?php
					foreach ( $var_attrs as $attr_name => $options ) :
						$field_name = 'attribute_' . sanitize_title( $attr_name );
						$field_id   = 'tcq-attr-' . sanitize_title( $attr_name );
						$label      = wc_attribute_label( $attr_name, $product );
						?>
						<div class="tcq-single-box__note">
							<label for="<?php echo esc_attr( $field_id ); ?>"><?php echo esc_html( $label ); ?></label>
							<select id="<?php echo esc_attr( $field_id ); ?>" name="<?php echo esc_attr( $field_name ); ?>">
								<option value=""><?php echo esc_html__( 'Choose an option', 'talab-catalog-quotes' ); ?></option>
								<?php
								foreach ( (array) $options as $opt_val ) :
									$opt_label = $opt_val;
									if ( taxonomy_exists( $attr_name ) ) {
										$term = get_term_by( 'slug', $opt_val, $attr_name );
										if ( $term && ! is_wp_error( $term ) ) {
											$opt_label = $term->name;
										}
									}
									?>
									<option value="<?php echo esc_attr( $opt_val ); ?>"><?php echo esc_html( $opt_label ); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<div class="tcq-single-box__row">
				<label for="tcq-single-qty-<?php echo esc_attr( (string) $pid ); ?>"><?php echo esc_html__( 'Quantity', 'talab-catalog-quotes' ); ?><?php echo '' !== $meta['unit'] ? ' (' . esc_html( $meta['unit'] ) . ')' : ''; ?></label>
				<input type="number" id="tcq-single-qty-<?php echo esc_attr( (string) $pid ); ?>" name="tcq_single_qty" class="tcq-qty-input" data-tcq-single-qty min="<?php echo esc_attr( (string) $min_qty ); ?>" max="9999" step="1" value="<?php echo esc_attr( (string) $min_qty ); ?>" <?php disabled( ! $in_stock && ! $is_variable ); ?> />
			</div>

			<?php if ( ! empty( $settings['allow_custom_note'] ) ) : ?>
				<div class="tcq-single-box__note">
					<label for="tcq-single-note-<?php echo esc_attr( (string) $pid ); ?>"><?php echo esc_html__( 'Optional note (custom size, trim, etc.)', 'talab-catalog-quotes' ); ?></label>
					<input type="text" id="tcq-single-note-<?php echo esc_attr( (string) $pid ); ?>" data-tcq-single-note maxlength="140" placeholder="<?php echo esc_attr__( 'Example: 235 cm custom width', 'talab-catalog-quotes' ); ?>" />
				</div>
			<?php endif; ?>

			<p class="tcq-inline-error" data-tcq-single-error role="alert" hidden></p>

			<div class="tcq-single-box__actions">
				<button
					type="button"
					class="tcq-btn tcq-btn--secondary tcq-btn--full"
					data-tcq-single-add
					data-name="<?php echo esc_attr( $product->get_name() ); ?>"
					data-sku="<?php echo esc_attr( $product->get_sku() ); ?>"
					data-url="<?php echo esc_url( wp_get_shortlink( $pid ) ? wp_get_shortlink( $pid ) : $product->get_permalink() ); ?>"
					data-unit="<?php echo esc_attr( $meta['unit'] ); ?>"
					data-pcs="<?php echo esc_attr( (string) $meta['pcs_per_unit'] ); ?>"
					data-min="<?php echo esc_attr( (string) $min_qty ); ?>"
					data-in-stock="<?php echo $in_stock ? '1' : '0'; ?>"
					<?php disabled( ! $in_stock && ! $is_variable ); ?>
				>
					<?php echo esc_html( ( ! $in_stock && ! $is_variable ) ? __( 'Out of stock', 'talab-catalog-quotes' ) : $btn_label ); ?>
				</button>
			</div>
		</div>
		<?php
	}

	public static function render_drawer_and_bars() {
		$settings    = tcq_get_settings();
		$has_wa      = '' !== tcq_sanitize_whatsapp_number( $settings['whatsapp_number'] );
		$is_admin    = current_user_can( 'manage_options' );
		?>
		<div class="tcq-sr-live screen-reader-text" aria-live="polite" aria-atomic="true" data-tcq-live></div>

		<button type="button" class="tcq-fab" data-tcq-open-drawer data-tcq-fab aria-label="<?php echo esc_attr__( 'Open quote list', 'talab-catalog-quotes' ); ?>">
			<span><?php echo esc_html__( 'Quote list', 'talab-catalog-quotes' ); ?></span>
			<span class="tcq-count-pill" data-tcq-count>0</span>
		</button>

		<div class="tcq-mobile-bar" data-tcq-mobile-bar hidden>
			<div class="tcq-mobile-bar__inner">
				<span class="tcq-mobile-bar__text">
					<?php echo esc_html__( 'Quote list', 'talab-catalog-quotes' ); ?>
					(<strong data-tcq-count>0</strong>)
				</span>
				<button type="button" class="tcq-btn tcq-btn--secondary tcq-btn--sm" data-tcq-open-drawer>
					<?php echo esc_html__( 'Review & send', 'talab-catalog-quotes' ); ?>
				</button>
			</div>
		</div>

		<div class="tcq-backdrop" data-tcq-backdrop hidden></div>
		<aside class="tcq-drawer" id="tcq-drawer" role="dialog" aria-modal="true" aria-labelledby="tcq-drawer-title" hidden tabindex="-1">
			<div class="tcq-drawer__head">
				<h2 id="tcq-drawer-title"><?php echo esc_html__( 'Your quote request list', 'talab-catalog-quotes' ); ?></h2>
				<button type="button" class="tcq-drawer__close" data-tcq-close-drawer aria-label="<?php echo esc_attr__( 'Close quote list', 'talab-catalog-quotes' ); ?>">&times;</button>
			</div>

			<div class="tcq-drawer__body">
				<div class="tcq-warnings" data-tcq-warnings role="alert" hidden></div>

				<div class="tcq-vehicle-box" data-tcq-vehicle-box>
					<label for="tcq-drawer-vehicle"><?php echo esc_html__( 'Selected vehicle (optional)', 'talab-catalog-quotes' ); ?></label>
					<input type="text" id="tcq-drawer-vehicle" data-tcq-drawer-vehicle maxlength="120" placeholder="<?php echo esc_attr__( 'e.g. Renault Logan 2018 Manual', 'talab-catalog-quotes' ); ?>" />
				</div>

				<div class="tcq-items" data-tcq-items></div>

				<div class="tcq-preview-wrap" data-tcq-preview-wrap hidden>
					<label for="tcq-message-preview"><?php echo esc_html__( 'Review your message before sending', 'talab-catalog-quotes' ); ?></label>
					<textarea id="tcq-message-preview" class="tcq-preview" rows="8" readonly data-tcq-preview></textarea>
					<p class="tcq-length-warning" data-tcq-length-warning hidden></p>
					<p class="tcq-privacy-note"><?php echo esc_html__( 'No data is sent to WhatsApp until you click the button below. Clicking opens WhatsApp with your prepared text so you can review and send it yourself — it does not record a purchase order or clear your list.', 'talab-catalog-quotes' ); ?></p>
				</div>

				<?php if ( ! $has_wa ) : ?>
					<p class="tcq-no-wa-note">
						<?php echo esc_html__( 'Copy the formatted message above and send it via the merchant’s preferred contact channel.', 'talab-catalog-quotes' ); ?>
						<?php if ( $is_admin ) : ?>
							<br /><a href="<?php echo esc_url( admin_url( 'options-general.php?page=talab-catalog-quotes' ) ); ?>"><?php echo esc_html__( 'Admin notice: add your WhatsApp number in Settings → Catalog Quotes to enable the WhatsApp button.', 'talab-catalog-quotes' ); ?></a>
						<?php endif; ?>
					</p>
				<?php endif; ?>
			</div>

			<div class="tcq-drawer__foot" data-tcq-foot hidden>
				<?php if ( $has_wa ) : ?>
					<a class="tcq-btn tcq-btn--whatsapp tcq-btn--full" href="#" target="_blank" rel="noopener noreferrer" data-tcq-wa-link>
						<?php echo esc_html__( 'Open WhatsApp with this list', 'talab-catalog-quotes' ); ?>
					</a>
				<?php endif; ?>
				<div class="tcq-drawer__foot-row">
					<button type="button" class="tcq-btn <?php echo $has_wa ? 'tcq-btn--outline' : 'tcq-btn--primary'; ?>" data-tcq-copy>
						<?php echo esc_html__( 'Copy message', 'talab-catalog-quotes' ); ?>
					</button>
					<button type="button" class="tcq-btn tcq-btn--ghost" data-tcq-clear>
						<?php echo esc_html__( 'Clear list', 'talab-catalog-quotes' ); ?>
					</button>
				</div>
				<p class="tcq-copy-status" data-tcq-copy-status aria-live="polite"></p>
			</div>
		</aside>
		<?php
	}
}
