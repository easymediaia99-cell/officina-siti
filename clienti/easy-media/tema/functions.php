<?php
/**
 * Tema figlio di un cliente. Il tema padre officina-base fa già tutto: contatti, modulo,
 * eventi, cookie, copertura, dati per Google. Qui va solo codice che serve a questo cliente,
 * di solito niente: l'aspetto sta in theme.json e in assets/css/cliente.css (che il padre
 * carica da solo se c'è).
 *
 * @package easy-media
 */

defined( 'ABSPATH' ) || exit;

/**
 * Stile «Stella» per elenchi e separatori: la stella del logo come segno (CSS in assets/css/cliente.css).
 */
add_action(
	'init',
	function () {
		foreach ( array( 'core/list', 'core/separator' ) as $blocco ) {
			register_block_style( $blocco, array( 'name' => 'stella', 'label' => 'Stella' ) );
		}
	}
);
