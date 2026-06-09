<?php
/**
 * Store email and WooCommerce settings helpers.
 *
 * @package Souq_Aarsal_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Store settings class.
 */
class Souq_Aarsal_Store_Settings {

	const STORE_EMAIL    = 'info@souqaarsal.com';
	const WHATSAPP_NUMBER = '96171641635';

	/**
	 * Init hooks.
	 */
	public static function init() {
		add_filter( 'woocommerce_email_from_address', array( __CLASS__, 'email_from_address' ), 10, 2 );
		add_filter( 'woocommerce_email_from_name', array( __CLASS__, 'email_from_name' ), 10, 2 );
		add_filter( 'souq_aarsal_whatsapp_number', array( __CLASS__, 'whatsapp_number' ) );
		add_action( 'woocommerce_init', array( __CLASS__, 'ensure_cod_enabled' ) );
	}

	/**
	 * Enable cash on delivery if not yet configured.
	 */
	public static function ensure_cod_enabled() {
		$settings = get_option( 'woocommerce_cod_settings', array() );
		if ( empty( $settings ) || ! is_array( $settings ) ) {
			$settings = array();
		}
		if ( ! isset( $settings['enabled'] ) ) {
			$settings['enabled'] = 'yes';
			$settings['title']   = __( 'الدفع عند الاستلام', 'souq-aarsal' );
			update_option( 'woocommerce_cod_settings', $settings );
		}
	}

	/**
	 * Set WooCommerce email from address.
	 *
	 * @param string $email   Email.
	 * @param object $wc_email WC Email object.
	 * @return string
	 */
	public static function email_from_address( $email, $wc_email ) {
		return self::STORE_EMAIL;
	}

	/**
	 * Set WooCommerce email from name.
	 *
	 * @param string $name    Name.
	 * @param object $wc_email WC Email object.
	 * @return string
	 */
	public static function email_from_name( $name, $wc_email ) {
		return get_bloginfo( 'name' );
	}

	/**
	 * WhatsApp number filter.
	 *
	 * @return string
	 */
	public static function whatsapp_number() {
		return self::WHATSAPP_NUMBER;
	}

}
