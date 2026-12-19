<?php
/**
 * Talab Catalog theme functions and definitions.
 *
 * Pure Full Site Editing (FSE) block theme — strictly Theme Territory.
 * Product data lives in WooCommerce; quote lists, WhatsApp message preparation,
 * and specialized vehicle filters belong in standalone plugins.
 *
 * @package Talab_Catalog
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_theme_file_path( 'inc/admin-guide.php' );

if ( ! function_exists( 'talab_catalog_get_version' ) ) {
	/**
	 * Returns the active theme version string for cache busting.
	 *
	 * @since 1.0.0
	 *
	 * @return string Theme version.
	 */
	function talab_catalog_get_version() {
		$theme_version = wp_get_theme()->get( 'Version' );
		return is_string( $theme_version ) && '' !== $theme_version ? $theme_version : '1.0.0';
	}
}

if ( ! function_exists( 'talab_catalog_setup' ) ) {
	/**
	 * Sets up theme defaults and registers support for WordPress and WooCommerce features.
	 *
	 * @since 1.0.0
	 */
	function talab_catalog_setup() {
		load_theme_textdomain( 'talab-catalog', get_template_directory() . '/languages' );

		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'editor-styles' );
		add_editor_style( 'style.css' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'automatic-feed-links' );

		// Features declared in style.css Tags.
		add_theme_support( 'post-thumbnails' );
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 120,
				'width'       => 400,
				'flex-height' => true,
				'flex-width'  => true,
			)
		);
		add_theme_support( 'custom-colors' );

		// Native WooCommerce presentation support.
		add_theme_support( 'woocommerce' );
		add_theme_support( 'wc-product-gallery-zoom' );
		add_theme_support( 'wc-product-gallery-lightbox' );
		add_theme_support( 'wc-product-gallery-slider' );
	}
}
add_action( 'after_setup_theme', 'talab_catalog_setup' );

if ( ! function_exists( 'talab_catalog_enqueue_assets' ) ) {
	/**
	 * Enqueues core theme stylesheet, explicit RTL overrides, and conditional WooCommerce styles.
	 *
	 * @since 1.0.0
	 */
	function talab_catalog_enqueue_assets() {
		$version = talab_catalog_get_version();

		wp_enqueue_style(
			'talab-catalog-style',
			get_stylesheet_uri(),
			array(),
			$version
		);

		if ( class_exists( 'WooCommerce' ) ) {
			wp_enqueue_style(
				'talab-catalog-woocommerce',
				get_theme_file_uri( 'assets/css/woocommerce.css' ),
				array( 'talab-catalog-style' ),
				$version
			);
		}
	}
}
add_action( 'wp_enqueue_scripts', 'talab_catalog_enqueue_assets' );

if ( ! function_exists( 'talab_catalog_enqueue_editor_assets' ) ) {
	/**
	 * Loads the WooCommerce stylesheet inside the block editor only when WooCommerce is active,
	 * keeping catalog previews closely aligned with the storefront.
	 *
	 * @since 1.0.0
	 */
	function talab_catalog_enqueue_editor_assets() {
		if ( ! is_admin() || ! class_exists( 'WooCommerce' ) ) {
			return;
		}

		wp_enqueue_style(
			'talab-catalog-woocommerce-editor',
			get_theme_file_uri( 'assets/css/woocommerce.css' ),
			array(),
			talab_catalog_get_version()
		);
	}
}
add_action( 'enqueue_block_assets', 'talab_catalog_enqueue_editor_assets' );

if ( ! function_exists( 'talab_catalog_enqueue_block_styles' ) ) {
	/**
	 * Registers per-block stylesheets so CSS is loaded only when each block is rendered.
	 *
	 * @since 1.0.0
	 */
	function talab_catalog_enqueue_block_styles() {
		$blocks = array(
			'core/button'  => 'core-button.css',
			'core/details' => 'core-details.css',
			'core/image'   => 'core-image.css',
			'core/list'    => 'core-list.css',
			'core/search'  => 'core-search.css',
			'core/table'   => 'core-table.css',
		);

		$version = talab_catalog_get_version();

		foreach ( $blocks as $block_name => $file_name ) {
			$slug = str_replace( '/', '-', $block_name );
			wp_enqueue_block_style(
				$block_name,
				array(
					'handle' => 'talab-catalog-block-' . $slug,
					'src'    => get_theme_file_uri( 'assets/css/blocks/' . $file_name ),
					'path'   => get_theme_file_path( 'assets/css/blocks/' . $file_name ),
					'ver'    => $version,
				)
			);
		}
	}
}
add_action( 'init', 'talab_catalog_enqueue_block_styles' );

