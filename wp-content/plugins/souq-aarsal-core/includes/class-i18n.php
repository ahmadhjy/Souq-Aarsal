<?php
/**
 * Multilingual helpers — Polylang & WPML compatible.
 *
 * @package Souq_Aarsal_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * I18n utilities.
 */
class Souq_Aarsal_I18n {

	/**
	 * Init hooks.
	 */
	public static function init() {
		// Reserved for future string registration.
	}

	/**
	 * Render language switcher for header.
	 */
	public static function render_language_switcher() {
		if ( function_exists( 'pll_the_languages' ) ) {
			$languages = pll_the_languages( array( 'raw' => 1 ) );
			if ( empty( $languages ) ) {
				return;
			}
			echo '<div class="souq-lang-switcher" aria-label="' . esc_attr__( 'Language', 'souq-aarsal' ) . '">';
			foreach ( $languages as $lang ) {
				$class = ! empty( $lang['current_lang'] ) ? ' is-active' : '';
				printf(
					'<a href="%s" class="souq-lang-switcher__item%s" hreflang="%s">%s</a>',
					esc_url( $lang['url'] ),
					esc_attr( $class ),
					esc_attr( $lang['slug'] ),
					esc_html( strtoupper( $lang['slug'] ) )
				);
			}
			echo '</div>';
			return;
		}

		if ( function_exists( 'icl_get_languages' ) ) {
			$languages = icl_get_languages( 'skip_missing=0' );
			if ( empty( $languages ) ) {
				return;
			}
			echo '<div class="souq-lang-switcher" aria-label="' . esc_attr__( 'Language', 'souq-aarsal' ) . '">';
			foreach ( $languages as $lang ) {
				$class = ! empty( $lang['active'] ) ? ' is-active' : '';
				printf(
					'<a href="%s" class="souq-lang-switcher__item%s" hreflang="%s">%s</a>',
					esc_url( $lang['url'] ),
					esc_attr( $class ),
					esc_attr( $lang['language_code'] ),
					esc_html( strtoupper( $lang['language_code'] ) )
				);
			}
			echo '</div>';
		}
	}
}

function souq_aarsal_language_switcher() {
	Souq_Aarsal_I18n::render_language_switcher();
}
