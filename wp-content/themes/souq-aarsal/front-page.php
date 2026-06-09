<?php
/**
 * Homepage template.
 *
 * @package Souq_Aarsal
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="primary" class="site-main souq-home-main">
	<?php
	get_template_part( 'template-parts/home/hero' );
	get_template_part( 'template-parts/home/categories' );
	get_template_part( 'template-parts/home/offers' );
	get_template_part( 'template-parts/home/featured' );
	get_template_part( 'template-parts/home/bestsellers' );
	get_template_part( 'template-parts/home/new-arrivals' );
	get_template_part( 'template-parts/home/delivery-info' );
	?>
</main>

<?php
get_footer();