if ( ! function_exists( 'talab_catalog_register_block_styles' ) ) {
	/**
	 * Registers visual block style variations for catalog cards, SKU codes, badges, and tables.
	 *
	 * @since 1.0.0
	 */
	function talab_catalog_register_block_styles() {
		register_block_style(
			'core/button',
			array(
				'name'  => 'accent-cta',
				'label' => __( 'Secondary accent button', 'talab-catalog' ),
			)
		);

		register_block_style(
			'core/group',
			array(
				'name'  => 'catalog-card',
				'label' => __( 'Bordered catalog card', 'talab-catalog' ),
			)
		);

		register_block_style(
			'core/group',
			array(
				'name'  => 'editorial-card',
				'label' => __( 'Minimal editorial card', 'talab-catalog' ),
			)
		);

		register_block_style(
			'core/paragraph',
			array(
				'name'  => 'sku-code',
				'label' => __( 'Part code / SKU (LTR)', 'talab-catalog' ),
			)
		);

		register_block_style(
			'core/paragraph',
			array(
				'name'  => 'badge-soft',
				'label' => __( 'Soft highlight badge', 'talab-catalog' ),
			)
		);

		register_block_style(
			'core/paragraph',
			array(
				'name'  => 'badge-status',
				'label' => __( 'Accent status badge', 'talab-catalog' ),
			)
		);

		register_block_style(
			'core/paragraph',
			array(
				'name'  => 'badge-outline',
				'label' => __( 'Outlined tag', 'talab-catalog' ),
			)
		);

		register_block_style(
			'core/list',
			array(
				'name'  => 'check-list',
				'label' => __( 'Checkmark specification list', 'talab-catalog' ),
			)
		);

		register_block_style(
			'core/image',
			array(
				'name'  => 'catalog-frame',
				'label' => __( 'Catalog item frame (4:3)', 'talab-catalog' ),
			)
		);

		register_block_style(
			'core/table',
			array(
				'name'  => 'catalog-specs',
				'label' => __( 'Compact catalog table', 'talab-catalog' ),
			)
		);
	}
}
add_action( 'init', 'talab_catalog_register_block_styles' );

if ( ! function_exists( 'talab_catalog_register_pattern_categories' ) ) {
	/**
	 * Registers block pattern categories for Talab Catalog.
	 *
	 * @since 1.0.0
	 */
	function talab_catalog_register_pattern_categories() {
		register_block_pattern_category(
			'talab-catalog-demos',
			array(
				'label'       => __( 'Talab Catalog: Full starter demos', 'talab-catalog' ),
				'description' => __( 'Complete editable starter pages for auto parts, custom furniture, and wholesale supplies.', 'talab-catalog' ),
			)
		);

		register_block_pattern_category(
			'talab-catalog-auto',
			array(
				'label'       => __( 'Talab Catalog: Auto parts sections', 'talab-catalog' ),
				'description' => __( 'Search-first hero, part categories, featured parts list, compatibility table, and inquiry guidance.', 'talab-catalog' ),
			)
		);

		register_block_pattern_category(
			'talab-catalog-furniture',
			array(
				'label'       => __( 'Talab Catalog: Custom furniture sections', 'talab-catalog' ),
				'description' => __( 'Editorial room hero, room categories, wide gallery, finish swatches, and centimeter sizing guide.', 'talab-catalog' ),
			)
		);

		register_block_pattern_category(
			'talab-catalog-wholesale',
			array(
				'label'       => __( 'Talab Catalog: Wholesale supplies sections', 'talab-catalog' ),
				'description' => __( 'Supply catalog hero, packaging categories, quick-order table, and carton packing terms.', 'talab-catalog' ),
			)
		);

		register_block_pattern_category(
			'talab-catalog-sections',
			array(
				'label'       => __( 'Talab Catalog: Shared catalog sections', 'talab-catalog' ),
				'description' => __( 'Quotation steps, frequently asked questions, inquiry callout, policies, and live product grids.', 'talab-catalog' ),
			)
		);

		if ( class_exists( 'WooCommerce' ) ) {
			register_block_pattern_category(
				'talab-catalog-product',
				array(
					'label'       => __( 'Talab Catalog: Product page layouts', 'talab-catalog' ),
					'description' => __( 'Dynamic WooCommerce single-product layouts tailored for auto parts, furniture, and wholesale.', 'talab-catalog' ),
				)
			);
		}
	}
}
add_action( 'init', 'talab_catalog_register_pattern_categories' );

