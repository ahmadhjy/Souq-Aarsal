<?php
/**
 * Theme setup.
 *
 * @package Souq_Aarsal
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme supports and menus.
 */
function souq_aarsal_setup() {
	load_theme_textdomain( 'souq-aarsal', SOUQ_AARSAL_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 240,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'woocommerce', array(
		'thumbnail_image_width' => 400,
		'single_image_width'    => 600,
		'product_grid'          => array(
			'default_rows'    => 4,
			'min_rows'        => 1,
			'default_columns' => 4,
			'min_columns'     => 2,
			'max_columns'     => 4,
		),
	) );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus( array(
		'primary'   => esc_html__( 'Primary Menu', 'souq-aarsal' ),
		'footer'    => esc_html__( 'Footer Menu', 'souq-aarsal' ),
		'mobile'    => esc_html__( 'Mobile Menu', 'souq-aarsal' ),
	) );

	add_image_size( 'souq-product-card', 400, 400, true );
	add_image_size( 'souq-category-card', 600, 400, true );
}
add_action( 'after_setup_theme', 'souq_aarsal_setup' );

/**
 * Determine if current locale is RTL.
 *
 * @return bool
 */
function souq_aarsal_is_rtl() {
	if ( function_exists( 'pll_current_language' ) ) {
		return 'ar' === pll_current_language( 'slug' );
	}

	if ( defined( 'ICL_LANGUAGE_CODE' ) ) {
		return 'ar' === ICL_LANGUAGE_CODE;
	}

	return is_rtl();
}

/**
 * Set html dir and lang attributes.
 *
 * @param string $output Language attributes.
 * @return string
 */
function souq_aarsal_language_attributes( $output ) {
	$rtl = souq_aarsal_is_rtl();
	$dir = $rtl ? 'rtl' : 'ltr';

	return 'dir="' . esc_attr( $dir ) . '" lang="' . esc_attr( get_locale() ) . '"';
}
add_filter( 'language_attributes', 'souq_aarsal_language_attributes' );

/**
 * Body classes.
 *
 * @param array $classes Body classes.
 * @return array
 */
function souq_aarsal_body_classes( $classes ) {
	if ( souq_aarsal_is_rtl() ) {
		$classes[] = 'souq-rtl';
	} else {
		$classes[] = 'souq-ltr';
	}

	if ( is_front_page() ) {
		$classes[] = 'souq-home';
	}

	return $classes;
}
add_filter( 'body_class', 'souq_aarsal_body_classes' );

/**
 * Register widget areas.
 */
function souq_aarsal_widgets_init() {
	register_sidebar( array(
		'name'          => esc_html__( 'Shop Sidebar', 'souq-aarsal' ),
		'id'            => 'shop-sidebar',
		'description'   => esc_html__( 'Filters and widgets on shop pages.', 'souq-aarsal' ),
		'before_widget' => '<div id="%1$s" class="widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );
}
add_action( 'widgets_init', 'souq_aarsal_widgets_init' );
