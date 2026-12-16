<?php
/**
 * Tema figlio di Abbadia Medica. L'aspetto sta in theme.json e in assets/css/cliente.css
 * (che il padre carica da solo). Qui solo la ricerca della pagina «Visite ed esami».
 *
 * @package abbadia-medica
 */

defined( 'ABSPATH' ) || exit;

/**
 * Script della ricerca, solo nella pagina «Visite ed esami» e differito.
 */
function abbadia_medica_script_visite() {
	if ( ! is_page( 'visite-ed-esami' ) ) {
		return;
	}
	$file = get_stylesheet_directory() . '/assets/js/visite.js';
	wp_enqueue_script(
		'abbadia-medica-visite',
		get_stylesheet_directory_uri() . '/assets/js/visite.js',
		array(),
		file_exists( $file ) ? (string) filemtime( $file ) : null,
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
}
add_action( 'wp_enqueue_scripts', 'abbadia_medica_script_visite' );
