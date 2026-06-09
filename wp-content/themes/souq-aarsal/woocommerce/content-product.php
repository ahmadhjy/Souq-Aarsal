<?php
/**
 * Product card in loops.
 *
 * @package Souq_Aarsal
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}
?>
<li <?php wc_product_class( 'souq-product-card', $product ); ?> data-product-id="<?php echo esc_attr( $product->get_id() ); ?>">
	<div class="souq-product-card__inner">
		<div class="souq-product-card__media">
			<a href="<?php echo esc_url( $product->get_permalink() ); ?>" class="souq-product-card__image-link">
				<?php echo wp_kses_post( $product->get_image( 'souq-product-card' ) ); ?>
			</a>
			<?php if ( $product->is_on_sale() ) : ?>
				<span class="souq-badge souq-badge--sale"><?php esc_html_e( 'تخفيض', 'souq-aarsal' ); ?></span>
			<?php endif; ?>
			<button type="button" class="souq-quick-view-btn" data-product-id="<?php echo esc_attr( $product->get_id() ); ?>" aria-label="<?php esc_attr_e( 'Quick view', 'souq-aarsal' ); ?>">
				<?php esc_html_e( 'معاينة', 'souq-aarsal' ); ?>
			</button>
		</div>

		<div class="souq-product-card__body">
			<?php if ( $product->get_categories() ) : ?>
				<p class="souq-product-card__category"><?php echo wp_kses_post( wc_get_product_category_list( $product->get_id(), ', ' ) ); ?></p>
			<?php endif; ?>

			<h3 class="souq-product-card__title">
				<a href="<?php echo esc_url( $product->get_permalink() ); ?>"><?php echo esc_html( $product->get_name() ); ?></a>
			</h3>

			<div class="souq-product-card__price">
				<?php echo wp_kses_post( $product->get_price_html() ); ?>
			</div>

			<?php if ( function_exists( 'souq_aarsal_product_stock_badge' ) ) : ?>
				<?php souq_aarsal_product_stock_badge( $product ); ?>
			<?php endif; ?>

			<?php if ( $product->is_purchasable() && $product->is_in_stock() ) : ?>
				<div class="souq-product-card__actions">
					<?php if ( function_exists( 'souq_aarsal_render_quantity_controls' ) ) : ?>
						<?php souq_aarsal_render_quantity_controls( $product, 1, 'card' ); ?>
					<?php endif; ?>
					<button type="button"
						class="souq-ajax-add-to-cart btn btn--primary"
						data-product-id="<?php echo esc_attr( $product->get_id() ); ?>"
						data-quantity="1">
						<?php esc_html_e( 'أضف للسلة', 'souq-aarsal' ); ?>
					</button>
				</div>
			<?php else : ?>
				<p class="souq-product-card__unavailable"><?php esc_html_e( 'غير متوفر', 'souq-aarsal' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</li>
