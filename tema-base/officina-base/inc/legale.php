<?php
/**
 * Dati legali, elenco dei cookie e pagine «Privacy policy» e «Cookie policy».
 *
 * Le pagine nascono dai pattern officina-base/privacy-policy e officina-base/cookie-policy
 * con `wp officina pagine-legali`. I dati del titolare arrivano da officina_attivita.legale
 * con lo shortcode [officina_dato]: un dato mancante esce come [DA CHIEDERE], che il
 * controllo qualità blocca. Il testo è un modello: la verifica legale resta all'agenzia
 * e al cliente.
 *
 * @package officina-base
 */

defined( 'ABSPATH' ) || exit;

/**
 * [officina_dato chiave="legale.piva" vuoto="…"] Un dato dell'attività come testo.
 * Senza `vuoto`, un dato mancante esce come [DA CHIEDERE].
 *
 * @param array<string, string>|string $atts Attributi.
 */
function officina_shortcode_dato( $atts ): string {
	$atts  = is_array( $atts ) ? $atts : array();
	$a     = shortcode_atts(
		array(
			'chiave' => '',
			'vuoto'  => '[DA CHIEDERE]',
		),
		$atts,
		'officina_dato'
	);
	$valore = officina_valore( sanitize_text_field( $a['chiave'] ) );
	return esc_html( '' === $valore ? $a['vuoto'] : $valore );
}
add_shortcode( 'officina_dato', 'officina_shortcode_dato' );

/**
 * [officina_dati_legali] Riga per il piè di pagina: ragione sociale, sede, P.IVA, REA, PEC.
 * Esce solo con i dati presenti; la P.IVA sul sito è un obbligo per chi ce l'ha.
 */
function officina_shortcode_dati_legali(): string {
	$parti = array();
	$rs    = officina_valore( 'legale.ragione_sociale' );
	$parti[] = '' !== $rs ? $rs : officina_valore( 'nome' );
	$sede  = officina_valore( 'legale.sede_legale' );
	if ( '' !== $sede ) {
		$parti[] = $sede;
	}
	foreach ( array(
		'legale.piva'           => 'P.IVA ',
		'legale.codice_fiscale' => 'C.F. ',
		'legale.rea'            => 'REA ',
		'legale.pec'            => 'PEC ',
	) as $chiave => $etichetta ) {
		$v = officina_valore( $chiave );
		if ( '' !== $v && ! ( 'legale.codice_fiscale' === $chiave && officina_valore( 'legale.piva' ) === $v ) ) {
			$parti[] = $etichetta . $v;
		}
	}
	return esc_html( implode( ' · ', array_filter( $parti, 'strlen' ) ) );
}
add_shortcode( 'officina_dati_legali', 'officina_shortcode_dati_legali' );

/**
 * [officina_link_legali] Link a privacy e cookie policy, più «Preferenze cookie» se c'è il banner.
 */
function officina_shortcode_link_legali(): string {
	$link    = array();
	$privacy = get_privacy_policy_url();
	if ( '' !== $privacy ) {
		$link[] = '<a href="' . esc_url( $privacy ) . '">Privacy policy</a>';
	}
	$cookie_id = (int) get_option( 'officina_pagina_cookie' );
	if ( $cookie_id && 'publish' === get_post_status( $cookie_id ) ) {
		$link[] = '<a href="' . esc_url( (string) get_permalink( $cookie_id ) ) . '">Cookie policy</a>';
	}
	$preferenze = officina_shortcode_preferenze_cookie( array() );
	if ( '' !== $preferenze ) {
		$link[] = $preferenze;
	}
	return '<span class="officina-link-legali">' . implode( '<span aria-hidden="true"> · </span>', $link ) . '</span>';
}
add_shortcode( 'officina_link_legali', 'officina_shortcode_link_legali' );

/**
 * [officina_data_aggiornamento] Data dell'ultima modifica della pagina.
 */
add_shortcode(
	'officina_data_aggiornamento',
	static fn(): string => esc_html( (string) get_the_modified_date( 'j F Y' ) )
);

/**
 * Cookie e servizi del sito, ricavati dalle impostazioni: Tag Manager (statistiche GA4),
 * pubblicità indicate in legale.pubblicita (google, meta), servizi in legale.servizi_esterni
 * (mappa, video). Serve alla cookie policy, così resta allineata a quello che il sito usa.
 *
 * @return array<int, array{nome:string,fornitore:string,scopo:string,durata:string,categoria:string}>
 */
