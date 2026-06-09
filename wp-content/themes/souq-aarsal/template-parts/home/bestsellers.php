<?php
/**
 * Homepage best sellers.
 *
 * @package Souq_Aarsal
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'souq_aarsal_render_product_section' ) ) {
	return;
}

souq_aarsal_render_product_section( array(
	'title'       => __( 'الأكثر مبيعاً', 'souq-aarsal' ),
	'description' => __( 'المنتجات الأكثر طلباً من عملائنا', 'souq-aarsal' ),
	'type'        => 'best_selling',
	'limit'       => 8,
	'class'       => 'souq-bestsellers',
) );
