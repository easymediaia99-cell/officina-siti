<?php
/**
 * Modulo di contatto: Contact Form 7 + Flamingo (le richieste restano anche nel sito).
 *
 * - `wp officina modulo` crea il modulo standard «Richiesta dal sito» e ne salva l'ID in
 *   `officina_modulo_id`; lo shortcode [officina_modulo] lo stampa (pattern «Contatti»).
 * - Le richieste arrivano all'email dell'attività (officina_attivita.email) con il tag
 *   speciale [_officina_email]; se manca, all'email dell'amministratore.
 * - Script e stili di Contact Form 7 si caricano solo nelle pagine con un modulo.
 * - Campo nascosto contro lo spam automatico.
 * - Evento dataLayer `modulo_inviato` (assets/js/officina.js) con `id_modulo` e `nome_modulo`:
 *   il nome arriva dall'attributo data-nome-modulo del form.
 *
 * @package officina-base
 */

defined( 'ABSPATH' ) || exit;

$GLOBALS['officina_modulo_presente'] = false;

/**
 * Contact Form 7 carica script e stili solo se nella pagina c'è un modulo.
 */
function officina_cf7_serve(): bool {
	return ! empty( $GLOBALS['officina_modulo_presente'] );
}
add_filter( 'wpcf7_load_js', 'officina_cf7_serve' );
add_filter( 'wpcf7_load_css', 'officina_cf7_serve' );

/**
 * Quando un modulo viene stampato: segna la pagina; se la testata è già uscita, carica subito.
 */
function officina_cf7_modulo_stampato(): void {
	$GLOBALS['officina_modulo_presente'] = true;
	if ( did_action( 'wp_enqueue_scripts' ) ) {
		if ( function_exists( 'wpcf7_enqueue_scripts' ) ) {
			wpcf7_enqueue_scripts();
		}
		if ( function_exists( 'wpcf7_enqueue_styles' ) ) {
			wpcf7_enqueue_styles();
		}
	}
}
add_action( 'wpcf7_contact_form', 'officina_cf7_modulo_stampato' );

/**
 * Il foglio di stile di Contact Form 7 è piccolo: WordPress può scriverlo dentro la pagina
 * (niente file che blocca la prima schermata) se sa dov'è.
 */