if ( ! function_exists( 'talab_catalog_unregister_inactive_plugin_patterns' ) ) {
	/**
	 * Removes WooCommerce-only patterns when WooCommerce is inactive so the
	 * pattern inserter never shows unregistered blocks.
	 *
	 * @since 1.0.0
	 */
	function talab_catalog_unregister_inactive_plugin_patterns() {
		if ( class_exists( 'WooCommerce' ) ) {
			return;
		}

		$registry    = WP_Block_Patterns_Registry::get_instance();
		$wc_patterns = array(
			'talab-catalog/wc-products-grid',
			'talab-catalog/product-detail-auto',
			'talab-catalog/product-detail-furniture',
			'talab-catalog/product-detail-wholesale',
		);

		foreach ( $wc_patterns as $slug ) {
			if ( $registry->is_registered( $slug ) ) {
				unregister_block_pattern( $slug );
			}
		}
	}
}
add_action( 'init', 'talab_catalog_unregister_inactive_plugin_patterns', 20 );

if ( ! function_exists( 'talab_catalog_hide_woocommerce_templates' ) ) {
	/**
	 * Hides theme-supplied WooCommerce templates while WooCommerce is inactive,
	 * without touching any templates customized or created by the user.
	 *
	 * @since 1.0.0
	 *
	 * @param WP_Block_Template[] $templates     Templates found for the query.
	 * @param array               $query         Template query arguments.
	 * @param string              $template_type Template post type.
	 * @return WP_Block_Template[] Filtered templates.
	 */
	function talab_catalog_hide_woocommerce_templates( $templates, $query, $template_type ) {
		if ( 'wp_template' !== $template_type || class_exists( 'WooCommerce' ) ) {
			return $templates;
		}

		$woocommerce_templates = array(
			'archive-product',
			'single-product',
			'taxonomy-product_cat',
			'product-search-results',
			'order-confirmation',
		);

		return array_values(
			array_filter(
				$templates,
				static function ( $template ) use ( $woocommerce_templates ) {
					$is_theme_source = ! isset( $template->source ) || 'theme' === $template->source;
					if ( ! $is_theme_source ) {
						return true;
					}
					return ! in_array( $template->slug, $woocommerce_templates, true );
				}
			)
		);
	}
}
add_filter( 'get_block_templates', 'talab_catalog_hide_woocommerce_templates', 10, 3 );

if ( ! function_exists( 'talab_catalog_get_shop_url' ) ) {
	/**
	 * Returns the published WooCommerce shop page URL, or an empty string if unavailable.
	 *
	 * @since 1.0.0
	 *
	 * @return string Shop URL or empty string.
	 */
	function talab_catalog_get_shop_url() {
		if ( ! function_exists( 'wc_get_page_id' ) ) {
			return '';
		}

		$shop_id = (int) wc_get_page_id( 'shop' );
		if ( $shop_id <= 0 || 'publish' !== get_post_status( $shop_id ) ) {
			return '';
		}

		$url = get_permalink( $shop_id );
		return is_string( $url ) ? $url : '';
	}
}

if ( ! function_exists( 'talab_catalog_get_category_url' ) ) {
	/**
	 * Returns a WooCommerce product category link when the slug exists, or a safe fallback anchor.
	 *
	 * @since 1.0.0
	 *
	 * @param string $slug     Product category slug to look up.
	 * @param string $fallback Fallback URL or anchor when the term is missing.
	 * @return string Resolved URL.
	 */
	function talab_catalog_get_category_url( $slug, $fallback ) {
		if ( class_exists( 'WooCommerce' ) && taxonomy_exists( 'product_cat' ) ) {
			$term = get_term_by( 'slug', $slug, 'product_cat' );
			if ( $term && ! is_wp_error( $term ) ) {
				$link = get_term_link( $term );
				if ( is_string( $link ) && ! is_wp_error( $link ) ) {
					return $link;
				}
			}
		}

		return $fallback;
	}
}
