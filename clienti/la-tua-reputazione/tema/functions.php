<?php
/**
 * Tema figlio di La Tua Reputazione. Contatti, modulo, eventi, cookie e copertura li fa il
 * tema padre officina-base; qui ci sono solo lo script della home e il disegno della stella.
 *
 * @package la-tua-reputazione
 */

defined( 'ABSPATH' ) || exit;

/**
 * Script della home (confronto, indice a stelle, demo a richiesta): in fondo e differito.
 */
function tr_script(): void {
	if ( ! is_front_page() || ( function_exists( 'officina_copertura_mostra' ) && officina_copertura_mostra() ) ) {
		return;
	}
	$file = get_stylesheet_directory() . '/assets/js/reputazione.js';
	wp_enqueue_script(
		'la-tua-reputazione',
		get_stylesheet_directory_uri() . '/assets/js/reputazione.js',
		array(),
		file_exists( $file ) ? (string) filemtime( $file ) : null,
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
}
add_action( 'wp_enqueue_scripts', 'tr_script' );

/**
 * La stella, disegnata una volta sola: i pattern la richiamano con <use href="#s">.
 */
function tr_stella(): void {
	if ( ! is_front_page() ) {
		return;
	}
	echo '<svg width="0" height="0" style="position:absolute" aria-hidden="true"><symbol id="s" viewBox="0 0 24 24"><path d="M12 1.6l3.1 6.7 7.3.9-5.4 5 1.4 7.2L12 17.8l-6.4 3.6L7 14.2l-5.4-5 7.3-.9z"/></symbol></svg>' . "\n";
}
add_action( 'wp_body_open', 'tr_stella' );
