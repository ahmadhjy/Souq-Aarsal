<?php
/**
 * WooCommerce theme integration.
 *
 * @package Souq_Aarsal
 */

defined( 'ABSPATH' ) || exit;

/**
 * Remove default WooCommerce wrappers.
 */
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

add_action( 'woocommerce_before_main_content', 'souq_aarsal_wc_wrapper_start', 10 );
add_action( 'woocommerce_after_main_content', 'souq_aarsal_wc_wrapper_end', 10 );

/**
 * Open WooCommerce content wrapper.
 */
function souq_aarsal_wc_wrapper_start() {
	echo '<main id="primary" class="site-main souq-shop-main"><div class="container">';
}

/**
 * Close WooCommerce content wrapper.
 */
function souq_aarsal_wc_wrapper_end() {
	echo '</div></main>';
}

/**
 * Products per page.
 *
 * @return int
 */
function souq_aarsal_products_per_page() {
	return 16;
}
add_filter( 'loop_shop_per_page', 'souq_aarsal_products_per_page', 20 );

/**
 * Product columns.
 *
 * @return int
 */
function souq_aarsal_loop_columns() {
	return 4;
}
add_filter( 'loop_shop_columns', 'souq_aarsal_loop_columns' );

/**
 * Related products count.
 *
 * @param array $args Related args.
 * @return array
 */
function souq_aarsal_related_products_args( $args ) {
	$args['posts_per_page'] = 4;
	$args['columns']        = 4;
	return $args;
}
add_filter( 'woocommerce_output_related_products_args', 'souq_aarsal_related_products_args' );

/**
 * Remove default add to cart from loop (plugin handles card actions).
 */
remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );

/**
 * Sale flash customization.
 */
function souq_aarsal_sale_flash( $html, $post, $product ) {
	if ( ! $product->is_on_sale() ) {
		return $html;
	}
	return '<span class="souq-badge souq-badge--sale">' . esc_html__( 'Sale', 'souq-aarsal' ) . '</span>';
}
add_filter( 'woocommerce_sale_flash', 'souq_aarsal_sale_flash', 10, 3 );

/**
 * Stock HTML on single product.
 *
 * @param string     $html    Stock HTML.
 * @param WC_Product $product Product.
 * @return string
 */
function souq_aarsal_stock_html( $html, $product ) {
	if ( ! $product->managing_stock() && $product->is_in_stock() ) {
		return '<p class="stock in-stock souq-stock">' . esc_html__( 'In stock', 'souq-aarsal' ) . '</p>';
	}
	return $html;
}
add_filter( 'woocommerce_get_stock_html', 'souq_aarsal_stock_html', 10, 2 );

/**
 * Checkout field tweaks for mobile.
 *
 * @param array $fields Checkout fields.
 * @return array
 */
function souq_aarsal_checkout_fields( $fields ) {
	if ( isset( $fields['billing']['billing_phone'] ) ) {
		$fields['billing']['billing_phone']['priority'] = 25;
	}
	return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'souq_aarsal_checkout_fields' );

/**
 * Enqueue WooCommerce-specific styles on shop pages.
 */
function souq_aarsal_wc_styles() {
	if ( ! is_woocommerce() && ! is_cart() && ! is_checkout() && ! is_account_page() ) {
		return;
	}
}
add_action( 'wp_enqueue_scripts', 'souq_aarsal_wc_styles', 20 );

/**
 * Restrict search to products on frontend.
 *
 * @param WP_Query $query Query.
 */
function souq_aarsal_search_products_only( $query ) {
	if ( ! is_admin() && $query->is_main_query() && $query->is_search() ) {
		$query->set( 'post_type', 'product' );
	}
}
add_action( 'pre_get_posts', 'souq_aarsal_search_products_only' );
