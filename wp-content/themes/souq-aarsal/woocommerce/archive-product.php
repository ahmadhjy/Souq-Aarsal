<?php
/**
 * Product archive template.
 *
 * @package Souq_Aarsal
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="primary" class="site-main souq-shop-main">
	<div class="container">
		<header class="souq-shop-header">
			<?php if ( apply_filters( 'woocommerce_show_page_title', true ) ) : ?>
				<h1 class="souq-shop-title"><?php woocommerce_page_title(); ?></h1>
			<?php endif; ?>

			<div class="souq-shop-toolbar">
				<?php souq_aarsal_product_search( esc_attr__( 'ابحث في المتجر…', 'souq-aarsal' ) ); ?>
				<?php if ( function_exists( 'souq_aarsal_render_category_filter' ) ) : ?>
					<?php souq_aarsal_render_category_filter(); ?>
				<?php endif; ?>
				<?php woocommerce_catalog_ordering(); ?>
			</div>

			<?php do_action( 'woocommerce_archive_description' ); ?>
		</header>

		<?php if ( woocommerce_product_loop() ) : ?>
			<?php do_action( 'woocommerce_before_shop_loop' ); ?>

			<?php woocommerce_product_loop_start(); ?>

			<?php while ( have_posts() ) : ?>
				<?php the_post(); ?>
				<?php wc_get_template_part( 'content', 'product' ); ?>
			<?php endwhile; ?>

			<?php woocommerce_product_loop_end(); ?>

			<?php do_action( 'woocommerce_after_shop_loop' ); ?>
		<?php else : ?>
			<?php do_action( 'woocommerce_no_products_found' ); ?>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
