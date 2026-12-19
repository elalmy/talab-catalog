<?php
/**
 * Admin settings page for Talab Catalog Quotes.
 *
 * @package Talab_Catalog_Quotes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class TCQ_Settings {

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'register_menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'register_settings' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( TCQ_PLUGIN_FILE ), array( __CLASS__, 'action_links' ) );
	}

	public static function register_menu() {
		add_options_page(
			__( 'Talab Catalog Quotes', 'talab-catalog-quotes' ),
			__( 'Catalog Quotes', 'talab-catalog-quotes' ),
			'manage_options',
			'talab-catalog-quotes',
			array( __CLASS__, 'render_page' )
		);
	}

	public static function action_links( $links ) {
		$url          = admin_url( 'options-general.php?page=talab-catalog-quotes' );
		$settings_lnk = '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Settings', 'talab-catalog-quotes' ) . '</a>';
		array_unshift( $links, $settings_lnk );
		return $links;
	}

	public static function register_settings() {
		register_setting(
			'tcq_settings_group',
			TCQ_OPTION_KEY,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( __CLASS__, 'sanitize' ),
				'default'           => tcq_get_settings(),
			)
		);
	}

	public static function sanitize( $input ) {
		if ( ! is_array( $input ) ) {
			$input = array();
		}

		$raw_phone = isset( $input['whatsapp_number'] ) ? sanitize_text_field( wp_unslash( $input['whatsapp_number'] ) ) : '';
		$phone     = '';
		if ( '' !== trim( $raw_phone ) ) {
			$phone = tcq_sanitize_whatsapp_number( $raw_phone );
			if ( '' === $phone ) {
				add_settings_error(
					TCQ_OPTION_KEY,
					'tcq_invalid_phone',
					__( 'The WhatsApp number must contain 8 to 15 digits in international format (for example: 201000000000). It was not saved.', 'talab-catalog-quotes' ),
					'error'
				);
			}
		}

		return array(
			'whatsapp_number'        => $phone,
			'catalog_only_mode'      => ! empty( $input['catalog_only_mode'] ) ? 1 : 0,
			'hide_prices'            => ! empty( $input['hide_prices'] ) ? 1 : 0,
			'allow_custom_note'      => ! empty( $input['allow_custom_note'] ) ? 1 : 0,
			'price_on_request_label' => isset( $input['price_on_request_label'] ) ? sanitize_text_field( wp_unslash( $input['price_on_request_label'] ) ) : '',
			'default_button_label'   => isset( $input['default_button_label'] ) ? sanitize_text_field( wp_unslash( $input['default_button_label'] ) ) : '',
			'message_greeting'       => isset( $input['message_greeting'] ) ? sanitize_textarea_field( wp_unslash( $input['message_greeting'] ) ) : '',
			'message_closing'        => isset( $input['message_closing'] ) ? sanitize_textarea_field( wp_unslash( $input['message_closing'] ) ) : '',
		);
	}

	public static function render_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$settings = tcq_get_settings();
		?>
		<div class="wrap">
			<h1><?php echo esc_html__( 'Talab Catalog Quotes — Settings', 'talab-catalog-quotes' ); ?></h1>

			<?php if ( ! class_exists( 'WooCommerce' ) ) : ?>
				<div class="notice notice-warning">
					<p><?php echo esc_html__( 'WooCommerce is currently inactive. Activate WooCommerce to display quote buttons, quick-order tables, and vehicle compatibility filters on your products.', 'talab-catalog-quotes' ); ?></p>
				</div>
			<?php endif; ?>

			<?php if ( '' === $settings['whatsapp_number'] ) : ?>
				<div class="notice notice-info">
					<p><?php echo esc_html__( 'No WhatsApp number is configured yet. Visitors can still build a quote list and copy the formatted message text, while the “Open WhatsApp” button remains hidden until you enter a valid international number below.', 'talab-catalog-quotes' ); ?></p>
				</div>
			<?php endif; ?>

			<form method="post" action="options.php">
				<?php settings_fields( 'tcq_settings_group' ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row">
							<label for="tcq_whatsapp_number"><?php echo esc_html__( 'WhatsApp number (international)', 'talab-catalog-quotes' ); ?></label>
						</th>
						<td>
							<input type="text" id="tcq_whatsapp_number" name="<?php echo esc_attr( TCQ_OPTION_KEY ); ?>[whatsapp_number]" value="<?php echo esc_attr( $settings['whatsapp_number'] ); ?>" class="regular-text" dir="ltr" placeholder="201000000000" />
							<p class="description"><?php echo esc_html__( 'Digits only including country code, with no plus sign, spaces, or leading zeros (8–15 digits). Leave blank to disable the WhatsApp link and use copy-to-clipboard only.', 'talab-catalog-quotes' ); ?></p>
						</td>
					</tr>

					<tr>
						<th scope="row"><?php echo esc_html__( 'Store display mode', 'talab-catalog-quotes' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="<?php echo esc_attr( TCQ_OPTION_KEY ); ?>[catalog_only_mode]" value="1" <?php checked( 1, (int) $settings['catalog_only_mode'] ); ?> />
								<?php echo esc_html__( 'Enable catalog-only mode (hide standard WooCommerce Add to Cart buttons)', 'talab-catalog-quotes' ); ?>
							</label>
							<br /><br />
							<label>
								<input type="checkbox" name="<?php echo esc_attr( TCQ_OPTION_KEY ); ?>[hide_prices]" value="1" <?php checked( 1, (int) $settings['hide_prices'] ); ?> />
								<?php echo esc_html__( 'Replace all displayed prices with the “Price on request” label', 'talab-catalog-quotes' ); ?>
							</label>
							<p class="description"><?php echo esc_html__( 'Both options are off by default. Products with an empty price always show the “Price on request” label, while products priced at 0 continue to display 0.', 'talab-catalog-quotes' ); ?></p>
						</td>
					</tr>

					<tr>
						<th scope="row"><?php echo esc_html__( 'Optional item note', 'talab-catalog-quotes' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="<?php echo esc_attr( TCQ_OPTION_KEY ); ?>[allow_custom_note]" value="1" <?php checked( 1, (int) $settings['allow_custom_note'] ); ?> />
								<?php echo esc_html__( 'Allow shoppers to add a short optional note per item (such as a custom furniture width or vehicle trim)', 'talab-catalog-quotes' ); ?>
							</label>
						</td>
					</tr>

					<tr>
						<th scope="row">
							<label for="tcq_price_on_request_label"><?php echo esc_html__( '“Price on request” label', 'talab-catalog-quotes' ); ?></label>
						</th>
						<td>
							<input type="text" id="tcq_price_on_request_label" name="<?php echo esc_attr( TCQ_OPTION_KEY ); ?>[price_on_request_label]" value="<?php echo esc_attr( $settings['price_on_request_label'] ); ?>" class="regular-text" />
						</td>
					</tr>

					<tr>
						<th scope="row">
							<label for="tcq_default_button_label"><?php echo esc_html__( 'Default quote button label', 'talab-catalog-quotes' ); ?></label>
						</th>
						<td>
							<input type="text" id="tcq_default_button_label" name="<?php echo esc_attr( TCQ_OPTION_KEY ); ?>[default_button_label]" value="<?php echo esc_attr( $settings['default_button_label'] ); ?>" class="regular-text" />
						</td>
					</tr>

					<tr>
						<th scope="row">
							<label for="tcq_message_greeting"><?php echo esc_html__( 'Message opening line', 'talab-catalog-quotes' ); ?></label>
						</th>
						<td>
							<textarea id="tcq_message_greeting" name="<?php echo esc_attr( TCQ_OPTION_KEY ); ?>[message_greeting]" rows="2" class="large-text"><?php echo esc_textarea( $settings['message_greeting'] ); ?></textarea>
						</td>
					</tr>

					<tr>
						<th scope="row">
							<label for="tcq_message_closing"><?php echo esc_html__( 'Message closing line', 'talab-catalog-quotes' ); ?></label>
						</th>
						<td>
							<textarea id="tcq_message_closing" name="<?php echo esc_attr( TCQ_OPTION_KEY ); ?>[message_closing]" rows="2" class="large-text"><?php echo esc_textarea( $settings['message_closing'] ); ?></textarea>
						</td>
					</tr>
				</table>
				<?php submit_button(); ?>
			</form>

			<hr />
			<h2><?php echo esc_html__( 'Available shortcodes', 'talab-catalog-quotes' ); ?></h2>
			<ul>
				<li><code>[tcq_ymm_filter]</code> — <?php echo esc_html__( 'Cascading Make / Model / Year vehicle filter built strictly from your recorded product fitment rows.', 'talab-catalog-quotes' ); ?></li>
				<li><code>[tcq_catalog_grid category="auto-parts" columns="3" filter_ymm="yes"]</code> — <?php echo esc_html__( 'Displays live WooCommerce products for a category slug with SKU, stock, and direct Add to Quote buttons.', 'talab-catalog-quotes' ); ?></li>
				<li><code>[tcq_quick_order category="wholesale-supplies"]</code> — <?php echo esc_html__( 'Interactive desktop quick-order table (and compact mobile rows) with unit, pieces per carton, and minimum quantity.', 'talab-catalog-quotes' ); ?></li>
				<li><code>[tcq_quote_button label="Open quote list"]</code> — <?php echo esc_html__( 'Button that opens the visitor’s current quote list drawer.', 'talab-catalog-quotes' ); ?></li>
			</ul>
		</div>
		<?php
	}
}
