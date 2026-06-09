<?php
/**
 * 404 template.
 *
 * @package Souq_Aarsal
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="primary" class="site-main">
	<div class="container souq-404">
		<h1><?php esc_html_e( 'الصفحة غير موجودة', 'souq-aarsal' ); ?></h1>
		<p><?php esc_html_e( 'عذراً، لم نتمكن من العثور على الصفحة المطلوبة.', 'souq-aarsal' ); ?></p>
		<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'العودة للرئيسية', 'souq-aarsal' ); ?></a>
	</div>
</main>

<?php
get_footer();
