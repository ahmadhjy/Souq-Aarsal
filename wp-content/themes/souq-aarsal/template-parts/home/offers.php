<?php
/**
 * Homepage offers section.
 *
 * @package Souq_Aarsal
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'souq_aarsal_render_product_section' ) ) {
	return;
}

souq_aarsal_render_product_section( array(
	'title'       => __( 'عروض وخصومات', 'souq-aarsal' ),
	'description' => __( 'وفّر أكثر على منتجاتك المفضلة', 'souq-aarsal' ),
	'type'        => 'on_sale',
	'limit'       => 8,
	'class'       => 'souq-offers',
) );
