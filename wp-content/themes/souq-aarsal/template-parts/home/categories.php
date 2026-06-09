<?php
/**
 * Homepage category cards.
 *
 * @package Souq_Aarsal
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'souq_aarsal_get_category_cards' ) ) {
	return;
}

$categories = souq_aarsal_get_category_cards();

if ( empty( $categories ) ) {
	return;
}
?>

<section class="souq-section souq-categories">
	<div class="container">
		<header class="souq-section__header">
			<h2 class="souq-section__title"><?php esc_html_e( 'تسوّق حسب القسم', 'souq-aarsal' ); ?></h2>
			<p class="souq-section__desc"><?php esc_html_e( 'اختر القسم المناسب وابدأ التسوّق بسرعة', 'souq-aarsal' ); ?></p>
		</header>
		<div class="souq-category-grid">
			<?php foreach ( $categories as $cat ) : ?>
				<a href="<?php echo esc_url( $cat['url'] ); ?>" class="souq-category-card" style="--cat-color: <?php echo esc_attr( $cat['color'] ); ?>">
					<span class="souq-category-card__icon" aria-hidden="true"><?php echo esc_html( $cat['icon'] ); ?></span>
					<span class="souq-category-card__name"><?php echo esc_html( $cat['name'] ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
