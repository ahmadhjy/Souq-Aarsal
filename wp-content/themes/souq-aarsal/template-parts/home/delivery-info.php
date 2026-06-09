<?php
/**
 * Homepage delivery & contact CTA.
 *
 * @package Souq_Aarsal
 */

defined( 'ABSPATH' ) || exit;
?>

<section class="souq-section souq-delivery-cta">
	<div class="container">
		<div class="souq-delivery-cta__grid">
			<div class="souq-delivery-cta__item">
				<h3><?php esc_html_e( 'توصيل سريع', 'souq-aarsal' ); ?></h3>
				<p><?php esc_html_e( 'نوصّل طلبك إلى عرسال والمناطق المجاورة بأسرع وقت ممكن.', 'souq-aarsal' ); ?></p>
			</div>
			<div class="souq-delivery-cta__item">
				<h3><?php esc_html_e( 'دفع عند الاستلام', 'souq-aarsal' ); ?></h3>
				<p><?php esc_html_e( 'ادفع نقداً عند استلام طلبك — بسيط وآمن.', 'souq-aarsal' ); ?></p>
			</div>
			<div class="souq-delivery-cta__item">
				<h3><?php esc_html_e( 'دعم واتساب', 'souq-aarsal' ); ?></h3>
				<p><?php esc_html_e( 'تواصل معنا مباشرة لأي استفسار أو طلب خاص.', 'souq-aarsal' ); ?></p>
				<a href="<?php echo esc_url( souq_aarsal_whatsapp_url() ); ?>" class="btn btn--whatsapp" target="_blank" rel="noopener noreferrer">
					<?php esc_html_e( 'مراسلة واتساب', 'souq-aarsal' ); ?>
				</a>
			</div>
		</div>
	</div>
</section>
