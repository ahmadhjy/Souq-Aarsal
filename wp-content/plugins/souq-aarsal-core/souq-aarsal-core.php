<?php
/**
 * Plugin Name: Souq Aarsal Core
 * Plugin URI: https://souqaarsal.com
 * Description: WooCommerce functionality for Souq Aarsal — AJAX cart, cart drawer, quick view, WhatsApp orders, shortcodes.
 * Version: 1.0.0
 * Author: Souq Aarsal
 * Author URI: https://souqaarsal.com
 * Text Domain: souq-aarsal
 * Domain Path: /languages
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * WC requires at least: 8.0
 * WC tested up to: 9.0
 *
 * @package Souq_Aarsal_Core
 */

defined( 'ABSPATH' ) || exit;

define( 'SOUQ_AARSAL_CORE_VERSION', '1.0.0' );
define( 'SOUQ_AARSAL_CORE_FILE', __FILE__ );
define( 'SOUQ_AARSAL_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'SOUQ_AARSAL_CORE_URI', plugin_dir_url( __FILE__ ) );

/**
 * Declare HPOS compatibility.
 */
add_action( 'before_woocommerce_init', function () {
	if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
	}
} );

require SOUQ_AARSAL_CORE_DIR . 'includes/class-i18n.php';
require SOUQ_AARSAL_CORE_DIR . 'includes/class-store-settings.php';
require SOUQ_AARSAL_CORE_DIR . 'includes/class-categories.php';
require SOUQ_AARSAL_CORE_DIR . 'includes/class-product-helpers.php';
require SOUQ_AARSAL_CORE_DIR . 'includes/class-ajax-cart.php';
require SOUQ_AARSAL_CORE_DIR . 'includes/class-cart-drawer.php';
require SOUQ_AARSAL_CORE_DIR . 'includes/class-quick-view.php';
require SOUQ_AARSAL_CORE_DIR . 'includes/class-whatsapp.php';
require SOUQ_AARSAL_CORE_DIR . 'includes/class-shortcodes.php';

/**
 * Plugin activation.
 */
function souq_aarsal_core_activate() {
	Souq_Aarsal_Categories::create_default_categories();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'souq_aarsal_core_activate' );

/**
 * Bootstrap plugin after plugins loaded.
 */
function souq_aarsal_core_init() {
	load_plugin_textdomain( 'souq-aarsal', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );

	Souq_Aarsal_I18n::init();
	Souq_Aarsal_Store_Settings::init();
	Souq_Aarsal_Categories::init();
	Souq_Aarsal_Product_Helpers::init();

	if ( class_exists( 'WooCommerce' ) ) {
		Souq_Aarsal_Ajax_Cart::init();
		Souq_Aarsal_Cart_Drawer::init();
		Souq_Aarsal_Quick_View::init();
		Souq_Aarsal_WhatsApp::init();
		Souq_Aarsal_Shortcodes::init();
	}
}
add_action( 'plugins_loaded', 'souq_aarsal_core_init' );

/**
 * Enqueue plugin assets.
 */
function souq_aarsal_core_enqueue_assets() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	wp_enqueue_style(
		'souq-aarsal-core',
		SOUQ_AARSAL_CORE_URI . 'assets/css/core.css',
		array(),
		SOUQ_AARSAL_CORE_VERSION
	);

	wp_enqueue_script(
		'souq-aarsal-cart',
		SOUQ_AARSAL_CORE_URI . 'assets/js/cart.js',
		array(),
		SOUQ_AARSAL_CORE_VERSION,
		true
	);

	wp_enqueue_script(
		'souq-aarsal-quick-view',
		SOUQ_AARSAL_CORE_URI . 'assets/js/quick-view.js',
		array( 'souq-aarsal-cart' ),
		SOUQ_AARSAL_CORE_VERSION,
		true
	);

	wp_localize_script( 'souq-aarsal-cart', 'souqAarsal', array(
		'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
		'nonce'     => wp_create_nonce( 'souq_aarsal_nonce' ),
		'cartUrl'   => wc_get_cart_url(),
		'checkoutUrl' => wc_get_checkout_url(),
		'shopUrl'   => wc_get_page_permalink( 'shop' ),
		'i18n'      => array(
			'added'       => __( 'تمت الإضافة إلى السلة', 'souq-aarsal' ),
			'error'       => __( 'حدث خطأ، حاول مرة أخرى', 'souq-aarsal' ),
			'emptyCart'   => __( 'سلتك فارغة', 'souq-aarsal' ),
			'viewCart'    => __( 'عرض السلة', 'souq-aarsal' ),
			'checkout'    => __( 'إتمام الطلب', 'souq-aarsal' ),
			'loading'     => __( 'جاري التحميل…', 'souq-aarsal' ),
			'remove'      => __( 'إزالة', 'souq-aarsal' ),
			'subtotal'    => __( 'المجموع', 'souq-aarsal' ),
			'close'       => __( 'إغلاق', 'souq-aarsal' ),
			'addToCart'   => __( 'أضف للسلة', 'souq-aarsal' ),
		),
	) );
}
add_action( 'wp_enqueue_scripts', 'souq_aarsal_core_enqueue_assets', 20 );
