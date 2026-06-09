<?php
/**
 * Homepage featured products.
 *
 * @package Souq_Aarsal
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'souq_aarsal_render_product_section' ) ) {
	return;
}

souq_aarsal_render_product_section( array(
	'title'       => __( 'منتجات مميزة', 'souq-aarsal' ),
	'description' => __( 'اختياراتنا الأفضل لهذا الأسبوع', 'souq-aarsal' ),
	'type'        => 'featured',
	'limit'       => 8,
	'class'       => 'souq-featured',
) );
