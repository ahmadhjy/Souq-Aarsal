<?php
/**
 * No products found.
 *
 * @package Souq_Aarsal
 */

defined( 'ABSPATH' ) || exit;
?>

<div class="souq-empty-state">
	<p><?php esc_html_e( 'لا توجد منتجات في هذا القسم حالياً.', 'souq-aarsal' ); ?></p>
	<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="btn btn--primary"><?php esc_html_e( 'تصفح كل المنتجات', 'souq-aarsal' ); ?></a>
</div>
