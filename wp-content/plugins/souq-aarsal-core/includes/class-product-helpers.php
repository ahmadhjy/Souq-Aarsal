<?php
/**
 * Product query and display helpers.
 *
 * @package Souq_Aarsal_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Product helpers.
 */
class Souq_Aarsal_Product_Helpers {

	/**
	 * Init hooks.
	 */
	public static function init() {
		add_filter( 'woocommerce_quantity_input_args', array( __CLASS__, 'quantity_input_args' ), 10, 2 );
		add_action( 'woocommerce_before_add_to_cart_quantity', array( __CLASS__, 'open_quantity_wrapper' ) );
		add_action( 'woocommerce_after_add_to_cart_quantity', array( __CLASS__, 'close_quantity_wrapper' ) );
	}

	/**
	 * Wrap single product quantity with +/- buttons via JS/CSS.
	 */
	public static function open_quantity_wrapper() {
		echo '<div class="souq-qty-wrap souq-qty-wrap--single">';
	}

	/**
	 * Close quantity wrapper.
	 */
	public static function close_quantity_wrapper() {
		echo '</div>';
	}

	/**
	 * Quantity input defaults.
	 *
	 * @param array      $args    Args.
	 * @param WC_Product $product Product.
	 * @return array
	 */
	public static function quantity_input_args( $args, $product ) {
		$args['min_value'] = max( 1, (int) $args['min_value'] );
		return $args;
	}

	/**
	 * Query products by type.
	 *
	 * @param string $type  Type: featured, on_sale, best_selling, recent.
	 * @param int    $limit Limit.
	 * @return WP_Query
	 */
	public static function query_products( $type, $limit = 8 ) {
		$args = array(
			'post_type'      => 'product',
			'posts_per_page' => $limit,
			'post_status'    => 'publish',
			'meta_query'     => WC()->query->get_meta_query(),
			'tax_query'      => WC()->query->get_tax_query(),
		);

		switch ( $type ) {
			case 'featured':
				$args['tax_query'][] = array(
					'taxonomy' => 'product_visibility',
					'field'    => 'name',
					'terms'    => 'featured',
				);
				break;
			case 'on_sale':
				$sale_ids = wc_get_product_ids_on_sale();
				$args['post__in'] = ! empty( $sale_ids ) ? $sale_ids : array( 0 );
				break;
			case 'best_selling':
				$args['meta_key'] = 'total_sales';
				$args['orderby']  = 'meta_value_num';
				$args['order']    = 'DESC';
				break;
			case 'recent':
			default:
				$args['orderby'] = 'date';
				$args['order']   = 'DESC';
				break;
		}

		return new WP_Query( $args );
	}

	/**
	 * Render a homepage product section.
	 *
	 * @param array $config Section config.
	 */
	public static function render_product_section( $config ) {
		$defaults = array(
			'title'       => '',
			'description' => '',
			'type'        => 'recent',
			'limit'       => 8,
			'class'       => '',
		);
		$config = wp_parse_args( $config, $defaults );

		$query = self::query_products( $config['type'], (int) $config['limit'] );

		if ( ! $query->have_posts() ) {
			return;
		}

		$shop_url = wc_get_page_permalink( 'shop' );
		?>
		<section class="souq-section <?php echo esc_attr( $config['class'] ); ?>">
			<div class="container">
				<header class="souq-section__header souq-section__header--row">
					<div>
						<h2 class="souq-section__title"><?php echo esc_html( $config['title'] ); ?></h2>
						<?php if ( $config['description'] ) : ?>
							<p class="souq-section__desc"><?php echo esc_html( $config['description'] ); ?></p>
						<?php endif; ?>
					</div>
					<a href="<?php echo esc_url( $shop_url ); ?>" class="souq-section__link"><?php esc_html_e( 'عرض الكل', 'souq-aarsal' ); ?></a>
				</header>
				<ul class="products souq-product-grid columns-4">
					<?php
					while ( $query->have_posts() ) {
						$query->the_post();
						wc_get_template_part( 'content', 'product' );
					}
					wp_reset_postdata();
					?>
				</ul>
			</div>
		</section>
		<?php
	}

	/**
	 * Stock badge for product cards.
	 *
	 * @param WC_Product $product Product.
	 */
	public static function stock_badge( $product ) {
		if ( ! $product->is_in_stock() ) {
			echo '<span class="souq-badge souq-badge--out">' . esc_html__( 'نفدت الكمية', 'souq-aarsal' ) . '</span>';
			return;
		}
		if ( $product->managing_stock() && $product->get_stock_quantity() !== null && $product->get_stock_quantity() <= 5 ) {
			echo '<span class="souq-badge souq-badge--low">' . esc_html__( 'كمية محدودة', 'souq-aarsal' ) . '</span>';
		}
	}

	/**
	 * Quantity controls markup.
	 *
	 * @param WC_Product $product  Product.
	 * @param int        $qty      Default qty.
	 * @param string     $context  Context: card, drawer.
	 */
	public static function render_quantity_controls( $product, $qty = 1, $context = 'card' ) {
		$min = 1;
		$max = $product->get_max_purchase_quantity();
		if ( $max < 0 ) {
			$max = 99;
		}
		?>
		<div class="souq-qty-wrap souq-qty-wrap--<?php echo esc_attr( $context ); ?>" data-product-id="<?php echo esc_attr( $product->get_id() ); ?>">
			<button type="button" class="souq-qty-btn souq-qty-minus" aria-label="<?php esc_attr_e( 'Decrease quantity', 'souq-aarsal' ); ?>">−</button>
			<input type="number" class="souq-qty-input" value="<?php echo esc_attr( $qty ); ?>" min="<?php echo esc_attr( $min ); ?>" max="<?php echo esc_attr( $max ); ?>" step="1" aria-label="<?php esc_attr_e( 'Quantity', 'souq-aarsal' ); ?>" />
			<button type="button" class="souq-qty-btn souq-qty-plus" aria-label="<?php esc_attr_e( 'Increase quantity', 'souq-aarsal' ); ?>">+</button>
		</div>
		<?php
	}

	/**
	 * Category filter dropdown for shop.
	 */
	public static function render_category_filter() {
		$terms = get_terms( array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => true,
		) );

		if ( empty( $terms ) || is_wp_error( $terms ) ) {
			return;
		}

		$current = get_queried_object();
		$current_slug = ( $current && isset( $current->slug ) ) ? $current->slug : '';
		?>
		<div class="souq-category-filter">
			<label for="souq-cat-filter" class="screen-reader-text"><?php esc_html_e( 'Filter by category', 'souq-aarsal' ); ?></label>
			<select id="souq-cat-filter" class="souq-category-filter__select" onchange="if(this.value) window.location.href=this.value;">
				<option value="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'كل الأقسام', 'souq-aarsal' ); ?></option>
				<?php foreach ( $terms as $term ) : ?>
					<option value="<?php echo esc_url( get_term_link( $term ) ); ?>" <?php selected( $current_slug, $term->slug ); ?>>
						<?php echo esc_html( $term->name ); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</div>
		<?php
	}
}

function souq_aarsal_render_product_section( $config ) {
	Souq_Aarsal_Product_Helpers::render_product_section( $config );
}

function souq_aarsal_product_stock_badge( $product ) {
	Souq_Aarsal_Product_Helpers::stock_badge( $product );
}

function souq_aarsal_render_quantity_controls( $product, $qty = 1, $context = 'card' ) {
	Souq_Aarsal_Product_Helpers::render_quantity_controls( $product, $qty, $context );
}

function souq_aarsal_render_category_filter() {
	Souq_Aarsal_Product_Helpers::render_category_filter();
}
