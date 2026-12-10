<?php
defined( 'ABSPATH' ) || exit;
foreach ( array( 'i18n', 'setup', 'cpt', 'contact' ) as $f ) {
	require_once get_theme_file_path( "inc/$f.php" );
}

if ( is_admin() ) {
	require_once get_theme_file_path( 'inc/seed.php' );
}
