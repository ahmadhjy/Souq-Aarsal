<?php
/**
 * Single product content.
 *
 * @package Souq_Aarsal
 */

defined( 'ABSPATH' ) || exit;

global $product;
?>
<div id="product-<?php the_ID(); ?>" <?php wc_product_class( 'souq-single-product', $product ); ?>>
	<div class="container souq-single-product__grid">
		<div class="souq-single-product__gallery">
			<?php do_action( 'woocommerce_before_single_product_summary' ); ?>
		</div>

		<div class="souq-single-product__summary">
			<?php do_action( 'woocommerce_single_product_summary' ); ?>
		</div>
	</div>

	<div class="container">
		<?php do_action( 'woocommerce_after_single_product_summary' ); ?>
	</div>
</div>
