<?php
/**
 * Homepage hero section.
 *
 * @package Souq_Aarsal
 */

defined( 'ABSPATH' ) || exit;

$shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
?>

<section class="souq-hero">
	<div class="container souq-hero__inner">
		<div class="souq-hero__content">
			<span class="souq-hero__badge"><?php esc_html_e( 'سوق عرسال', 'souq-aarsal' ); ?></span>
			<h1 class="souq-hero__title"><?php esc_html_e( 'تسوّق بذكاء من متجرك المحلي في عرسال', 'souq-aarsal' ); ?></h1>
			<p class="souq-hero__subtitle"><?php esc_html_e( 'مياه، مشروبات، معلبات، حلويات، تنظيف، عناية شخصية — كل ما تحتاجه بضغطة زر مع توصيل سريع.', 'souq-aarsal' ); ?></p>
			<div class="souq-hero__search">
				<?php souq_aarsal_product_search( esc_attr__( 'ابحث عن منتج…', 'souq-aarsal' ) ); ?>
			</div>
			<div class="souq-hero__actions">
				<a href="<?php echo esc_url( $shop_url ); ?>" class="btn btn--primary"><?php esc_html_e( 'تسوّق الآن', 'souq-aarsal' ); ?></a>
				<a href="<?php echo esc_url( souq_aarsal_whatsapp_url() ); ?>" class="btn btn--outline" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'اطلب عبر واتساب', 'souq-aarsal' ); ?></a>
			</div>
		</div>
		<div class="souq-hero__visual" aria-hidden="true">
			<div class="souq-hero__card souq-hero__card--1"><?php esc_html_e( 'عروض يومية', 'souq-aarsal' ); ?></div>
			<div class="souq-hero__card souq-hero__card--2"><?php esc_html_e( 'توصيل سريع', 'souq-aarsal' ); ?></div>
			<div class="souq-hero__card souq-hero__card--3"><?php esc_html_e( 'دفع عند الاستلام', 'souq-aarsal' ); ?></div>
		</div>
	</div>
</section>
