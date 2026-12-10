<?php
/**
 * Herramientas > Contenido Valores 4.0
 * Crea (una sola vez) idiomas, páginas, valores, noticias y menús de ejemplo en es / eu / en.
 */
defined( 'ABSPATH' ) || exit;
require_once get_theme_file_path( 'inc/contenido.php' );

add_action( 'admin_menu', function () {
	add_management_page( 'Contenido Valores 4.0', 'Contenido Valores 4.0', 'manage_options', 'v4-seed', 'v4_seed_page' );
} );

add_action( 'admin_notices', function () {
	if ( get_option( 'v4_seeded' ) || ! current_user_can( 'manage_options' ) ) { return; }
	printf( '<div class="notice notice-info"><p>Valores 4.0: falta cargar el contenido de ejemplo. <a href="%s">Cargarlo ahora</a></p></div>', esc_url( admin_url( 'tools.php?page=v4-seed' ) ) );
} );

add_action( 'admin_post_v4_seed', function () {
	if ( ! current_user_can( 'manage_options' ) ) { wp_die( 'Sin permisos' ); }
	check_admin_referer( 'v4_seed' );
	if ( ! get_option( 'v4_seeded' ) ) {
		@set_time_limit( 300 ); // phpcs:ignore
		set_transient( 'v4_seed_warnings', v4_seed_all(), 600 );
	}
	wp_safe_redirect( admin_url( 'tools.php?page=v4-seed' ) );
	exit;
} );

function v4_seed_page() {
	echo '<div class="wrap"><h1>Contenido de ejemplo Valores 4.0</h1>';
	if ( get_option( 'v4_seeded' ) ) {
		echo '<p>El contenido de ejemplo ya está cargado.</p>';
		foreach ( (array) get_transient( 'v4_seed_warnings' ) as $w ) {
			echo '<div class="notice notice-warning inline"><p>' . esc_html( $w ) . '</p></div>';
		}
		echo '<p><a class="button button-primary" href="' . esc_url( home_url( '/' ) ) . '">Ver la web</a></p>';
	} else {
		if ( ! function_exists( 'pll_the_languages' ) ) {
			echo '<div class="notice notice-warning inline"><p>Polylang no está activo: instálalo y actívalo en Plugins antes de cargar el contenido (si no, solo se creará en español).</p></div>';
		}
		echo '<p>Crea los idiomas (es, eu, en), 7 páginas, los 4 valores, 3 noticias y los menús, todo con lorem ipsum. Solo se puede hacer una vez y tarda unos segundos.</p>';
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="v4_seed">';
		wp_nonce_field( 'v4_seed' );
		submit_button( 'Cargar contenido de ejemplo' );
		echo '</form>';
	}
	echo '</div>';
}

function v4_seed_blocks( $short = false, $img = 0 ) {
	$p = array(
		'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.',
		'Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.',
		'Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.',
	);
	$b = function ( $t ) { return "<!-- wp:paragraph --><p>$t</p><!-- /wp:paragraph -->\n"; };
	if ( $short ) { return $b( $p[0] ); }
	$fig = '';
	if ( $img ) {
		$fig = '<!-- wp:image {"id":' . $img . ',"sizeSlug":"large","linkDestination":"none"} --><figure class="wp-block-image size-large"><img src="' . esc_url( wp_get_attachment_image_url( $img, 'large' ) ) . '" alt="Imagen de ejemplo" class="wp-image-' . $img . '"/></figure><!-- /wp:image -->' . "\n";
	}
	$li = '';
	foreach ( array( 'Lorem ipsum dolor sit amet', 'Consectetur adipiscing elit', 'Sed do eiusmod tempor' ) as $t ) {
		$li .= "<!-- wp:list-item --><li>$t</li><!-- /wp:list-item -->";
	}
	return $b( $p[0] ) . $fig . $b( $p[1] )
		. "<!-- wp:heading --><h2 class=\"wp-block-heading\">Lorem ipsum dolor sit amet</h2><!-- /wp:heading -->\n"
		. $b( $p[2] )
		. "<!-- wp:list --><ul class=\"wp-block-list\">$li</ul><!-- /wp:list -->\n"
		. $b( $p[0] );
}

