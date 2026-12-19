<?php
/**
 * Shortcodes for YMM filtering, wholesale quick-order table, live catalog grid, and drawer trigger.
 *
 * @package Talab_Catalog_Quotes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class TCQ_Shortcodes {

	public static function init() {
		add_shortcode( 'tcq_ymm_filter', array( __CLASS__, 'render_ymm_filter' ) );
		add_shortcode( 'tcq_quick_order', array( __CLASS__, 'render_quick_order' ) );
		add_shortcode( 'tcq_catalog_grid', array( __CLASS__, 'render_catalog_grid' ) );
		add_shortcode( 'tcq_quote_button', array( __CLASS__, 'render_quote_button' ) );
	}

	public static function render_ymm_filter( $atts ) {
		$atts = shortcode_atts(
			array(
				'action' => '',
			),
			$atts,
			'tcq_ymm_filter'
		);

		$index = TCQ_YMM::get_index();
		if ( empty( $index ) ) {
			return '<div class="tcq-empty">' . esc_html__( 'No vehicle compatibility records have been entered yet.', 'talab-catalog-quotes' ) . '</div>';
		}

		$sel    = TCQ_YMM::get_request_selection();
		$action = '' !== $atts['action'] ? esc_url( $atts['action'] ) : esc_url( get_permalink() ? get_permalink() : home_url( '/' ) );
		$models = ( '' !== $sel['make'] && isset( $index[ $sel['make'] ] ) ) ? array_keys( $index[ $sel['make'] ] ) : array();
		$years  = ( '' !== $sel['make'] && '' !== $sel['model'] && isset( $index[ $sel['make'] ][ $sel['model'] ] ) ) ? $index[ $sel['make'] ][ $sel['model'] ] : array();

		ob_start();
		?>
		<form class="tcq-ymm-form" method="get" action="<?php echo $action; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>" data-tcq-ymm data-index="<?php echo esc_attr( wp_json_encode( $index ) ); ?>" aria-label="<?php echo esc_attr__( 'Filter parts by vehicle', 'talab-catalog-quotes' ); ?>">
			<div class="tcq-ymm-grid">
				<div class="tcq-ymm-field">
					<label for="tcq-ymm-make"><?php echo esc_html__( 'Make', 'talab-catalog-quotes' ); ?></label>
					<select id="tcq-ymm-make" name="tcq_make" data-tcq-make>
						<option value=""><?php echo esc_html__( 'Select make', 'talab-catalog-quotes' ); ?></option>
						<?php foreach ( array_keys( $index ) as $make ) : ?>
							<option value="<?php echo esc_attr( $make ); ?>" <?php selected( $sel['make'], $make ); ?>><?php echo esc_html( $make ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="tcq-ymm-field">
					<label for="tcq-ymm-model"><?php echo esc_html__( 'Model', 'talab-catalog-quotes' ); ?></label>
					<select id="tcq-ymm-model" name="tcq_model" data-tcq-model <?php disabled( empty( $models ) ); ?>>
						<option value=""><?php echo esc_html__( 'Select model', 'talab-catalog-quotes' ); ?></option>
						<?php foreach ( $models as $model ) : ?>
							<option value="<?php echo esc_attr( $model ); ?>" <?php selected( $sel['model'], $model ); ?>><?php echo esc_html( $model ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="tcq-ymm-field">
					<label for="tcq-ymm-year"><?php echo esc_html__( 'Year', 'talab-catalog-quotes' ); ?></label>
					<select id="tcq-ymm-year" name="tcq_year" data-tcq-year <?php disabled( empty( $years ) ); ?>>
						<option value=""><?php echo esc_html__( 'Select year', 'talab-catalog-quotes' ); ?></option>
						<?php foreach ( $years as $year ) : ?>
							<option value="<?php echo esc_attr( $year ); ?>" <?php selected( $sel['year'], $year ); ?>><?php echo esc_html( $year ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="tcq-ymm-field">
					<label for="tcq-ymm-trim"><?php echo esc_html__( 'Transmission / trim (optional)', 'talab-catalog-quotes' ); ?></label>
					<input type="text" id="tcq-ymm-trim" name="tcq_trim" data-tcq-trim value="<?php echo esc_attr( $sel['trim'] ); ?>" placeholder="<?php echo esc_attr__( 'e.g. Manual', 'talab-catalog-quotes' ); ?>" />
				</div>

				<div class="tcq-ymm-actions">
					<button type="submit" class="tcq-btn tcq-btn--primary"><?php echo esc_html__( 'Filter parts', 'talab-catalog-quotes' ); ?></button>
					<?php if ( '' !== $sel['make'] || '' !== $sel['model'] || '' !== $sel['year'] ) : ?>
						<a class="tcq-btn tcq-btn--ghost" href="<?php echo $action; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>" data-tcq-ymm-clear><?php echo esc_html__( 'Clear', 'talab-catalog-quotes' ); ?></a>
					<?php endif; ?>
				</div>
			</div>
			<p class="tcq-ymm-caption"><?php echo esc_html__( 'Only exact Make, Model, and Year combinations entered by the merchant are shown. Selected vehicle details are attached to your quote list.', 'talab-catalog-quotes' ); ?></p>
		</form>
		<?php
		return (string) ob_get_clean();
	}

	public static function render_quick_order( $atts ) {
		$atts = shortcode_atts(
			array(
				'category' => '',
				'limit'    => 24,
			),
			$atts,
			'tcq_quick_order'
		);

		$args = array(
			'status'  => 'publish',
			'limit'   => absint( $atts['limit'] ) > 0 ? absint( $atts['limit'] ) : 24,
			'orderby' => 'title',
			'order'   => 'ASC',
		);

		if ( '' !== trim( $atts['category'] ) ) {
			$args['category'] = array_map( 'sanitize_title', explode( ',', $atts['category'] ) );
		}

		$products = wc_get_products( $args );
		if ( empty( $products ) ) {
			return '<div class="tcq-empty">' . esc_html__( 'No wholesale items found in this category yet.', 'talab-catalog-quotes' ) . '</div>';
		}

		ob_start();
		?>
		<div class="tcq-quick-order" id="tcq-quick-order">
			<div class="tcq-quick-order__head">
				<p class="tcq-quick-order__hint"><?php echo esc_html__( 'Enter carton counts below and add each item to your quote list. Pieces per carton stay separate from your ordered carton quantity.', 'talab-catalog-quotes' ); ?></p>
				<button type="button" class="tcq-btn tcq-btn--secondary" data-tcq-open-drawer>
					<?php echo esc_html__( 'Request wholesale price', 'talab-catalog-quotes' ); ?>
					<span class="tcq-count-pill" data-tcq-count>0</span>
				</button>
			</div>

			<div class="tcq-table-wrap">
				<table class="tcq-table tcq-qo-table">
					<thead>
						<tr>
							<th><?php echo esc_html__( 'SKU', 'talab-catalog-quotes' ); ?></th>
							<th><?php echo esc_html__( 'Item', 'talab-catalog-quotes' ); ?></th>
							<th><?php echo esc_html__( 'Capacity / size', 'talab-catalog-quotes' ); ?></th>
							<th><?php echo esc_html__( 'Order unit', 'talab-catalog-quotes' ); ?></th>
							<th><?php echo esc_html__( 'Pieces / carton', 'talab-catalog-quotes' ); ?></th>
							<th><?php echo esc_html__( 'Min. order', 'talab-catalog-quotes' ); ?></th>
							<th><?php echo esc_html__( 'Quantity', 'talab-catalog-quotes' ); ?></th>
							<th><span class="screen-reader-text"><?php echo esc_html__( 'Action', 'talab-catalog-quotes' ); ?></span></th>
						</tr>
					</thead>
					<tbody>
						<?php
						foreach ( $products as $product ) :
							$pid      = $product->get_id();
							$meta     = TCQ_Product_Meta::get_meta( $pid );
							$in_stock = $product->is_in_stock();
							$unit     = '' !== $meta['unit'] ? $meta['unit'] : __( 'carton', 'talab-catalog-quotes' );
							$min_qty  = max( 1, (int) $meta['min_qty'] );
							?>
							<tr data-tcq-qo-row>
								<td data-label="<?php echo esc_attr__( 'SKU', 'talab-catalog-quotes' ); ?>"><bdi dir="ltr" class="tcq-sku"><?php echo esc_html( $product->get_sku() ); ?></bdi></td>
								<td data-label="<?php echo esc_attr__( 'Item', 'talab-catalog-quotes' ); ?>">
									<a class="tcq-qo-name" href="<?php echo esc_url( $product->get_permalink() ); ?>"><?php echo esc_html( $product->get_name() ); ?></a>
									<?php if ( ! $in_stock ) : ?>
										<span class="tcq-stock tcq-stock--out"><?php echo esc_html__( 'Out of stock', 'talab-catalog-quotes' ); ?></span>
									<?php endif; ?>
								</td>
								<td data-label="<?php echo esc_attr__( 'Capacity / size', 'talab-catalog-quotes' ); ?>"><?php echo esc_html( '' !== $meta['capacity'] ? $meta['capacity'] : '—' ); ?></td>
								<td data-label="<?php echo esc_attr__( 'Order unit', 'talab-catalog-quotes' ); ?>"><strong><?php echo esc_html( $unit ); ?></strong></td>
								<td data-label="<?php echo esc_attr__( 'Pieces / carton', 'talab-catalog-quotes' ); ?>"><?php echo $meta['pcs_per_unit'] > 0 ? esc_html( (string) $meta['pcs_per_unit'] ) : '—'; ?></td>
								<td data-label="<?php echo esc_attr__( 'Min. order', 'talab-catalog-quotes' ); ?>"><?php echo esc_html( $min_qty . ' ' . $unit ); ?></td>
								<td data-label="<?php echo esc_attr__( 'Quantity', 'talab-catalog-quotes' ); ?>">
									<input type="number" id="tcq-qo-qty-<?php echo esc_attr( (string) $pid ); ?>" name="tcq_qty[<?php echo esc_attr( (string) $pid ); ?>]" class="tcq-qty-input" data-tcq-qo-qty min="<?php echo esc_attr( (string) $min_qty ); ?>" max="9999" step="1" value="<?php echo esc_attr( (string) $min_qty ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: Item name. */ __( 'Quantity for %s', 'talab-catalog-quotes' ), $product->get_name() ) ); ?>" <?php disabled( ! $in_stock ); ?> />
								</td>
								<td>
									<button
										type="button"
										class="tcq-btn tcq-btn--primary tcq-btn--sm"
										data-tcq-add
										data-product-id="<?php echo esc_attr( (string) $pid ); ?>"
										data-variation-id="0"
										data-name="<?php echo esc_attr( $product->get_name() ); ?>"
										data-sku="<?php echo esc_attr( $product->get_sku() ); ?>"
										data-url="<?php echo esc_url( wp_get_shortlink( $pid ) ? wp_get_shortlink( $pid ) : $product->get_permalink() ); ?>"
										data-unit="<?php echo esc_attr( $unit ); ?>"
										data-pcs="<?php echo esc_attr( (string) $meta['pcs_per_unit'] ); ?>"
										data-min="<?php echo esc_attr( (string) $min_qty ); ?>"
										data-in-stock="<?php echo $in_stock ? '1' : '0'; ?>"
										<?php disabled( ! $in_stock ); ?>
									>
										<?php echo esc_html( $in_stock ? __( 'Add to list', 'talab-catalog-quotes' ) : __( 'Unavailable', 'talab-catalog-quotes' ) ); ?>
									</button>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>
		<?php
		return (string) ob_get_clean();
	}

	public static function render_catalog_grid( $atts ) {
		$atts = shortcode_atts(
			array(
				'category'   => '',
				'columns'    => 3,
				'limit'      => 12,
				'filter_ymm' => 'no',
				'style'      => 'catalog',
			),
			$atts,
			'tcq_catalog_grid'
		);

		$args = array(
			'status'  => 'publish',
			'limit'   => absint( $atts['limit'] ) > 0 ? absint( $atts['limit'] ) : 12,
			'orderby' => 'title',
			'order'   => 'ASC',
		);

		if ( '' !== trim( $atts['category'] ) ) {
			$args['category'] = array_map( 'sanitize_title', explode( ',', $atts['category'] ) );
		}

		$products = wc_get_products( $args );
		$sel      = TCQ_YMM::get_request_selection();
		if ( 'yes' === $atts['filter_ymm'] ) {
			$products = array_values(
				array_filter(
					$products,
					static function ( $p ) use ( $sel ) {
						return TCQ_YMM::product_matches( $p->get_id(), $sel );
					}
				)
			);
		}

		if ( empty( $products ) ) {
			return '<div class="tcq-empty">' . esc_html__( 'No matching items found for the selected filter or category.', 'talab-catalog-quotes' ) . '</div>';
		}

		$settings = tcq_get_settings();
		$cols     = max( 1, min( 4, absint( $atts['columns'] ) ) );
		$style    = 'editorial' === $atts['style'] ? 'tcq-grid--editorial' : '';

		ob_start();
		if ( 'yes' === $atts['filter_ymm'] && '' !== $sel['make'] ) {
			$summary = trim( $sel['make'] . ' ' . $sel['model'] . ' ' . $sel['year'] . ' ' . $sel['trim'] );
			echo '<p class="tcq-filter-summary">' . esc_html(
				sprintf(
					/* translators: 1: Vehicle label, 2: Matching item count. */
					__( 'Showing %2$d compatible item(s) for: %1$s', 'talab-catalog-quotes' ),
					$summary,
					count( $products )
				)
			) . '</p>';
		}
		?>
		<div class="tcq-grid <?php echo esc_attr( $style ); ?>" style="--tcq-cols:<?php echo esc_attr( (string) $cols ); ?>">
			<?php
			foreach ( $products as $product ) :
				$pid         = $product->get_id();
				$meta        = TCQ_Product_Meta::get_meta( $pid );
				$in_stock    = $product->is_in_stock();
				$is_variable = $product->is_type( 'variable' );
				$btn_label   = '' !== $meta['button_label'] ? $meta['button_label'] : $settings['default_button_label'];
				$img_id      = $product->get_image_id();
				?>
				<article class="tcq-card">
					<a class="tcq-card__media" href="<?php echo esc_url( $product->get_permalink() ); ?>">
						<?php
						if ( $img_id ) {
							echo wp_get_attachment_image( $img_id, 'medium_large', false, array( 'loading' => 'lazy' ) );
						} else {
							echo '<div class="tcq-card__placeholder" aria-hidden="true">' . esc_html__( 'No image', 'talab-catalog-quotes' ) . '</div>';
						}
						?>
					</a>
					<div class="tcq-card__body">
						<div class="tcq-card__meta-row">
							<?php if ( '' !== $product->get_sku() ) : ?>
								<bdi dir="ltr" class="tcq-sku"><?php echo esc_html( $product->get_sku() ); ?></bdi>
							<?php endif; ?>
							<span class="tcq-stock <?php echo $in_stock ? 'tcq-stock--in' : 'tcq-stock--out'; ?>">
								<?php echo esc_html( $in_stock ? __( 'In stock', 'talab-catalog-quotes' ) : __( 'Out of stock', 'talab-catalog-quotes' ) ); ?>
							</span>
						</div>

						<h3 class="tcq-card__title">
							<a href="<?php echo esc_url( $product->get_permalink() ); ?>"><?php echo esc_html( $product->get_name() ); ?></a>
						</h3>

						<?php if ( '' !== $meta['manufacturer'] || '' !== $meta['unit'] ) : ?>
							<p class="tcq-card__sub">
								<?php
								$bits = array();
								if ( '' !== $meta['manufacturer'] ) {
									$bits[] = $meta['manufacturer'];
								}
								if ( '' !== $meta['unit'] ) {
									$bits[] = $meta['unit'];
								}
								echo esc_html( implode( ' · ', $bits ) );
								?>
							</p>
						<?php endif; ?>

						<p class="tcq-card__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></p>

						<div class="tcq-card__actions">
							<?php if ( $is_variable ) : ?>
								<a class="tcq-btn tcq-btn--outline tcq-btn--full" href="<?php echo esc_url( $product->get_permalink() ); ?>">
									<?php echo esc_html( '' !== $meta['button_label'] ? $meta['button_label'] : __( 'Select options', 'talab-catalog-quotes' ) ); ?>
								</a>
							<?php else : ?>
								<button
									type="button"
									class="tcq-btn tcq-btn--primary tcq-btn--full"
									data-tcq-add
									data-product-id="<?php echo esc_attr( (string) $pid ); ?>"
									data-variation-id="0"
									data-name="<?php echo esc_attr( $product->get_name() ); ?>"
									data-sku="<?php echo esc_attr( $product->get_sku() ); ?>"
									data-url="<?php echo esc_url( wp_get_shortlink( $pid ) ? wp_get_shortlink( $pid ) : $product->get_permalink() ); ?>"
									data-unit="<?php echo esc_attr( $meta['unit'] ); ?>"
									data-pcs="<?php echo esc_attr( (string) $meta['pcs_per_unit'] ); ?>"
									data-min="<?php echo esc_attr( (string) max( 1, (int) $meta['min_qty'] ) ); ?>"
									data-in-stock="<?php echo $in_stock ? '1' : '0'; ?>"
									<?php disabled( ! $in_stock ); ?>
								>
									<?php echo esc_html( $in_stock ? $btn_label : __( 'Out of stock', 'talab-catalog-quotes' ) ); ?>
								</button>
							<?php endif; ?>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
		<?php
		return (string) ob_get_clean();
	}

	public static function render_quote_button( $atts ) {
		$atts = shortcode_atts(
			array(
				'label' => __( 'Quote list', 'talab-catalog-quotes' ),
			),
			$atts,
			'tcq_quote_button'
		);

		return '<button type="button" class="tcq-btn tcq-btn--secondary" data-tcq-open-drawer>' .
			esc_html( $atts['label'] ) .
			' <span class="tcq-count-pill" data-tcq-count>0</span></button>';
	}
}
