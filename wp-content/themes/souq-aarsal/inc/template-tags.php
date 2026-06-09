<?php
/**
 * Template tags and helpers.
 *
 * @package Souq_Aarsal
 */

defined( 'ABSPATH' ) || exit;

/**
 * Site logo or title.
 */
function souq_aarsal_site_branding() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	?>
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-title" rel="home">
		<?php echo esc_html( get_bloginfo( 'name' ) ); ?>
	</a>
	<?php
}

/**
 * Render primary navigation.
 */
function souq_aarsal_primary_nav() {
	wp_nav_menu( array(
		'theme_location' => 'primary',
		'menu_class'     => 'primary-menu',
		'container'      => false,
		'fallback_cb'    => 'souq_aarsal_fallback_menu',
	) );
}

/**
 * Fallback menu when no menu assigned.
 */
function souq_aarsal_fallback_menu() {
	$shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
	?>
	<ul class="primary-menu">
		<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'souq-aarsal' ); ?></a></li>
		<li><a href="<?php echo esc_url( $shop_url ); ?>"><?php esc_html_e( 'Shop', 'souq-aarsal' ); ?></a></li>
	</ul>
	<?php
}

/**
 * Product search form.
 *
 * @param string $placeholder Placeholder text.
 */
function souq_aarsal_product_search( $placeholder = '' ) {
	if ( ! function_exists( 'get_product_search_form' ) ) {
		return;
	}

	if ( '' === $placeholder ) {
		$placeholder = esc_attr__( 'Search products…', 'souq-aarsal' );
	}

	?>
	<div class="souq-search">
		<form role="search" method="get" class="souq-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="souq-search-field"><?php esc_html_e( 'Search products', 'souq-aarsal' ); ?></label>
			<input type="search" id="souq-search-field" class="souq-search-field" placeholder="<?php echo esc_attr( $placeholder ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s" />
			<input type="hidden" name="post_type" value="product" />
			<button type="submit" class="souq-search-submit" aria-label="<?php esc_attr_e( 'Search', 'souq-aarsal' ); ?>">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
			</button>
		</form>
	</div>
	<?php
}

/**
 * WhatsApp contact URL.
 *
 * @return string
 */
function souq_aarsal_whatsapp_url() {
	$number = apply_filters( 'souq_aarsal_whatsapp_number', '96171641635' );
	$message = rawurlencode( __( 'مرحباً، أود الاستفسار عن منتجات سوق عرسال.', 'souq-aarsal' ) );
	return 'https://wa.me/' . $number . '?text=' . $message;
}
