<?php
/**
 * Quick view modal.
 *
 * @package Souq_Aarsal_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Quick view handler.
 */
class Souq_Aarsal_Quick_View {

	/**
	 * Init hooks.
	 */
	public static function init() {
		add_action( 'wp_ajax_souq_quick_view', array( __CLASS__, 'ajax_quick_view' ) );
		add_action( 'wp_ajax_nopriv_souq_quick_view', array( __CLASS__, 'ajax_quick_view' ) );
	}

	/**
	 * AJAX quick view content.
	 */
	public static function ajax_quick_view() {
		if ( ! check_ajax_referer( 'souq_aarsal_nonce', 'nonce', false ) ) {
			wp_send_json_error( array( 'message' => __( 'Security check failed.', 'souq-aarsal' ) ), 403 );
		}

		$product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
		$product    = wc_get_product( $product_id );

		if ( ! $product ) {
			wp_send_json_error( array( 'message' => __( 'Product not found.', 'souq-aarsal' ) ) );
		}

		ob_start();
		self::render_product_content( $product );
		$html = ob_get_clean();

		wp_send_json_success( array( 'html' => $html ) );
	}

	/**
	 * Render quick view product HTML.
	 *
	 * @param WC_Product $product Product.
	 */
	public static function render_product_content( $product ) {
		?>
		<div class="souq-quick-view__product" data-product-id="<?php echo esc_attr( $product->get_id() ); ?>">
			<div class="souq-quick-view__image">
				<?php echo wp_kses_post( $product->get_image( 'woocommerce_single' ) ); ?>
			</div>
			<div class="souq-quick-view__info">
				<h3><?php echo esc_html( $product->get_name() ); ?></h3>
				<div class="souq-quick-view__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
				<?php Souq_Aarsal_Product_Helpers::stock_badge( $product ); ?>
				<?php if ( $product->get_short_description() ) : ?>
					<div class="souq-quick-view__desc"><?php echo wp_kses_post( $product->get_short_description() ); ?></div>
				<?php endif; ?>
				<?php if ( $product->is_purchasable() && $product->is_in_stock() ) : ?>
					<div class="souq-quick-view__actions">
						<?php Souq_Aarsal_Product_Helpers::render_quantity_controls( $product, 1, 'quick' ); ?>
						<button type="button" class="souq-ajax-add-to-cart btn btn--primary" data-product-id="<?php echo esc_attr( $product->get_id() ); ?>" data-quantity="1">
							<?php esc_html_e( 'أضف للسلة', 'souq-aarsal' ); ?>
						</button>
					</div>
				<?php else : ?>
					<p><?php esc_html_e( 'غير متوفر', 'souq-aarsal' ); ?></p>
				<?php endif; ?>
				<a href="<?php echo esc_url( $product->get_permalink() ); ?>" class="souq-quick-view__link"><?php esc_html_e( 'عرض التفاصيل', 'souq-aarsal' ); ?></a>
			</div>
		</div>
		<?php
	}

	/**
	 * Render modal shell.
	 */
	public static function render_modal() {
		?>
		<div id="souq-quick-view" class="souq-quick-view" aria-hidden="true" role="dialog" aria-label="<?php esc_attr_e( 'Quick view', 'souq-aarsal' ); ?>">
			<div class="souq-quick-view__overlay" tabindex="-1"></div>
			<div class="souq-quick-view__dialog">
				<button type="button" class="souq-quick-view__close" aria-label="<?php esc_attr_e( 'Close', 'souq-aarsal' ); ?>">&times;</button>
				<div class="souq-quick-view__content" id="souq-quick-view-content">
					<p class="souq-quick-view__loading"><?php esc_html_e( 'جاري التحميل…', 'souq-aarsal' ); ?></p>
				</div>
			</div>
		</div>
		<?php
	}
}

function souq_aarsal_render_quick_view_modal() {
	Souq_Aarsal_Quick_View::render_modal();
}
