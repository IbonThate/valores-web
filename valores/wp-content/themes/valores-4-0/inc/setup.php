<?php
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	register_nav_menus( array( 'primary' => 'Menú principal' ) );
} );

add_action( 'wp_enqueue_scripts', function () {
	$d = get_theme_file_path(); $u = get_theme_file_uri();
	// Si existe assets/css/main.css (compilado con Node) se usa; si no, Tailwind se carga por CDN (ver wp_head).
	if ( file_exists( "$d/assets/css/main.css" ) ) {
		wp_enqueue_style( 'v4-main', "$u/assets/css/main.css", array(), filemtime( "$d/assets/css/main.css" ) );
	}
	if ( is_front_page() ) {
		wp_enqueue_style( 'v4-home-gallery', "$u/assets/css/home-gallery.css", array(), filemtime( "$d/assets/css/home-gallery.css" ) );
	}
	wp_enqueue_script( 'v4-main', "$u/assets/js/main.js", array(), filemtime( "$d/assets/js/main.js" ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
} );

// Tailwind "Play CDN": no necesita instalar nada, pero requiere internet. Configuración en assets/js/tailwind-config.js
// y estilos propios (.btn, .field...) en src/input.css.
add_action( 'wp_head', function () {
	$d = get_theme_file_path();
	if ( file_exists( "$d/assets/css/main.css" ) ) { return; }
	$css = preg_replace( '/@tailwind[^;]+;/', '', (string) file_get_contents( "$d/src/input.css" ) );
	echo '<script src="https://cdn.tailwindcss.com?plugins=typography"></script>' . "\n";
	echo '<script src="' . esc_url( get_theme_file_uri( 'assets/js/tailwind-config.js' ) ) . '"></script>' . "\n";
	echo '<style type="text/tailwindcss">' . $css . '</style>' . "\n"; // phpcs:ignore
}, 1 );

// Marca la página actual del menú para lectores de pantalla.
add_filter( 'nav_menu_link_attributes', function ( $a, $item ) {
	if ( in_array( 'current-menu-item', (array) $item->classes, true ) ) { $a['aria-current'] = 'page'; }
	return $a;
}, 10, 2 );

// Personalizar > Portada: vídeo.
add_action( 'customize_register', function ( $c ) {
	$c->add_section( 'v4_home', array( 'title' => 'Portada', 'priority' => 30 ) );
	$c->add_setting( 'v4_video_url', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
	$c->add_control( 'v4_video_url', array( 'label' => 'Vídeo de portada (URL de YouTube o Vimeo)', 'section' => 'v4_home', 'type' => 'url' ) );
} );

/* ---- Ayudas de diseño: un color y un símbolo por valor ---- */
function v4_value_classes( $key ) {
	$m = array(
		'solidaridad'      => 'bg-solidaridad text-white',
		'iniciativa'       => 'bg-iniciativa text-ink',
		'inclusion'        => 'bg-inclusion text-white',
		'interdependencia' => 'bg-interdependencia text-white',
		'pink'             => 'bg-pink text-white',
		'menta'            => 'bg-menta text-ink',
		'naranja'          => 'bg-naranja text-ink',
		'lima'             => 'bg-lima text-ink',
		'morado'           => 'bg-morado text-white',
	);
	return $m[ $key ] ?? $m['solidaridad'];
}
/** Elige un valor (color) de forma estable a partir de un ID. */
function v4_pick_key( $id ) {
	$k = array( 'solidaridad', 'pink', 'interdependencia', 'naranja', 'morado', 'menta', 'inclusion', 'lima' );
	return $k[ (int) $id % 8 ];
}
function v4_icon( $key ) {
	$p = array(
		'solidaridad'      => '<path d="M24 42S5 31 5 17a10 10 0 0 1 19-4 10 10 0 0 1 19 4c0 14-19 25-19 25z"/>',
		'iniciativa'       => '<path d="M24 4l6 14 14 6-14 6-6 14-6-14L4 24l14-6z"/>',
		'inclusion'        => '<circle cx="24" cy="24" r="20"/><circle cx="24" cy="17" r="4"/><circle cx="15" cy="30" r="4"/><circle cx="33" cy="30" r="4"/>',
		'interdependencia' => '<circle cx="17" cy="24" r="12"/><circle cx="31" cy="24" r="12"/>',
	);
	return '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round" stroke-linecap="round" class="h-full w-full" aria-hidden="true" focusable="false">' . ( $p[ $key ] ?? '<path d="M8 40C8 16 24 6 42 6c0 20-10 34-34 34zM8 40L28 20"/>' ) . '</svg>';
}
function v4_values_query() {
	return new WP_Query( array( 'post_type' => 'valor', 'posts_per_page' => 4, 'orderby' => 'menu_order', 'order' => 'ASC', 'lang' => v4_lang() ) );
}
