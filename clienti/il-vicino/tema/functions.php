<?php
/**
 * Tema figlio di un cliente. Il tema padre officina-base fa già tutto: contatti, modulo,
 * eventi, cookie, copertura, dati per Google. Qui va solo codice che serve a questo cliente,
 * di solito niente: l'aspetto sta in theme.json e in assets/css/cliente.css (che il padre
 * carica da solo se c'è).
 *
 * @package il-vicino
 */

defined( 'ABSPATH' ) || exit;

/**
 * Slider della galleria e pulsante «Top»: un solo script piccolo, in fondo e differito.
 * Non c'è nella pagina «presto online», come lo script del padre.
 */
function il_vicino_script() {
	if ( function_exists( 'officina_copertura_mostra' ) && officina_copertura_mostra() ) {
		return;
	}
	$file = get_stylesheet_directory() . '/assets/js/vicino.js';
	wp_enqueue_script(
		'il-vicino',
		get_stylesheet_directory_uri() . '/assets/js/vicino.js',
		array(),
		file_exists( $file ) ? (string) filemtime( $file ) : null,
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
}
add_action( 'wp_enqueue_scripts', 'il_vicino_script' );
