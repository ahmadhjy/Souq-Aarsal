<?php
/**
 * Homepage new arrivals.
 *
 * @package Souq_Aarsal
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'souq_aarsal_render_product_section' ) ) {
	return;
}

souq_aarsal_render_product_section( array(
	'title'       => __( 'وصل حديثاً', 'souq-aarsal' ),
	'description' => __( 'منتجات جديدة أضفناها إلى المتجر', 'souq-aarsal' ),
	'type'        => 'recent',
	'limit'       => 8,
	'class'       => 'souq-new-arrivals',
) );
