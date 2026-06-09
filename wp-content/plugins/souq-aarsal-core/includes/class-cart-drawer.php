<?php
/**
 * Cart drawer and mini cart.
 *
 * @package Souq_Aarsal_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Cart drawer UI.
 */
class Souq_Aarsal_Cart_Drawer {

	/**
	 * Init hooks.
	 */
	public static function init() {
		// Rendering handled via theme footer template functions.
	}

	/**
	 * Render mini cart button for header.
	 */
	public static function render_mini_cart_button() {
		if ( ! WC()->cart ) {
			return;
		}
		$count = WC()->cart->get_cart_contents_count();
		?>
		<button type="button" class="souq-mini-cart-toggle" aria-label="<?php esc_attr_e( 'Open cart', 'souq-aarsal' ); ?>" data-count="<?php echo esc_attr( $count ); ?>">
			<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
				<circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
				<path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
			</svg>
			<span class="souq-mini-cart-count"><?php echo esc_html( $count ); ?></span>
		</button>
		<?php
	}

	/**
	 * Render full cart drawer shell.
	 */
	public static function render_drawer() {
		?>
		<div id="souq-cart-drawer" class="souq-cart-drawer" aria-hidden="true" role="dialog" aria-label="<?php esc_attr_e( 'Shopping cart', 'souq-aarsal' ); ?>">
			<div class="souq-cart-drawer__overlay" tabindex="-1"></div>
			<aside class="souq-cart-drawer__panel">
				<header class="souq-cart-drawer__header">
					<h2><?php esc_html_e( 'سلة التسوق', 'souq-aarsal' ); ?></h2>
					<button type="button" class="souq-cart-drawer__close" aria-label="<?php esc_attr_e( 'Close cart', 'souq-aarsal' ); ?>">&times;</button>
				</header>
				<div class="souq-cart-drawer__body" id="souq-cart-drawer-body">
					<?php self::render_drawer_inner(); ?>
				</div>
				<footer class="souq-cart-drawer__footer">
					<div class="souq-cart-drawer__subtotal">
						<span><?php esc_html_e( 'المجموع', 'souq-aarsal' ); ?></span>
						<strong id="souq-cart-subtotal"><?php echo wp_kses_post( WC()->cart->get_cart_subtotal() ); ?></strong>
					</div>
					<div class="souq-cart-drawer__actions">
						<a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="btn btn--outline"><?php esc_html_e( 'عرض السلة', 'souq-aarsal' ); ?></a>
						<a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="btn btn--primary"><?php esc_html_e( 'إتمام الطلب', 'souq-aarsal' ); ?></a>
					</div>
				</footer>
			</aside>
		</div>
		<?php
	}

	/**
	 * Render drawer cart items.
	 */
	public static function render_drawer_inner() {
		if ( ! WC()->cart || WC()->cart->is_empty() ) {
			echo '<p class="souq-cart-empty">' . esc_html__( 'سلتك فارغة', 'souq-aarsal' ) . '</p>';
			return;
		}

		echo '<ul class="souq-cart-items">';
		foreach ( WC()->cart->get_cart() as $cart_key => $cart_item ) {
			$product = $cart_item['data'];
			if ( ! $product || ! $product->exists() ) {
				continue;
			}
			?>
			<li class="souq-cart-item" data-cart-key="<?php echo esc_attr( $cart_key ); ?>">
				<div class="souq-cart-item__image">
					<?php echo wp_kses_post( $product->get_image( 'thumbnail' ) ); ?>
				</div>
				<div class="souq-cart-item__details">
					<a href="<?php echo esc_url( $product->get_permalink() ); ?>" class="souq-cart-item__name"><?php echo esc_html( $product->get_name() ); ?></a>
					<div class="souq-cart-item__price"><?php echo wp_kses_post( WC()->cart->get_product_price( $product ) ); ?></div>
					<div class="souq-cart-item__qty" data-cart-key="<?php echo esc_attr( $cart_key ); ?>">
						<?php Souq_Aarsal_Product_Helpers::render_quantity_controls( $product, $cart_item['quantity'], 'drawer' ); ?>
					</div>
				</div>
				<button type="button" class="souq-cart-item__remove" data-cart-key="<?php echo esc_attr( $cart_key ); ?>" aria-label="<?php esc_attr_e( 'Remove item', 'souq-aarsal' ); ?>">&times;</button>
			</li>
			<?php
		}
		echo '</ul>';
	}
}

function souq_aarsal_render_mini_cart() {
	Souq_Aarsal_Cart_Drawer::render_mini_cart_button();
}

function souq_aarsal_render_cart_drawer() {
	Souq_Aarsal_Cart_Drawer::render_drawer();
}
