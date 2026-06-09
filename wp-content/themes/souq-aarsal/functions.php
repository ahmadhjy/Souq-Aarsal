<?php
/**
 * Souq Aarsal theme bootstrap.
 *
 * @package Souq_Aarsal
 */

defined( 'ABSPATH' ) || exit;

define( 'SOUQ_AARSAL_VERSION', '1.0.0' );
define( 'SOUQ_AARSAL_DIR', get_template_directory() );
define( 'SOUQ_AARSAL_URI', get_template_directory_uri() );

require SOUQ_AARSAL_DIR . '/inc/setup.php';
require SOUQ_AARSAL_DIR . '/inc/enqueue.php';
require SOUQ_AARSAL_DIR . '/inc/template-tags.php';

if ( class_exists( 'WooCommerce' ) ) {
	require SOUQ_AARSAL_DIR . '/inc/woocommerce.php';
}
