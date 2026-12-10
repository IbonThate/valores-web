<?php
defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	register_post_type( 'valor', array(
		'labels'       => array( 'name' => 'Valores', 'singular_name' => 'Valor', 'add_new_item' => 'Añadir valor', 'edit_item' => 'Editar valor' ),
		'public'       => true,
		'show_in_rest' => true,
		'menu_icon'    => 'dashicons-heart',
		'menu_position' => 21,
		'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
		'rewrite'      => array( 'slug' => 'valor' ),
	) );
	// Mensajes recibidos por el formulario de contacto (solo lectura en el administrador).
	register_post_type( 'mensaje', array(
		'labels'       => array( 'name' => 'Mensajes', 'singular_name' => 'Mensaje' ),
		'public'       => false,
		'show_ui'      => true,
		'menu_icon'    => 'dashicons-email',
		'menu_position' => 22,
		'supports'     => array( 'title', 'editor' ),
		'capabilities' => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap' => true,
	) );
} );

// Traducir el tipo "valor" con Polylang.
add_filter( 'pll_get_post_types', function ( $types ) {
	$types['valor'] = 'valor';
	return $types;
} );

// Selector de color/símbolo en la ficha de cada valor.
add_action( 'add_meta_boxes', function () {
	add_meta_box( 'v4_valor', 'Color y símbolo', 'v4_valor_box', 'valor', 'side' );
} );
function v4_valor_box( $post ) {
	$v = get_post_meta( $post->ID, 'valor_key', true );
	wp_nonce_field( 'v4_valor', 'v4_valor_n' );
	echo '<select name="valor_key">';
	foreach ( array( 'solidaridad' => 'Azul: Solidaridad', 'iniciativa' => 'Amarillo: Iniciativa', 'inclusion' => 'Rojo: Inclusión', 'interdependencia' => 'Verde: Interdependencia' ) as $k => $l ) {
		printf( '<option value="%s"%s>%s</option>', esc_attr( $k ), selected( $v, $k, false ), esc_html( $l ) );
	}
	echo '</select>';
}
add_action( 'save_post_valor', function ( $id ) {
	if ( ! isset( $_POST['v4_valor_n'] ) || ! wp_verify_nonce( $_POST['v4_valor_n'], 'v4_valor' ) || ! current_user_can( 'edit_post', $id ) ) { return; }
	$k = sanitize_key( wp_unslash( $_POST['valor_key'] ?? '' ) );
	if ( $k ) { update_post_meta( $id, 'valor_key', $k ); }
} );