function officina_cf7_stile_in_linea(): void {
	if ( defined( 'WPCF7_PLUGIN_DIR' ) && wp_style_is( 'contact-form-7', 'registered' ) ) {
		$file = WPCF7_PLUGIN_DIR . '/includes/css/styles.css';
		if ( file_exists( $file ) ) {
			wp_style_add_data( 'contact-form-7', 'path', $file );
		}
	}
	// Gli script del modulo partono dopo la lettura della pagina (defer): non ritardano la prima schermata.
	foreach ( array( 'swv', 'contact-form-7' ) as $script ) {
		if ( wp_script_is( $script, 'registered' ) ) {
			wp_script_add_data( $script, 'strategy', 'defer' );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'officina_cf7_stile_in_linea', 20 );

/**
 * Nome del modulo sul form, per l'evento modulo_inviato.
 *
 * @param array<string, string> $attributi Attributi del form.
 * @return array<string, string>
 */
function officina_cf7_attributi( $attributi ) {
	$attributi = is_array( $attributi ) ? $attributi : array();
	if ( class_exists( 'WPCF7_ContactForm' ) ) {
		$modulo = WPCF7_ContactForm::get_current();
		if ( $modulo ) {
			$attributi['data-nome-modulo'] = $modulo->title();
		}
	}
	return $attributi;
}
add_filter( 'wpcf7_form_additional_atts', 'officina_cf7_attributi' );

/**
 * Tag speciali per le email: [_officina_email] e [_officina_nome].
 *
 * @param string|null $uscita Valore.
 * @param string      $nome   Nome del tag.
 * @return string|null
 */
function officina_cf7_tag_speciali( $uscita, $nome ) {
	if ( '_officina_email' === $nome ) {
		$email = sanitize_email( (string) officina_dato( 'email' ) );
		return '' !== $email ? $email : (string) get_option( 'admin_email' );
	}
	if ( '_officina_nome' === $nome ) {
		return officina_valore( 'nome' );
	}
	return $uscita;
}
add_filter( 'wpcf7_special_mail_tags', 'officina_cf7_tag_speciali', 10, 2 );

/**
 * Spam automatico: il campo nascosto officina_hp deve restare vuoto.
 *
 * @param bool  $spam        Già segnato come spam.
 * @param mixed $invio       WPCF7_Submission.
 */
function officina_cf7_spam( $spam, $invio = null ) {
	if ( $spam ) {
		return $spam;
	}
	if ( ! empty( $_POST['officina_hp'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- controllo anti spam dentro Contact Form 7.
		if ( is_object( $invio ) && method_exists( $invio, 'add_spam_log' ) ) {
			$invio->add_spam_log(
				array(
					'agent'  => 'officina',
					'reason' => 'Campo nascosto compilato.',
				)
			);
		}
		return true;
	}
	return false;
}
add_filter( 'wpcf7_spam', 'officina_cf7_spam', 10, 2 );

/**
 * Testo del modulo standard.
 */
function officina_modulo_testo(): string {
	$privacy = get_privacy_policy_url();
	if ( '' === $privacy ) {
		$privacy = home_url( '/privacy-policy/' );
	}
	return implode(
		"\n",
		array(
			'<p class="officina-modulo__nota">I campi con * sono obbligatori.</p>',
			'<p><label>Nome e cognome *[text* nome autocomplete:name]</label></p>',
			'<p><label>Email *[email* email autocomplete:email]</label></p>',
			'<p><label>Telefono[tel telefono autocomplete:tel]</label></p>',
			'<p><label>Messaggio *[textarea* messaggio x5]</label></p>',
			'<p class="officina-modulo__privacy">[acceptance privacy] Ho letto l\'<a href="' . esc_url( $privacy ) . '" target="_blank">informativa sulla privacy</a>. * [/acceptance]</p>',
			'<p>[submit "Invia la richiesta"]</p>',
			'<p class="officina-hp" aria-hidden="true"><label>Lascia vuoto questo campo <input type="text" name="officina_hp" value="" tabindex="-1" autocomplete="off"></label></p>',
		)
	);
}

/**
 * Crea (o con $sovrascrivi riscrive) il modulo standard. Restituisce l'ID.
 *
 * @return int|WP_Error
 */
function officina_crea_modulo( bool $sovrascrivi = false ) {
	if ( ! class_exists( 'WPCF7_ContactForm' ) ) {
		return new WP_Error( 'officina_cf7', 'Contact Form 7 non è attivo: wp plugin install contact-form-7 flamingo --activate' );
	}
	$id     = (int) get_option( 'officina_modulo_id' );
	$modulo = $id ? wpcf7_contact_form( $id ) : null;
	if ( $modulo && ! $sovrascrivi ) {
		return $id;
	}
	if ( ! $modulo ) {
		$modulo = WPCF7_ContactForm::get_template(
			array(
				'title'  => 'Richiesta dal sito',
				'locale' => get_locale(),
			)
		);
	}

	$proprieta         = $modulo->get_properties();
	$proprieta['form'] = officina_modulo_testo();
	$proprieta['mail'] = array_merge(
		(array) $proprieta['mail'],
		array(
			'active'             => true,
			'recipient'          => '[_officina_email]',
			'subject'            => '[_site_title]: richiesta da [nome]',
			'additional_headers' => 'Reply-To: [email]',
			'body'               => "Nome: [nome]\nEmail: [email]\nTelefono: [telefono]\n\nMessaggio:\n[messaggio]\n\n-- \nInviato dal modulo di [_site_url]. La richiesta è salvata anche nel sito (Flamingo → Messaggi in arrivo).",
			'use_html'           => false,
			'exclude_blank'      => true,
		)
	);
	// Messaggi di conferma ed errore nella lingua del sito. CF7 li salva nel modulo quando lo crea:
	// se allora la traduzione italiana del plugin mancava, restavano in inglese anche dopo.
	// Qui si riscrivono a ogni creazione e con --sovrascrivi (serve la traduzione: wp language plugin install contact-form-7 it_IT).
	if ( function_exists( 'wpcf7_messages' ) ) {
		$cambiata = switch_to_locale( get_locale() );
		if ( function_exists( 'wpcf7_load_textdomain' ) ) {
			wpcf7_load_textdomain( get_locale() );
		}
		$messaggi = array();
		foreach ( wpcf7_messages() as $chiave => $voce ) {
			$messaggi[ $chiave ] = $voce['default'];
		}
		$proprieta['messages'] = array_merge( (array) ( $proprieta['messages'] ?? array() ), $messaggi );
		if ( $cambiata ) {
			restore_previous_locale();
		}
	}
	$proprieta['mail_2']['active']       = false;
	$proprieta['additional_settings']    = implode(
		"\n",
		array(
			'acceptance_as_validation: on',
			'flamingo_email: "[email]"',
			'flamingo_name: "[nome]"',
			'flamingo_subject: "Richiesta da [nome]"',
		)
	);

	$modulo->set_properties( $proprieta );
	$modulo->set_title( 'Richiesta dal sito' );
	$nuovo_id = (int) $modulo->save();
	if ( ! $nuovo_id ) {
		return new WP_Error( 'officina_cf7', 'Contact Form 7 non ha salvato il modulo.' );
	}
	update_option( 'officina_modulo_id', $nuovo_id, false );
	return $nuovo_id;
}

/**
 * [officina_modulo] Il modulo standard. A chi è collegato dice come crearlo se manca.
 */
function officina_shortcode_modulo(): string {
	$id = (int) get_option( 'officina_modulo_id' );
	if ( ! $id || ! function_exists( 'wpcf7_contact_form' ) || ! wpcf7_contact_form( $id ) ) {
		return current_user_can( 'edit_posts' )
			? '<p class="officina-avviso">Il modulo non c\'è ancora: lancia <code>wp officina modulo</code>.</p>'
			: '';
	}
	$GLOBALS['officina_modulo_presente'] = true;
	return do_shortcode( sprintf( '[contact-form-7 id="%d" html_class="officina-modulo"]', $id ) );
}
add_shortcode( 'officina_modulo', 'officina_shortcode_modulo' );
