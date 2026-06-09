<?php
/**
 * Default product categories.
 *
 * @package Souq_Aarsal_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Category setup.
 */
class Souq_Aarsal_Categories {

	/**
	 * Category definitions.
	 *
	 * @return array
	 */
	public static function get_definitions() {
		return array(
			array(
				'slug'  => 'water-drinks',
				'name'  => __( 'المياه والمشروبات', 'souq-aarsal' ),
				'icon'  => '💧',
				'color' => '#0ea5e9',
			),
			array(
				'slug'  => 'canned-groceries',
				'name'  => __( 'المعلبات والمواد التموينية', 'souq-aarsal' ),
				'icon'  => '🥫',
				'color' => '#f59e0b',
			),
			array(
				'slug'  => 'sweets',
				'name'  => __( 'السكاكر', 'souq-aarsal' ),
				'icon'  => '🍬',
				'color' => '#ec4899',
			),
			array(
				'slug'  => 'cleaning',
				'name'  => __( 'مواد التنظيف', 'souq-aarsal' ),
				'icon'  => '🧼',
				'color' => '#22c55e',
			),
			array(
				'slug'  => 'personal-care',
				'name'  => __( 'العناية الشخصية', 'souq-aarsal' ),
				'icon'  => '🧴',
				'color' => '#8b5cf6',
			),
			array(
				'slug'  => 'offers-discounts',
				'name'  => __( 'قسم العروضات والخصومات', 'souq-aarsal' ),
				'icon'  => '🏷️',
				'color' => '#ef4444',
			),
		);
	}

	/**
	 * Init hooks.
	 */
	public static function init() {
		add_action( 'woocommerce_init', array( __CLASS__, 'maybe_create_categories' ) );
	}

	/**
	 * Create categories when WooCommerce is ready.
	 */
	public static function maybe_create_categories() {
		if ( get_option( 'souq_aarsal_categories_created' ) ) {
			return;
		}
		self::create_default_categories();
		update_option( 'souq_aarsal_categories_created', 1 );
	}

	/**
	 * Create categories on activation.
	 */
	public static function create_default_categories() {
		if ( ! taxonomy_exists( 'product_cat' ) ) {
			return;
		}

		foreach ( self::get_definitions() as $cat ) {
			if ( ! term_exists( $cat['slug'], 'product_cat' ) ) {
				wp_insert_term(
					$cat['name'],
					'product_cat',
					array( 'slug' => $cat['slug'] )
				);
			}
		}
	}

	/**
	 * Get category cards for homepage.
	 *
	 * @return array
	 */
	public static function get_cards() {
		$cards = array();

		foreach ( self::get_definitions() as $cat ) {
			$term = get_term_by( 'slug', $cat['slug'], 'product_cat' );
			$url  = $term && ! is_wp_error( $term )
				? get_term_link( $term )
				: add_query_arg( 'product_cat', $cat['slug'], wc_get_page_permalink( 'shop' ) );

			$cards[] = array(
				'name'  => $cat['name'],
				'url'   => $url,
				'icon'  => $cat['icon'],
				'color' => $cat['color'],
			);
		}

		return $cards;
	}
}

/**
 * Template helper for category cards.
 *
 * @return array
 */
function souq_aarsal_get_category_cards() {
	return Souq_Aarsal_Categories::get_cards();
}
