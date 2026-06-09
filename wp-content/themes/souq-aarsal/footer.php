<?php
/**
 * Footer template.
 *
 * @package Souq_Aarsal
 */

defined( 'ABSPATH' ) || exit;
?>

	</div><!-- #content -->

	<footer id="colophon" class="site-footer">
		<div class="container">
			<div class="footer-grid">
				<div class="footer-brand">
					<?php souq_aarsal_site_branding(); ?>
					<p class="footer-desc"><?php esc_html_e( 'سوق عرسال — متجرك الإلكتروني للمواد الغذائية والمنزلية في عرسال، البقاع، لبنان.', 'souq-aarsal' ); ?></p>
				</div>

				<div class="footer-links">
					<h3><?php esc_html_e( 'روابط سريعة', 'souq-aarsal' ); ?></h3>
					<?php
					wp_nav_menu( array(
						'theme_location' => 'footer',
						'menu_class'     => 'footer-menu',
						'container'      => false,
						'fallback_cb'    => 'souq_aarsal_fallback_menu',
					) );
					?>
				</div>

				<div class="footer-contact">
					<h3><?php esc_html_e( 'تواصل معنا', 'souq-aarsal' ); ?></h3>
					<ul>
						<li><?php esc_html_e( 'عرسال، البقاع، لبنان', 'souq-aarsal' ); ?></li>
						<li><a href="mailto:info@souqaarsal.com">info@souqaarsal.com</a></li>
						<li><a href="<?php echo esc_url( souq_aarsal_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer">+961 71 641 635</a></li>
					</ul>
				</div>

				<div class="footer-delivery">
					<h3><?php esc_html_e( 'التوصيل', 'souq-aarsal' ); ?></h3>
					<p><?php esc_html_e( 'نوصّل طلباتك إلى باب منزلك في عرسال والمناطق القريبة. الدفع عند الاستلام متاح.', 'souq-aarsal' ); ?></p>
				</div>
			</div>

			<div class="footer-bottom">
				<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'جميع الحقوق محفوظة.', 'souq-aarsal' ); ?></p>
			</div>
		</div>
	</footer>

	<?php if ( function_exists( 'souq_aarsal_render_cart_drawer' ) ) : ?>
		<?php souq_aarsal_render_cart_drawer(); ?>
	<?php endif; ?>

	<?php if ( function_exists( 'souq_aarsal_render_quick_view_modal' ) ) : ?>
		<?php souq_aarsal_render_quick_view_modal(); ?>
	<?php endif; ?>

	<?php if ( function_exists( 'WC' ) && WC()->cart ) : ?>
		<button type="button" class="souq-mobile-cart-fab souq-mini-cart-toggle" aria-label="<?php esc_attr_e( 'Open cart', 'souq-aarsal' ); ?>" data-count="<?php echo esc_attr( WC()->cart->get_cart_contents_count() ); ?>">
			<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
				<circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
				<path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
			</svg>
			<span class="souq-mini-cart-count"><?php echo esc_html( WC()->cart->get_cart_contents_count() ); ?></span>
		</button>
	<?php endif; ?>

</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>
