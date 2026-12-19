<?php
/**
 * Talab Catalog — Optional Theme Quick-Start Guide (Appearance > Talab Catalog)
 *
 * Handbook-compliant: no automatic redirect on activation, no intrusive admin notices,
 * no automatic demo importer, no upsells, and no plugin territory.
 *
 * @package Talab_Catalog
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'talab_catalog_register_guide_page' ) ) {
	/**
	 * Registers the optional quick-start guide under Appearance.
	 *
	 * @since 1.0.0
	 */
	function talab_catalog_register_guide_page() {
		add_theme_page(
			__( 'Talab Catalog theme guide', 'talab-catalog' ),
			__( 'Talab Catalog', 'talab-catalog' ),
			'edit_theme_options',
			'talab-catalog-guide',
			'talab_catalog_render_guide_page'
		);
	}
}
add_action( 'admin_menu', 'talab_catalog_register_guide_page' );

if ( ! function_exists( 'talab_catalog_enqueue_admin_guide_css' ) ) {
	/**
	 * Enqueues the guide stylesheet strictly on Appearance > Talab Catalog.
	 *
	 * @since 1.0.0
	 *
	 * @param string $hook_suffix Current admin screen hook suffix.
	 */
	function talab_catalog_enqueue_admin_guide_css( $hook_suffix ) {
		if ( 'appearance_page_talab-catalog-guide' !== $hook_suffix ) {
			return;
		}

		wp_enqueue_style(
			'talab-catalog-admin-guide',
			get_theme_file_uri( 'assets/css/admin-guide.css' ),
			array(),
			talab_catalog_get_version()
		);
	}
}
add_action( 'admin_enqueue_scripts', 'talab_catalog_enqueue_admin_guide_css' );

