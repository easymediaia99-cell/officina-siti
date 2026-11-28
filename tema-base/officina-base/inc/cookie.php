<?php
/**
 * Banner dei cookie, uguale su tutti i siti.
 *
 * - Compare solo se il sito carica Tag Manager (senza tag non ci sono cookie da chiedere).
 * - «Rifiuta» e «Accetta tutti» hanno lo stesso peso; la × chiude e vale come rifiuto
 *   (linee guida del Garante del 10 giugno 2021).
 * - Due categorie: statistiche (analytics_storage) e marketing (ad_storage, ad_user_data,
 *   ad_personalization). I cookie tecnici non si chiedono.
 * - La scelta vale 6 mesi (cookie `officina_consenso`, valore "versione.statistiche.marketing").
 * - Si riapre da ogni elemento con `data-officina-cookie="apri"` o con il link `#preferenze-cookie`
 *   (shortcode [officina_preferenze_cookie] nel piè di pagina).
 * Il comportamento sta in assets/js/officina.js; l'aspetto in assets/css/officina.css,
 * con i colori del tema (preset di theme.json).
 *
 * @package officina-base
 */

defined( 'ABSPATH' ) || exit;

function officina_banner_attivo(): bool {
	return (bool) apply_filters( 'officina_banner_attivo', officina_tracciamento_attivo() );
}

/**
 * Indirizzo della cookie policy: pagina salvata da `wp officina pagine-legali`, altrimenti /cookie-policy/.
 */
function officina_url_cookie_policy(): string {
	$id = (int) get_option( 'officina_pagina_cookie' );
	if ( $id && 'publish' === get_post_status( $id ) ) {
		return (string) get_permalink( $id );
	}
	return home_url( '/cookie-policy/' );
}

/**
 * Il banner, subito dopo l'apertura del body (primo elemento raggiungibile con la tastiera
 * dopo «Vai al contenuto»). Si vede subito al primo caricamento grazie all'attributo
 * data-consenso che lo script della testata mette su <html>.
 */
function officina_stampa_banner(): void {
	if ( ! officina_banner_attivo() ) {
		return;
	}
	$cookie_policy = officina_url_cookie_policy();
	?>
<section id="officina-cookie" class="officina-cookie" role="dialog" aria-modal="false" aria-labelledby="officina-cookie-titolo" aria-describedby="officina-cookie-testo" data-versione="<?php echo esc_attr( officina_versione_consenso() ); ?>">
	<button type="button" class="officina-cookie__chiudi" data-cookie="chiudi" aria-label="Chiudi e continua senza accettare">&times;</button>
	<p id="officina-cookie-titolo" class="officina-cookie__titolo">Cookie su questo sito</p>
	<p id="officina-cookie-testo" class="officina-cookie__testo">Usiamo cookie tecnici per far funzionare il sito. Con il tuo consenso usiamo anche cookie per le statistiche e per la pubblicità. Puoi cambiare idea quando vuoi da «Preferenze cookie» in fondo alla pagina. <a href="<?php echo esc_url( $cookie_policy ); ?>">Cookie policy</a></p>
	<div class="officina-cookie__scelte" id="officina-cookie-scelte" hidden>
		<label><input type="checkbox" checked disabled> <span><strong>Tecnici</strong>, sempre attivi: servono al funzionamento del sito.</span></label>
		<label><input type="checkbox" name="statistiche"> <span><strong>Statistiche</strong>: ci dicono quante persone visitano il sito e cosa guardano.</span></label>
		<label><input type="checkbox" name="marketing"> <span><strong>Marketing</strong>: misurano le pubblicità e permettono di mostrarti annunci su altri siti.</span></label>
	</div>
	<div class="officina-cookie__pulsanti">
		<button type="button" data-cookie="rifiuta">Rifiuta</button>
		<button type="button" data-cookie="personalizza" aria-expanded="false" aria-controls="officina-cookie-scelte">Personalizza</button>
		<button type="button" data-cookie="salva" hidden>Salva le scelte</button>
		<button type="button" data-cookie="accetta">Accetta tutti</button>
	</div>
</section>
	<?php
}
add_action( 'wp_body_open', 'officina_stampa_banner', 1 );

/**
 * [officina_preferenze_cookie testo="Preferenze cookie"] Pulsante che riapre il banner.
 * Senza banner (sito senza Tag Manager) non stampa niente.
 *
 * @param array<string, string>|string $atts Attributi.
 */
function officina_shortcode_preferenze_cookie( $atts ): string {
	if ( ! officina_banner_attivo() ) {
		return '';
	}
	$a = shortcode_atts( array( 'testo' => 'Preferenze cookie' ), $atts, 'officina_preferenze_cookie' );
	return '<button type="button" class="officina-link-cookie" data-officina-cookie="apri">' . esc_html( $a['testo'] ) . '</button>';
}
add_shortcode( 'officina_preferenze_cookie', 'officina_shortcode_preferenze_cookie' );

/**
 * [officina_come_scegliere] Paragrafo «Come scegliere» della cookie policy, allineato al sito:
 * con il banner spiega le scelte; senza Tag Manager (niente banner) dice che servono solo cookie tecnici.
 * Si aggiorna da solo se più avanti si aggiunge Tag Manager.
 */
function officina_shortcode_come_scegliere(): string {
	// Conta come è fatto il sito (c'è Tag Manager), non la singola richiesta.
	if ( '' !== officina_gtm_id() ) {
		return esc_html__( 'Alla prima visita il banner ti chiede cosa accettare: puoi accettare tutto, rifiutare tutto o scegliere per categoria. Chiudere il banner con la × vale come rifiuto. La tua scelta vale 6 mesi e puoi cambiarla quando vuoi:', 'officina-base' )
			. ' ' . officina_shortcode_preferenze_cookie( array( 'testo' => __( 'cambia le preferenze sui cookie', 'officina-base' ) ) ) . '.';
	}
	$testo = __( 'Questo sito non usa cookie di statistica né di pubblicità: usa solo cookie tecnici, che non richiedono il consenso, e per questo non ti mostra un banner.', 'officina-base' );
	if ( in_array( 'mappa', array_map( 'strval', (array) officina_dato( 'legale.servizi_esterni', array() ) ), true ) ) {
		$testo .= ' ' . __( 'La mappa di Google si carica solo se premi «Mostra la mappa»: da quel momento Google può usare i suoi cookie.', 'officina-base' );
	}
	return esc_html( $testo );
}
add_shortcode( 'officina_come_scegliere', 'officina_shortcode_come_scegliere' );
