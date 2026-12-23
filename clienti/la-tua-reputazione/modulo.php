<?php
/**
 * Porta i campi di modulo.txt nel modulo standard già creato con `wp officina modulo`.
 * Si lancia sul sito con: wp eval-file ../officina-tmp/modulo.php
 */
$modulo = wpcf7_contact_form( (int) get_option( 'officina_modulo_id' ) );
if ( ! $modulo ) {
	WP_CLI::error( 'Prima: wp officina modulo' );
}
$p                               = $modulo->get_properties();
$p['form']                       = file_get_contents( __DIR__ . '/modulo.txt' );
$p['mail']['subject']            = '[_site_title]: analisi per [attivita]';
$p['mail']['additional_headers'] = '';
$p['mail']['body']               = "Attività: [attivita]\nCittà: [citta]\nNome: [nome]\nTelefono: [telefono]\n\n-- \nInviato dal modulo di [_site_url]. La richiesta è salvata anche nel sito (Flamingo → Messaggi in arrivo).";
$p['additional_settings']        = "acceptance_as_validation: on\nflamingo_name: \"[nome]\"\nflamingo_subject: \"Analisi per [attivita]\"";
$modulo->set_properties( $p );
$modulo->set_title( 'Richiesta di analisi' );
WP_CLI::success( 'Modulo ' . $modulo->save() );
