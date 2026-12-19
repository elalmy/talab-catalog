<?php
/**
 * Plugin Name:       Talab Catalog Quotes
 * Plugin URI:        https://ahmed-abdelhamed.com/
 * Description:       Lightweight, optional multi-item quote list, wholesale quick-order table, Year/Make/Model vehicle filter, and WhatsApp quotation message builder for WooCommerce catalogs.
 * Version:           1.0.0
 * Requires at least: 6.6
 * Requires PHP:      7.4
 * Author:            Ahmed Abdelhamed
 * Author URI:        https://ahmed-abdelhamed.com/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       talab-catalog-quotes
 * Domain Path:       /languages
 *
 * @package Talab_Catalog_Quotes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TCQ_VERSION', '1.0.0' );
define( 'TCQ_PLUGIN_FILE', __FILE__ );
define( 'TCQ_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'TCQ_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'TCQ_OPTION_KEY', 'tcq_settings' );

/**
 * Loads plugin text domain for bundled Arabic and community translations.
 */
function tcq_load_textdomain() {
	load_plugin_textdomain(
		'talab-catalog-quotes',
		false,
		dirname( plugin_basename( __FILE__ ) ) . '/languages'
	);
}
add_action( 'init', 'tcq_load_textdomain', 0 );

/**
 * Returns default plugin settings merged with saved values.
 *
 * Note: whatsapp_number is intentionally empty by default, and catalog_only_mode /
 * hide_prices are disabled by default so activating the plugin never breaks an active store.
 *
 * @return array<string, mixed>
 */
function tcq_get_settings() {
	$defaults = array(
		'whatsapp_number'        => '',
		'catalog_only_mode'      => 0,
		'hide_prices'            => 0,
		'allow_custom_note'      => 1,
		'price_on_request_label' => __( 'Price on request', 'talab-catalog-quotes' ),
		'default_button_label'   => __( 'Add to quote request', 'talab-catalog-quotes' ),
		'message_greeting'       => __( 'Hello, I would like a price quote and availability confirmation for the following items:', 'talab-catalog-quotes' ),
		'message_closing'        => __( 'Please confirm availability, exact fit/options, and delivery time.', 'talab-catalog-quotes' ),
	);

	$saved = get_option( TCQ_OPTION_KEY, array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}

	return wp_parse_args( $saved, $defaults );
}

/**
 * Sanitizes an international phone number to digits only for wa.me links.
 *
 * @param string $raw Raw input.
 * @return string Digits only, or empty string if invalid.
 */
function tcq_sanitize_whatsapp_number( $raw ) {
	$digits = preg_replace( '/\D+/', '', (string) $raw );
	if ( ! is_string( $digits ) ) {
		return '';
	}
	$len = strlen( $digits );
	if ( $len < 8 || $len > 15 ) {
		return '';
	}
	return $digits;
}

/**
 * Declares compatibility with WooCommerce High-Performance Order Storage (HPOS).
 */
function tcq_declare_wc_hpos_compatibility() {
	if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
	}
}
add_action( 'before_woocommerce_init', 'tcq_declare_wc_hpos_compatibility' );

require_once TCQ_PLUGIN_DIR . 'includes/class-tcq-settings.php';

/**
 * Bootstraps plugin modules once plugins are loaded.
 */
function tcq_bootstrap() {
	TCQ_Settings::init();

	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	require_once TCQ_PLUGIN_DIR . 'includes/class-tcq-product-meta.php';
	require_once TCQ_PLUGIN_DIR . 'includes/class-tcq-ymm.php';
	require_once TCQ_PLUGIN_DIR . 'includes/class-tcq-ajax.php';
	require_once TCQ_PLUGIN_DIR . 'includes/class-tcq-shortcodes.php';
	require_once TCQ_PLUGIN_DIR . 'includes/class-tcq-frontend.php';

	TCQ_Product_Meta::init();
	TCQ_YMM::init();
	TCQ_Ajax::init();
	TCQ_Shortcodes::init();
	TCQ_Frontend::init();
}
add_action( 'plugins_loaded', 'tcq_bootstrap', 20 );
