<?php
/**
 * Header template.
 *
 * @package Souq_Aarsal
 */

defined( 'ABSPATH' ) || exit;
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'souq-aarsal' ); ?></a>

	<header id="masthead" class="site-header">
		<div class="header-top">
			<div class="container header-top__inner">
				<p class="header-tagline"><?php esc_html_e( 'توصيل سريع إلى عرسال والمناطق المجاورة', 'souq-aarsal' ); ?></p>
				<div class="header-contact">
					<?php if ( function_exists( 'souq_aarsal_language_switcher' ) ) : ?>
						<?php souq_aarsal_language_switcher(); ?>
					<?php endif; ?>
					<a href="mailto:info@souqaarsal.com">info@souqaarsal.com</a>
					<a href="<?php echo esc_url( souq_aarsal_whatsapp_url() ); ?>" class="header-whatsapp" target="_blank" rel="noopener noreferrer">
						<?php esc_html_e( 'واتساب', 'souq-aarsal' ); ?>
					</a>
				</div>
			</div>
		</div>

		<div class="header-main">
			<div class="container header-main__inner">
				<div class="site-branding">
					<?php souq_aarsal_site_branding(); ?>
				</div>

				<div class="header-search">
					<?php souq_aarsal_product_search(); ?>
				</div>

				<div class="header-actions">
					<?php if ( function_exists( 'souq_aarsal_render_mini_cart' ) ) : ?>
						<?php souq_aarsal_render_mini_cart(); ?>
					<?php endif; ?>

					<button type="button" class="menu-toggle" aria-controls="mobile-navigation" aria-expanded="false" aria-label="<?php esc_attr_e( 'Menu', 'souq-aarsal' ); ?>">
						<span class="menu-toggle__bar"></span>
						<span class="menu-toggle__bar"></span>
						<span class="menu-toggle__bar"></span>
					</button>
				</div>
			</div>
		</div>

		<nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e( 'Primary', 'souq-aarsal' ); ?>">
			<div class="container">
				<?php souq_aarsal_primary_nav(); ?>
			</div>
		</nav>

		<nav id="mobile-navigation" class="mobile-navigation" hidden>
			<div class="container">
				<?php
				wp_nav_menu( array(
					'theme_location' => 'mobile',
					'menu_class'     => 'mobile-menu',
					'container'      => false,
					'fallback_cb'    => 'souq_aarsal_fallback_menu',
				) );
				?>
			</div>
		</nav>
	</header>

	<div id="content" class="site-content">
