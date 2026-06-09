<?php
/**
 * Enqueue scripts and styles.
 *
 * @package Souq_Aarsal
 */

defined( 'ABSPATH' ) || exit;

/**
 * Enqueue theme assets.
 */
function souq_aarsal_enqueue_assets() {
	wp_enqueue_style(
		'souq-aarsal-fonts',
		'https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'souq-aarsal-main',
		SOUQ_AARSAL_URI . '/assets/css/main.css',
		array( 'souq-aarsal-fonts' ),
		SOUQ_AARSAL_VERSION
	);

	if ( souq_aarsal_is_rtl() ) {
		wp_enqueue_style(
			'souq-aarsal-rtl',
			SOUQ_AARSAL_URI . '/assets/css/rtl.css',
			array( 'souq-aarsal-main' ),
			SOUQ_AARSAL_VERSION
		);
	}

	wp_enqueue_script(
		'souq-aarsal-main',
		SOUQ_AARSAL_URI . '/assets/js/main.js',
		array(),
		SOUQ_AARSAL_VERSION,
		true
	);

	wp_localize_script( 'souq-aarsal-main', 'souqAarsalTheme', array(
		'isRtl' => souq_aarsal_is_rtl(),
	) );
}
add_action( 'wp_enqueue_scripts', 'souq_aarsal_enqueue_assets' );