function officina_elenco_cookie(): array {
	$elenco = array(
		array(
			'nome'      => 'officina_consenso',
			'fornitore' => 'questo sito',
			'scopo'     => 'ricorda le tue scelte sui cookie',
			'durata'    => '6 mesi',
			'categoria' => 'Tecnico',
		),
		array(
			'nome'      => 'wordpress_*, wp-settings-*',
			'fornitore' => 'questo sito',
			'scopo'     => 'accesso all\'area riservata, solo per chi gestisce il sito',
			'durata'    => 'sessione o fino a 1 anno',
			'categoria' => 'Tecnico',
		),
	);
	if ( '' === officina_gtm_id() ) {
		return $elenco;
	}
	$elenco[] = array(
		'nome'      => '_ga, _ga_*',
		'fornitore' => 'Google Analytics (Google Ireland Ltd)',
		'scopo'     => 'statistiche sulle visite, in forma aggregata',
		'durata'    => '2 anni',
		'categoria' => 'Statistiche, con il tuo consenso',
	);
	$pubblicita = array_map( 'strval', (array) officina_dato( 'legale.pubblicita', array() ) );
	if ( in_array( 'google', $pubblicita, true ) ) {
		$elenco[] = array(
			'nome'      => '_gcl_au',
			'fornitore' => 'Google Ads (Google Ireland Ltd)',
			'scopo'     => 'misura i risultati degli annunci',
			'durata'    => '90 giorni',
			'categoria' => 'Marketing, con il tuo consenso',
		);
	}
	if ( in_array( 'meta', $pubblicita, true ) ) {
		$elenco[] = array(
			'nome'      => '_fbp, _fbc',
			'fornitore' => 'Meta (Meta Platforms Ireland Ltd)',
			'scopo'     => 'misura gli annunci su Facebook e Instagram e permette di mostrarli',
			'durata'    => '90 giorni',
			'categoria' => 'Marketing, con il tuo consenso',
		);
	}
	return $elenco;
}

/**
 * [officina_elenco_cookie] Tabella dei cookie per la cookie policy.
 */
function officina_shortcode_elenco_cookie(): string {
	$righe = '';
	foreach ( officina_elenco_cookie() as $c ) {
		$righe .= '<tr><td><code>' . esc_html( $c['nome'] ) . '</code></td><td>' . esc_html( $c['fornitore'] ) . '</td><td>' . esc_html( $c['scopo'] ) . '</td><td>' . esc_html( $c['durata'] ) . '</td><td>' . esc_html( $c['categoria'] ) . '</td></tr>';
	}
	$servizi = array_map( 'strval', (array) officina_dato( 'legale.servizi_esterni', array() ) );
	$note    = '';
	if ( in_array( 'mappa', $servizi, true ) || '' !== officina_indirizzo_riga() ) {
		$note .= '<p>La mappa di Google si carica solo se premi «Mostra la mappa»: da quel momento valgono le regole di Google (<a href="https://policies.google.com/privacy" target="_blank" rel="noopener">privacy di Google</a>).</p>';
	}
	if ( in_array( 'video', $servizi, true ) ) {
		$note .= '<p>I video di YouTube o Vimeo si caricano solo quando li avvii e usano i cookie del loro fornitore.</p>';
	}
	if ( '' !== officina_link_whatsapp() ) {
		$note .= '<p>Il pulsante WhatsApp è un semplice collegamento: nessun dato passa a WhatsApp finché non lo apri.</p>';
	}
	return '<figure class="wp-block-table officina-tabella-cookie"><table><thead><tr><th scope="col">Cookie</th><th scope="col">Di chi è</th><th scope="col">A cosa serve</th><th scope="col">Durata</th><th scope="col">Tipo</th></tr></thead><tbody>'
		. $righe . '</tbody></table></figure>' . $note;
}
add_shortcode( 'officina_elenco_cookie', 'officina_shortcode_elenco_cookie' );

/**
 * Contenuto di un pattern del tema (per creare le pagine da WP-CLI).
 */
function officina_contenuto_pattern( string $slug ): string {
	$pattern = WP_Block_Patterns_Registry::get_instance()->get_registered( $slug );
	return is_array( $pattern ) ? (string) $pattern['content'] : '';
}

/**
 * Crea le pagine «Privacy policy» e «Cookie policy» dai pattern, se non ci sono.
 * Con $sovrascrivi riscrive il testo di pagine già esistenti.
 *
 * @return array<string, array{id:int,azione:string}>
 */
function officina_crea_pagine_legali( bool $sovrascrivi = false ): array {
	$pagine = array(
		'privacy' => array( 'Privacy policy', 'privacy-policy', 'officina-base/privacy-policy', (int) get_option( 'wp_page_for_privacy_policy' ) ),
		'cookie'  => array( 'Cookie policy', 'cookie-policy', 'officina-base/cookie-policy', (int) get_option( 'officina_pagina_cookie' ) ),
	);
	$esito  = array();
	foreach ( $pagine as $tipo => [ $titolo, $slug, $pattern, $id ] ) {
		$post = $id ? get_post( $id ) : null;
		if ( ! $post || 'trash' === $post->post_status ) {
			$post = get_page_by_path( $slug );
		}
		$contenuto = officina_contenuto_pattern( $pattern );
		// La bozza «Privacy Policy» che WordPress crea all'installazione non conta: si riscrive.
		if ( $post && ! $sovrascrivi && 'publish' === $post->post_status ) {
			$esito[ $tipo ] = array(
				'id'     => (int) $post->ID,
				'azione' => 'già presente',
			);
		} else {
			$dati = array(
				'post_title'   => $titolo,
				'post_name'    => $slug,
				'post_content' => $contenuto,
				'post_status'  => 'publish',
				'post_type'    => 'page',
			);
			if ( $post ) {
				$dati['ID'] = $post->ID;
			}
			$nuovo_id       = (int) wp_insert_post( wp_slash( $dati ) );
			$esito[ $tipo ] = array(
				'id'     => $nuovo_id,
				'azione' => $post ? 'riscritta' : 'creata',
			);
		}
		if ( 'privacy' === $tipo ) {
			update_option( 'wp_page_for_privacy_policy', $esito[ $tipo ]['id'] );
		} else {
			update_option( 'officina_pagina_cookie', $esito[ $tipo ]['id'], false );
		}
	}
	return $esito;
}
