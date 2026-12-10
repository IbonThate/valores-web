<?php
defined( 'ABSPATH' ) || exit;

/** Idioma actual (es / eu / en). Funciona con o sin Polylang. */
function v4_lang() {
	if ( function_exists( 'pll_current_language' ) ) {
		$l = pll_current_language( 'slug' );
		if ( $l ) { return $l; }
	}
	return 'es';
}

/** Texto fijo traducido: v4_t('skip'). Edita inc/strings.php. */
function v4_t( $key ) {
	static $s = null;
	if ( null === $s ) { $s = require get_theme_file_path( 'inc/strings.php' ); }
	$l = v4_lang();
	return $s[ $key ][ $l ] ?? $s[ $key ]['es'] ?? $key;
}

function v4_home_url() {
	return function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' );
}

/** ID de una página del sitio (en el idioma actual) por su clave: home, valores, accesibilidad... */
function v4_page_id( $key ) {
	$all = get_option( 'v4_pages', array() );
	$ids = $all[ $key ] ?? array();
	return (int) ( $ids[ v4_lang() ] ?? $ids['es'] ?? 0 );
}
function v4_page_url( $key ) {
	$id = v4_page_id( $key );
	return $id ? get_permalink( $id ) : home_url( '/' );
}

/** Selector de idioma accesible. */
function v4_lang_switcher() {
	if ( ! function_exists( 'pll_the_languages' ) ) { return; }
	$items = pll_the_languages( array( 'raw' => 1 ) );
	if ( ! $items ) { return; }
	echo '<nav aria-label="' . esc_attr( v4_t( 'lang_nav' ) ) . '"><ul class="flex gap-1">';
	foreach ( $items as $l ) {
		printf(
			'<li><a class="a11y-btn inline-block" href="%s" hreflang="%s" lang="%s" aria-label="%s"%s>%s</a></li>',
			esc_url( $l['url'] ), esc_attr( $l['slug'] ), esc_attr( $l['slug'] ), esc_attr( $l['name'] ),
			$l['current_lang'] ? ' aria-current="true"' : '', esc_html( strtoupper( $l['slug'] ) )
		);
	}
	echo '</ul></nav>';
}
