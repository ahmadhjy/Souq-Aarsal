<?php
/**
 * Search results — products focus.
 *
 * @package Souq_Aarsal
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="primary" class="site-main souq-shop-main">
	<div class="container">
		<header class="souq-shop-header">
			<h1 class="souq-shop-title">
				<?php
				printf(
					/* translators: %s: search query */
					esc_html__( 'نتائج البحث عن: %s', 'souq-aarsal' ),
					esc_html( get_search_query() )
				);
				?>
			</h1>
			<?php souq_aarsal_product_search(); ?>
		</header>

		<?php if ( have_posts() ) : ?>
			<ul class="products souq-product-grid columns-4">
				<?php
				while ( have_posts() ) :
					the_post();
					if ( 'product' === get_post_type() ) {
						wc_get_template_part( 'content', 'product' );
					}
				endwhile;
				?>
			</ul>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<div class="souq-empty-state">
				<p><?php esc_html_e( 'لم نعثر على منتجات مطابقة. جرّب كلمة بحث أخرى.', 'souq-aarsal' ); ?></p>
				<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="btn btn--primary"><?php esc_html_e( 'تصفح المتجر', 'souq-aarsal' ); ?></a>
			</div>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