function v4_seed_make( $type, $title, $content, $lang, $extra = array() ) {
	$id = wp_insert_post( array_merge( array(
		'post_type' => $type, 'post_status' => 'publish', 'post_title' => $title, 'post_content' => $content,
	), $extra ) );
	if ( $id && ! is_wp_error( $id ) && function_exists( 'pll_set_post_language' ) ) { pll_set_post_language( $id, $lang ); }
	return (int) $id;
}
function v4_seed_image( $n ) {
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	$src = get_theme_file_path( "assets/img/ejemplo-$n.png" );
	if ( ! file_exists( $src ) ) { return 0; }
	$tmp = wp_tempnam( $src );
	copy( $src, $tmp );
	$id = media_handle_sideload( array( 'name' => "ejemplo-$n.png", 'tmp_name' => $tmp ), 0, 'Imagen de ejemplo ' . $n );
	if ( is_wp_error( $id ) ) { @unlink( $tmp ); return 0; } // phpcs:ignore
	update_post_meta( $id, '_wp_attachment_image_alt', 'Imagen de ejemplo' );
	return (int) $id;
}
function v4_seed_link( $ids ) {
	if ( function_exists( 'pll_save_post_translations' ) ) { pll_save_post_translations( $ids ); }
}

function v4_seed_all() {
	$warn  = array();
	$codes = array( 'es', 'eu', 'en' );
	$has_pll = function_exists( 'PLL' ) && PLL() && isset( PLL()->model );

	if ( $has_pll ) {
		$defs = array( 'es' => array( 'Español', 'es_ES', 'es' ), 'eu' => array( 'Euskara', 'eu', '' ), 'en' => array( 'English', 'en_US', 'gb' ) );
		foreach ( $codes as $i => $c ) {
			if ( PLL()->model->get_language( $c ) ) { continue; }
			$r = PLL()->model->add_language( array( 'name' => $defs[ $c ][0], 'slug' => $c, 'locale' => $defs[ $c ][1], 'rtl' => 0, 'term_group' => $i, 'flag' => $defs[ $c ][2] ) );
			if ( is_wp_error( $r ) ) { $warn[] = "Idioma $c: " . $r->get_error_message() . ' (añádelo en Ajustes > Idiomas).'; }
		}
	} else {
		$warn[] = 'Polylang no estaba activo: solo se ha creado el contenido en español.';
	}

	$excerpt = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit sed do eiusmod.';
	$P = array(
		'home'          => array( 't' => array( 'Centro San Luis, un espacio para crecer', 'Centro San Luis, hazteko gunea', 'Centro San Luis, a space to grow' ), 'm' => array( 'Inicio', 'Hasiera', 'Home' ) ),
		'valores'       => array( 't' => array( 'Valores y convivencia social', 'Balioak eta gizarte-bizikidetza', 'Values and social coexistence' ), 'm' => array( 'Valores', 'Balioak', 'Values' ) ),
		'proyectos'     => array( 't' => array( 'Proyectos y actividades', 'Proiektuak eta jarduerak', 'Projects and activities' ), 'm' => array( 'Proyectos', 'Proiektuak', 'Projects' ) ),
		'accesibilidad' => array( 't' => array( 'Accesibilidad e inclusión', 'Irisgarritasuna eta inklusioa', 'Accessibility and inclusion' ), 'm' => array( 'Accesibilidad', 'Irisgarritasuna', 'Accessibility' ) ),
		'excelencia'    => array( 't' => array( 'Excelencia académica e innovación', 'Bikaintasun akademikoa eta berrikuntza', 'Academic excellence and innovation' ), 'm' => array( 'Excelencia', 'Bikaintasuna', 'Excellence' ) ),
		'orientacion'   => array( 't' => array( 'Departamento de Orientación y Atención Individualizada', 'Orientazio Saila', 'Guidance Department' ), 'm' => array( 'Orientación', 'Orientazioa', 'Guidance' ) ),
		'noticias'      => array( 't' => array( 'Noticias', 'Albisteak', 'News' ), 'm' => array( 'Noticias', 'Albisteak', 'News' ) ),
		'contacto'      => array( 't' => array( 'Contacto', 'Harremana', 'Contact' ), 'm' => array( 'Contacto', 'Harremana', 'Contact' ) ),
	);
	$use = $has_pll ? $codes : array( 'es' );
	$imgs = array();
	for ( $n = 1; $n <= 6; $n++ ) { $imgs[ $n ] = v4_seed_image( $n ); }
	$img_of = array( 'valores' => 1, 'proyectos' => 5, 'accesibilidad' => 2, 'excelencia' => 3, 'orientacion' => 4 );

	$pages = array();
	foreach ( $P as $key => $p ) {
		foreach ( $use as $i => $c ) {
			$real  = v4c_content( $key, $c, $imgs[ $img_of[ $key ] ?? 0 ] ?? 0 );
			$extra = array( 'post_excerpt' => v4c_excerpt( $key, $c ) ?: $excerpt );
			if ( 'valores' === $key ) { $extra['meta_input'] = array( '_wp_page_template' => 'template-valores.php' ); }
			if ( $real ) { $content = $real; }
			elseif ( 'home' === $key ) { $content = v4_seed_blocks( true ); }
			elseif ( 'contacto' === $key ) { $content = v4_seed_blocks( true ) . '<!-- wp:shortcode -->[v4_contact_form]<!-- /wp:shortcode -->'; }
			elseif ( 'noticias' === $key ) { $content = ''; }
			else { $content = v4_seed_blocks( false, $imgs[ $img_of[ $key ] ] ?? 0 ); }
			$pages[ $key ][ $c ] = v4_seed_make( 'page', $p['t'][ $i ], $content, $c, $extra );
			if ( ! empty( $imgs[ $img_of[ $key ] ?? 0 ] ) ) { set_post_thumbnail( $pages[ $key ][ $c ], $imgs[ $img_of[ $key ] ] ); }
		}
		v4_seed_link( $pages[ $key ] );
	}

	$V = array(
		'inclusion'        => array( 'Inclusión', 'Inklusioa', 'Inclusion' ),
		'solidaridad'      => array( 'Solidaridad', 'Solidaritatea', 'Solidarity' ),
		'iniciativa'       => array( 'Iniciativa', 'Iniziatiba', 'Initiative' ),
		'interdependencia' => array( 'Interdependencia', 'Interdependentzia', 'Interdependence' ),
	);
	$n = 0;
	foreach ( $V as $key => $titles ) {
		$ids = array();
		foreach ( $use as $i => $c ) {
			$txt = v4c_valor( $key, $c );
			$ids[ $c ] = v4_seed_make( 'valor', $titles[ $i ], $txt ? v4c_p( $txt ) : v4_seed_blocks(), $c, array( 'post_excerpt' => $txt ? $txt : $excerpt, 'menu_order' => $n, 'meta_input' => array( 'valor_key' => $key ) ) );
		}
		v4_seed_link( $ids );
		$n++;
	}

	$N = array(
		array( 'Taller de aprendizaje-servicio en el barrio', 'Ikaskuntza-zerbitzuko tailerra auzoan', 'Service-learning workshop in the neighbourhood' ),
		array( 'Jornada de puertas abiertas accesible', 'Ate irekien jardunaldi irisgarria', 'Accessible open day' ),
		array( 'El alumnado propone soluciones creativas', 'Ikasleek irtenbide sortzaileak proposatzen dituzte', 'Students propose creative solutions' ),
	);
	foreach ( $N as $d => $titles ) {
		$ids = array();
		foreach ( $use as $i => $c ) {
			$ids[ $c ] = v4_seed_make( 'post', $titles[ $i ], v4_seed_blocks( false, $imgs[ 4 + $d ] ), $c, array( 'post_excerpt' => $excerpt, 'post_date' => gmdate( 'Y-m-d H:i:s', time() - $d * 5 * DAY_IN_SECONDS ) ) );
			if ( ! empty( $imgs[ 4 + $d ] ) ) { set_post_thumbnail( $ids[ $c ], $imgs[ 4 + $d ] ); }
		}
		v4_seed_link( $ids );
	}

	$order = array( 'home', 'valores', 'proyectos', 'accesibilidad', 'excelencia', 'orientacion', 'noticias', 'contacto' );
	$menus = array();
	foreach ( $use as $i => $c ) {
		$mid = wp_create_nav_menu( 'Principal ' . strtoupper( $c ) . ' ' . wp_generate_password( 3, false ) );
		if ( is_wp_error( $mid ) ) { continue; }
		foreach ( $order as $key ) {
			wp_update_nav_menu_item( $mid, 0, array(
				'menu-item-title' => $P[ $key ]['m'][ $i ], 'menu-item-type' => 'post_type', 'menu-item-object' => 'page',
				'menu-item-object-id' => $pages[ $key ][ $c ], 'menu-item-status' => 'publish',
			) );
		}
		$menus[ $c ] = $mid;
	}
	if ( isset( $menus['es'] ) ) { set_theme_mod( 'nav_menu_locations', array( 'primary' => $menus['es'] ) ); }

	update_option( 'blogname', 'Centro San Luis' );
	update_option( 'blogdescription', 'Valores 4.0 · Un espacio para crecer' );
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $pages['home']['es'] );
	update_option( 'page_for_posts', $pages['noticias']['es'] );
	update_option( 'timezone_string', 'Europe/Madrid' );
	update_option( 'default_comment_status', 'closed' );
	update_option( 'v4_pages', $pages );
	foreach ( array( 1, 2 ) as $pid ) {
		$post = get_post( $pid );
		if ( $post && in_array( $post->post_name, array( 'hello-world', 'hola-mundo', 'sample-page', 'pagina-de-ejemplo' ), true ) ) { wp_delete_post( $pid, true ); }
	}

	if ( $has_pll ) {
		$o = get_option( 'polylang', array() );
		$o['default_lang'] = 'es';
		$o['hide_default'] = 1;   // español en la raíz; /eu/ y /en/ para el resto
		$o['force_lang']   = 1;
		$o['rewrite']      = 1;
		$o['redirect_lang'] = 0;
		$o['browser']      = 0;
		foreach ( $menus as $c => $mid ) { $o['nav_menus']['valores-4-0']['primary'][ $c ] = $mid; }
		update_option( 'polylang', $o );
		update_option( 'pll_dismissed_notices', array( 'wizard' ) );
	}

	$GLOBALS['wp_rewrite']->set_permalink_structure( '/%postname%/' );
	flush_rewrite_rules();
	update_option( 'v4_seeded', 1 );
	$warn[] = 'Si alguna página da error 404, entra en Ajustes > Enlaces permanentes y pulsa «Guardar cambios».';
	return $warn;
}

// Primera carga del administrador tras instalar: crea el contenido de ejemplo automáticamente (una sola vez).
add_action( 'admin_init', function () {
	if ( get_option( 'v4_seeded' ) || ! current_user_can( 'manage_options' ) ) { return; }
	if ( wp_doing_ajax() || ( defined( 'DOING_CRON' ) && DOING_CRON ) || ! function_exists( 'pll_the_languages' ) ) { return; }
	if ( get_transient( 'v4_seed_lock' ) ) { return; }
	set_transient( 'v4_seed_lock', 1, 300 );
	@set_time_limit( 0 ); // phpcs:ignore
	set_transient( 'v4_seed_warnings', v4_seed_all(), 600 );
	wp_safe_redirect( admin_url( 'tools.php?page=v4-seed' ) );
	exit;
}, 1 );