if ( ! function_exists( 'talab_catalog_render_guide_page' ) ) {
	/**
	 * Renders the quick-start guide page in wp-admin.
	 *
	 * @since 1.0.0
	 */
	function talab_catalog_render_guide_page() {
		if ( ! current_user_can( 'edit_theme_options' ) ) {
			return;
		}

		$new_page_url    = admin_url( 'post-new.php?post_type=page' );
		$site_editor_url = admin_url( 'site-editor.php' );
		$styles_url      = admin_url( 'site-editor.php?path=%2Fwp_global_styles' );
		$templates_url   = admin_url( 'site-editor.php?path=%2Fwp_template' );
		$reading_url     = admin_url( 'options-reading.php' );
		$plugins_url     = admin_url( 'plugin-install.php' );
		$version         = talab_catalog_get_version();
		$has_wc          = class_exists( 'WooCommerce' );

		$demos = array(
			array(
				'title'   => __( 'Auto parts catalog (Primary demo)', 'talab-catalog' ),
				'desc'    => __( 'Search-first opening for part names and SKUs, vehicle-system categories, scannable part list with LTR codes, sample compatibility table, and a “Don’t know the part number?” helper.', 'talab-catalog' ),
				'palette' => __( 'Suggested style: Default (Auto navy & orange) · Font: Cairo or IBM Plex Sans Arabic', 'talab-catalog' ),
				'image'   => get_theme_file_uri( 'assets/images/demo-auto-parts.jpg' ),
				'alt'     => __( 'Preview of the Auto Parts starter catalog layout', 'talab-catalog' ),
			),
			array(
				'title'   => __( 'Custom furniture catalog', 'talab-catalog' ),
				'desc'    => __( 'Room-led editorial layout with calm spacing, browse-by-room grid, wide product gallery, readable fabric and wood finish swatches, and centimeter measurement instructions.', 'talab-catalog' ),
				'palette' => __( 'Suggested style: Ivory and olive · Font: Tajawal or Cairo', 'talab-catalog' ),
				'image'   => get_theme_file_uri( 'assets/images/demo-custom-furniture.jpg' ),
				'alt'     => __( 'Preview of the Custom Furniture starter catalog layout', 'talab-catalog' ),
			),
			array(
				'title'   => __( 'Wholesale supplies catalog', 'talab-catalog' ),
				'desc'    => __( 'Compact B2B layout for restaurants and cafes: cups, food containers, and packaging bags with a desktop quick-order table showing SKU, capacity, carton unit, pieces per carton, and minimum quantity.', 'talab-catalog' ),
				'palette' => __( 'Suggested style: Petrol and kraft · Font: IBM Plex Sans Arabic or Cairo', 'talab-catalog' ),
				'image'   => get_theme_file_uri( 'assets/images/demo-wholesale-supplies.jpg' ),
				'alt'     => __( 'Preview of the Wholesale Supplies starter catalog layout', 'talab-catalog' ),
			),
		);
		?>
		<div class="wrap tc-guide-wrap">
			<div class="tc-guide-card tc-guide-hero">
				<div class="tc-guide-hero__head">
					<h1><?php echo esc_html__( 'Talab Catalog quick-start guide', 'talab-catalog' ); ?></h1>
					<span class="tc-guide-version">
						<?php
						printf(
							/* translators: %s: Theme version number. */
							esc_html__( 'Version %s', 'talab-catalog' ),
							esc_html( $version )
						);
						?>
					</span>
				</div>
				<p class="tc-guide-lead">
					<?php echo esc_html__( 'Build an editable Arabic or English product catalog using native WordPress blocks. Colors, local Arabic fonts, headers, footers, and WooCommerce templates are managed directly inside the Site Editor — no page builders required.', 'talab-catalog' ); ?>
				</p>
				<div class="tc-guide-actions">
					<a class="button button-primary button-hero" href="<?php echo esc_url( $new_page_url ); ?>"><?php echo esc_html__( 'Create a new catalog page', 'talab-catalog' ); ?></a>
					<a class="button button-secondary button-hero" href="<?php echo esc_url( $styles_url ); ?>"><?php echo esc_html__( 'Colors and Arabic fonts', 'talab-catalog' ); ?></a>
					<a class="button button-secondary button-hero" href="<?php echo esc_url( $site_editor_url ); ?>"><?php echo esc_html__( 'Open the Site Editor', 'talab-catalog' ); ?></a>
					<a class="button button-secondary button-hero" href="<?php echo esc_url( $templates_url ); ?>"><?php echo esc_html__( 'Edit templates', 'talab-catalog' ); ?></a>
				</div>
			</div>

			<div class="tc-guide-notice">
				<strong><?php echo esc_html__( 'Before you publish your catalog:', 'talab-catalog' ); ?></strong>
				<?php echo esc_html__( 'All part numbers, compatibility rows, measurements, carton quantities, and photos in the starter patterns are sample content only. Replace them with your verified records before launching. The theme does not import demo posts or change your homepage settings on activation.', 'talab-catalog' ); ?>
			</div>

			<h2 class="tc-guide-section-title"><?php echo esc_html__( 'Three starter demos included', 'talab-catalog' ); ?></h2>
			<p class="tc-guide-section-desc">
				<?php echo esc_html__( 'Open Pages → Add New Page to pick a starter demo from the modal, or insert it anytime from the Patterns library under “Talab Catalog: Full starter demos”. Inserting a page pattern never changes the rest of your site’s colors automatically.', 'talab-catalog' ); ?>
			</p>

			<div class="tc-guide-demos">
				<?php foreach ( $demos as $demo ) : ?>
					<div class="tc-guide-demo-card">
						<div class="tc-guide-demo-card__media">
							<img src="<?php echo esc_url( $demo['image'] ); ?>" alt="<?php echo esc_attr( $demo['alt'] ); ?>" width="600" height="450" loading="lazy" />
						</div>
						<div class="tc-guide-demo-card__body">
							<h3><?php echo esc_html( $demo['title'] ); ?></h3>
							<p><?php echo esc_html( $demo['desc'] ); ?></p>
							<p class="tc-guide-demo-card__meta"><?php echo esc_html( $demo['palette'] ); ?></p>
							<a class="button button-secondary" href="<?php echo esc_url( $new_page_url ); ?>"><?php echo esc_html__( 'Start with a new page', 'talab-catalog' ); ?></a>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<h2 class="tc-guide-section-title"><?php echo esc_html__( 'Setup in four steps', 'talab-catalog' ); ?></h2>
			<div class="tc-guide-grid">
				<div class="tc-guide-step">
					<h3><?php echo esc_html__( '1. Create your page and pick a template', 'talab-catalog' ); ?></h3>
					<p><?php echo esc_html__( 'Add a new page, choose one of the 3 starter demos, and switch its template in the Page sidebar to “Catalog page (full header and footer)” or “Campaign showcase (minimal header)” for ad landing pages.', 'talab-catalog' ); ?></p>
				</div>

				<div class="tc-guide-step">
					<h3><?php echo esc_html__( '2. Choose colors and a local Arabic font', 'talab-catalog' ); ?></h3>
					<p><?php echo esc_html__( 'In Site Editor → Styles, pick from 6 color schemes (default + 5 alternatives, including a dark showroom) and 3 locally hosted WOFF2 fonts: Cairo, Tajawal, and IBM Plex Sans Arabic — with zero external font requests.', 'talab-catalog' ); ?></p>
				</div>

				<div class="tc-guide-step">
					<h3><?php echo esc_html__( '3. Connect real WooCommerce products', 'talab-catalog' ); ?></h3>
					<p>
						<?php
						if ( $has_wc ) {
							echo esc_html__( 'WooCommerce is active. Replace any sample item block with the “Live WooCommerce products grid” pattern and filter it by your category, or open Site Editor → Templates → Single Product to pick an industry-specific product layout.', 'talab-catalog' );
						} else {
							echo esc_html__( 'The theme works standalone with manual catalog blocks. When you are ready to manage live SKUs, variations, and stock, install WooCommerce from Plugins → Add New. WooCommerce templates stay hidden until WooCommerce is active.', 'talab-catalog' );
						}
						?>
					</p>
				</div>

				<div class="tc-guide-step">
					<h3><?php echo esc_html__( '4. Set your homepage and quote plugin', 'talab-catalog' ); ?></h3>
					<p>
						<?php
						echo esc_html__( 'Assign your catalog page under Settings → Reading → Your homepage displays → A static page. To collect multi-item quote lists, filter by Year/Make/Model, or prepare WhatsApp messages, install and configure a compatible plugin of your choice.', 'talab-catalog' );
						?>
					</p>
					<p class="tc-guide-step__links">
						<a href="<?php echo esc_url( $reading_url ); ?>"><?php echo esc_html__( 'Reading settings', 'talab-catalog' ); ?></a>
						<span aria-hidden="true">·</span>
						<a href="<?php echo esc_url( $plugins_url ); ?>"><?php echo esc_html__( 'Browse plugins', 'talab-catalog' ); ?></a>
					</p>
				</div>
			</div>

			<div class="tc-guide-footer">
				<p>
					<?php echo esc_html__( 'Talab Catalog is built by Ahmed Abdelhamed and released free under GPL-2.0-or-later. See readme.txt for full setup notes, compatible WordPress.org plugins, and asset credits.', 'talab-catalog' ); ?>
				</p>
				<a class="button button-secondary" href="<?php echo esc_url( 'https://ahmed-abdelhamed.com/talab-catalog/' ); ?>" target="_blank" rel="noopener noreferrer">
					<?php echo esc_html__( 'Documentation', 'talab-catalog' ); ?>
				</a>
			</div>
		</div>
		<?php
	}
}
