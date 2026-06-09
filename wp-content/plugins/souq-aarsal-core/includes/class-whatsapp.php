<?php
/**
 * WhatsApp order notification on thank-you page.
 *
 * @package Souq_Aarsal_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * WhatsApp order integration.
 */
class Souq_Aarsal_WhatsApp {

	const PHONE = '96171641635';

	/**
	 * Init hooks.
	 */
	public static function init() {
		add_action( 'woocommerce_thankyou', array( __CLASS__, 'render_thankyou_button' ), 20 );
		add_action( 'woocommerce_order_details_after_order_table', array( __CLASS__, 'render_order_details_button' ), 20 );
	}

	/**
	 * Build WhatsApp message from order.
	 *
	 * @param WC_Order $order Order.
	 * @return string
	 */
	public static function build_message( $order ) {
		if ( ! $order ) {
			return '';
		}

		$lines   = array();
		$lines[] = __( 'طلب جديد من سوق عرسال', 'souq-aarsal' );
		$lines[] = '-------------------';
		$lines[] = sprintf( '%s: #%s', __( 'رقم الطلب', 'souq-aarsal' ), $order->get_order_number() );
		$lines[] = sprintf( '%s: %s', __( 'الاسم', 'souq-aarsal' ), $order->get_formatted_billing_full_name() );
		$lines[] = sprintf( '%s: %s', __( 'الهاتف', 'souq-aarsal' ), $order->get_billing_phone() );
		$lines[] = sprintf( '%s: %s', __( 'العنوان', 'souq-aarsal' ), self::format_address( $order ) );
		$lines[] = '-------------------';
		$lines[] = __( 'المنتجات:', 'souq-aarsal' );

		foreach ( $order->get_items() as $item ) {
			$lines[] = sprintf(
				'• %s × %s',
				$item->get_name(),
				$item->get_quantity()
			);
		}

		$lines[] = '-------------------';
		$lines[] = sprintf( '%s: %s', __( 'المجموع', 'souq-aarsal' ), wp_strip_all_tags( $order->get_formatted_order_total() ) );
		$lines[] = sprintf( '%s: %s', __( 'طريقة الدفع', 'souq-aarsal' ), $order->get_payment_method_title() );

		return implode( "\n", $lines );
	}

	/**
	 * Format billing/shipping address.
	 *
	 * @param WC_Order $order Order.
	 * @return string
	 */
	private static function format_address( $order ) {
		$address = $order->get_formatted_shipping_address();
		if ( empty( $address ) ) {
			$address = $order->get_formatted_billing_address();
		}
		return wp_strip_all_tags( str_replace( '<br/>', ', ', $address ) );
	}

	/**
	 * Build WhatsApp URL.
	 *
	 * @param WC_Order $order Order.
	 * @return string
	 */
	public static function get_url( $order ) {
		$phone   = apply_filters( 'souq_aarsal_whatsapp_number', self::PHONE );
		$message = rawurlencode( self::build_message( $order ) );
		return 'https://wa.me/' . $phone . '?text=' . $message;
	}

	/**
	 * Render button markup.
	 *
	 * @param WC_Order $order Order.
	 */
	public static function render_button( $order ) {
		if ( ! $order ) {
			return;
		}
		$url = self::get_url( $order );
		?>
		<div class="souq-whatsapp-order">
			<a href="<?php echo esc_url( $url ); ?>" class="btn btn--whatsapp" target="_blank" rel="noopener noreferrer">
				<?php esc_html_e( 'إرسال الطلب عبر واتساب', 'souq-aarsal' ); ?>
			</a>
			<p class="souq-whatsapp-order__hint"><?php esc_html_e( 'أرسل تفاصيل طلبك عبر واتساب لتسريع التوصيل.', 'souq-aarsal' ); ?></p>
		</div>
		<?php
	}

	/**
	 * Thank you page button.
	 *
	 * @param int $order_id Order ID.
	 */
	public static function render_thankyou_button( $order_id ) {
		if ( ! $order_id ) {
			return;
		}
		$order = wc_get_order( $order_id );
		self::render_button( $order );
	}

	/**
	 * Order details / email view area.
	 *
	 * @param WC_Order $order Order.
	 */
	public static function render_order_details_button( $order ) {
		self::render_button( $order );
	}
}
