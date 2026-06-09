<?php
/**
 * AJAX add to cart and cart quantity updates.
 *
 * @package Souq_Aarsal_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * AJAX cart handler.
 */
class Souq_Aarsal_Ajax_Cart {

	/**
	 * Init hooks.
	 */
	public static function init() {
		add_action( 'wp_ajax_souq_add_to_cart', array( __CLASS__, 'add_to_cart' ) );
		add_action( 'wp_ajax_nopriv_souq_add_to_cart', array( __CLASS__, 'add_to_cart' ) );
		add_action( 'wp_ajax_souq_update_cart_item', array( __CLASS__, 'update_cart_item' ) );
		add_action( 'wp_ajax_nopriv_souq_update_cart_item', array( __CLASS__, 'update_cart_item' ) );
		add_action( 'wp_ajax_souq_remove_cart_item', array( __CLASS__, 'remove_cart_item' ) );
		add_action( 'wp_ajax_nopriv_souq_remove_cart_item', array( __CLASS__, 'remove_cart_item' ) );
		add_action( 'wp_ajax_souq_get_cart_fragments', array( __CLASS__, 'get_fragments' ) );
		add_action( 'wp_ajax_nopriv_souq_get_cart_fragments', array( __CLASS__, 'get_fragments' ) );
	}

	/**
	 * Verify AJAX nonce.
	 */
	private static function verify_nonce() {
		if ( ! check_ajax_referer( 'souq_aarsal_nonce', 'nonce', false ) ) {
			wp_send_json_error( array( 'message' => __( 'Security check failed.', 'souq-aarsal' ) ), 403 );
		}
	}

	/**
	 * Add product to cart via AJAX.
	 */
	public static function add_to_cart() {
		self::verify_nonce();

		$product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
		$quantity   = isset( $_POST['quantity'] ) ? wc_stock_amount( wp_unslash( $_POST['quantity'] ) ) : 1;

		if ( ! $product_id ) {
			wp_send_json_error( array( 'message' => __( 'Invalid product.', 'souq-aarsal' ) ) );
		}

		$passed = apply_filters( 'woocommerce_add_to_cart_validation', true, $product_id, $quantity );

		if ( ! $passed ) {
			wp_send_json_error( array( 'message' => __( 'Could not add to cart.', 'souq-aarsal' ) ) );
		}

		$cart_item_key = WC()->cart->add_to_cart( $product_id, $quantity );

		if ( ! $cart_item_key ) {
			wp_send_json_error( array( 'message' => __( 'Could not add to cart.', 'souq-aarsal' ) ) );
		}

		WC()->cart->calculate_totals();

		wp_send_json_success( self::cart_response() );
	}

	/**
	 * Update cart item quantity.
	 */
	public static function update_cart_item() {
		self::verify_nonce();

		$cart_key = isset( $_POST['cart_key'] ) ? sanitize_text_field( wp_unslash( $_POST['cart_key'] ) ) : '';
		$quantity = isset( $_POST['quantity'] ) ? wc_stock_amount( wp_unslash( $_POST['quantity'] ) ) : 0;

		if ( ! $cart_key || ! WC()->cart->get_cart_item( $cart_key ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid cart item.', 'souq-aarsal' ) ) );
		}

		if ( $quantity <= 0 ) {
			WC()->cart->remove_cart_item( $cart_key );
		} else {
			WC()->cart->set_quantity( $cart_key, $quantity, true );
		}

		WC()->cart->calculate_totals();

		wp_send_json_success( self::cart_response() );
	}

	/**
	 * Remove cart item.
	 */
	public static function remove_cart_item() {
		self::verify_nonce();

		$cart_key = isset( $_POST['cart_key'] ) ? sanitize_text_field( wp_unslash( $_POST['cart_key'] ) ) : '';

		if ( ! $cart_key ) {
			wp_send_json_error( array( 'message' => __( 'Invalid cart item.', 'souq-aarsal' ) ) );
		}

		WC()->cart->remove_cart_item( $cart_key );
		WC()->cart->calculate_totals();

		wp_send_json_success( self::cart_response() );
	}

	/**
	 * Get cart fragments.
	 */
	public static function get_fragments() {
		self::verify_nonce();
		wp_send_json_success( self::cart_response() );
	}

	/**
	 * Build cart JSON response.
	 *
	 * @return array
	 */
	public static function cart_response() {
		ob_start();
		Souq_Aarsal_Cart_Drawer::render_drawer_inner();
		$drawer_html = ob_get_clean();

		ob_start();
		Souq_Aarsal_Cart_Drawer::render_mini_cart_button();
		$mini_html = ob_get_clean();

		return array(
			'count'       => WC()->cart->get_cart_contents_count(),
			'subtotal'    => WC()->cart->get_cart_subtotal(),
			'total'       => WC()->cart->get_total(),
			'drawerHtml'  => $drawer_html,
			'miniCartHtml'=> $mini_html,
		);
	}
}
