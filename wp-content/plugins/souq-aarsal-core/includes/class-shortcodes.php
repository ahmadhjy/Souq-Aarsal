<?php
/**
 * Reusable shortcodes for Elementor or page content.
 *
 * @package Souq_Aarsal_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Shortcodes registry.
 */
class Souq_Aarsal_Shortcodes {

	/**
	 * Init shortcodes.
	 */
	public static function init() {
		add_shortcode( 'souq_categories', array( __CLASS__, 'categories' ) );
		add_shortcode( 'souq_products', array( __CLASS__, 'products' ) );
		add_shortcode( 'souq_hero', array( __CLASS__, 'hero' ) );
		add_shortcode( 'souq_delivery_cta', array( __CLASS__, 'delivery_cta' ) );
		add_shortcode( 'souq_search', array( __CLASS__, 'search' ) );
	}

	/**
	 * Category grid shortcode.
	 *
	 * @return string
	 */
	public static function categories() {
		ob_start();
		get_template_part( 'template-parts/home/categories' );
		return ob_get_clean();
	}

	/**
	 * Product section shortcode.
	 *
	 * @param array $atts Attributes.
	 * @return string
	 */
	public static function products( $atts ) {
		$atts = shortcode_atts( array(
			'type'  => 'recent',
			'limit' => 8,
			'title' => '',
			'desc'  => '',
		), $atts, 'souq_products' );

		ob_start();
		souq_aarsal_render_product_section( array(
			'title'       => $atts['title'] ? $atts['title'] : __( 'منتجات', 'souq-aarsal' ),
			'description' => $atts['desc'],
			'type'        => sanitize_key( $atts['type'] ),
			'limit'       => absint( $atts['limit'] ),
			'class'       => 'souq-shortcode-products',
		) );
		return ob_get_clean();
	}

	/**
	 * Hero shortcode.
	 *
	 * @return string
	 */
	public static function hero() {
		ob_start();
		get_template_part( 'template-parts/home/hero' );
		return ob_get_clean();
	}

	/**
	 * Delivery CTA shortcode.
	 *
	 * @return string
	 */
	public static function delivery_cta() {
		ob_start();
		get_template_part( 'template-parts/home/delivery-info' );
		return ob_get_clean();
	}

	/**
	 * Search shortcode.
	 *
	 * @return string
	 */
	public static function search() {
		ob_start();
		if ( function_exists( 'souq_aarsal_product_search' ) ) {
			souq_aarsal_product_search();
		}
		return ob_get_clean();
	}
}
