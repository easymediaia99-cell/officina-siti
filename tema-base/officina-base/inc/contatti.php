<?php
/**
 * Contatti nei blocchi e negli shortcode.
 *
 * Pulsanti, titoli e paragrafi si collegano ai dati con i «block bindings»:
 *   <!-- wp:button {"metadata":{"bindings":{"url":{"source":"officina/attivita","args":{"key":"link_telefono"}}}}} -->
 * Un blocco collegato a un dato vuoto non viene stampato (niente pulsanti WhatsApp senza numero).
 * Per orari, mappa, elenchi e link ci sono gli shortcode qui sotto.
 *
 * @package officina-base
 */

defined( 'ABSPATH' ) || exit;

/**
 * Valore di un dato per i blocchi e gli shortcode.
 * Chiavi: nome, descrizione, telefono, whatsapp, email, indirizzo, zona_servita,
 * link_telefono, link_whatsapp, link_email, link_mappa, link_google; ogni altra chiave
 * semplice di officina_attivita (anche a punti, es. legale.piva).
 */
function officina_valore( string $chiave ): string {
	switch ( $chiave ) {
		case 'nome':
			return (string) officina_dato( 'nome', get_bloginfo( 'name' ) );
		case 'indirizzo':
			return officina_indirizzo_riga();
		case 'link_telefono':
			return officina_link_telefono();
		case 'link_whatsapp':
			return officina_link_whatsapp();
		case 'link_email':
			return officina_link_email();
		case 'link_mappa':
			return officina_link_mappa();
		case 'link_google':
			return esc_url_raw( (string) officina_dato( 'link_google' ) );
		case 'legale.sede_legale':
			// Se non è indicata una sede legale diversa, è l'indirizzo dell'attività.
			return (string) officina_dato( 'legale.sede_legale', officina_indirizzo_riga() );
		case 'legale.email_privacy':
			return (string) officina_dato( 'legale.email_privacy', (string) officina_dato( 'email' ) );
	}
	$valore = officina_dato( $chiave );
	return is_scalar( $valore ) ? (string) $valore : '';
}

/**
 * Sorgente dei collegamenti ai dati per i blocchi (WordPress 6.5+).
 */
function officina_registra_collegamenti(): void {
	if ( ! function_exists( 'register_block_bindings_source' ) ) {
		return;
	}
	register_block_bindings_source(
		'officina/attivita',
		array(
			'label'              => 'Dati dell\'attività',
			'get_value_callback' => static function ( array $args ) {
				$chiave = (string) ( $args['key'] ?? '' );
				$valore = officina_valore( $chiave );
				// Gli URL li ripulisce WordPress quando scrive l'attributo; i testi vanno resi sicuri qui.
				return str_starts_with( $chiave, 'link_' ) ? $valore : esc_html( $valore );
			},
		)
	);
}
add_action( 'init', 'officina_registra_collegamenti' );

/**
 * Un blocco collegato a un dato vuoto non si stampa.
 *
 * @param string               $html  HTML del blocco.
 * @param array<string, mixed> $block Blocco.
 */
function officina_nascondi_blocchi_vuoti( string $html, array $block ): string {
	$collegamenti = $block['attrs']['metadata']['bindings'] ?? null;
	if ( ! is_array( $collegamenti ) ) {
		return $html;
	}
	foreach ( $collegamenti as $collegamento ) {
		if ( 'officina/attivita' === ( $collegamento['source'] ?? '' ) && '' === officina_valore( (string) ( $collegamento['args']['key'] ?? '' ) ) ) {
			return '';
		}
	}
	return $html;
}
add_filter( 'render_block', 'officina_nascondi_blocchi_vuoti', 20, 2 );

/**
 * Attributo HTML `data-posizione` se lo shortcode lo chiede (per gli eventi).
 */
function officina_attr_posizione( string $posizione ): string {
	return '' === $posizione ? '' : ' data-posizione="' . esc_attr( sanitize_key( $posizione ) ) . '"';
}

/**
 * [officina_contatto tipo="telefono|whatsapp|email|indirizzo" testo="…" posizione="…"]
 * Un link di contatto. Senza testo mostra il numero, l'email o l'indirizzo.
 *
 * @param array<string, string>|string $atts Attributi.
 */
function officina_shortcode_contatto( $atts ): string {
	$a    = shortcode_atts(
		array(
			'tipo'      => 'telefono',
			'testo'     => '',
			'posizione' => '',
			'classe'    => '',
		),
		$atts,
		'officina_contatto'
	);
	$tipo = sanitize_key( $a['tipo'] );
	$mappa = array(
		'telefono'  => array( officina_link_telefono(), (string) officina_dato( 'telefono' ), '' ),
		'whatsapp'  => array( officina_link_whatsapp(), 'WhatsApp ' . (string) officina_dato( 'whatsapp' ), ' target="_blank" rel="noopener"' ),
		'email'     => array( officina_link_email(), (string) officina_dato( 'email' ), '' ),
		'indirizzo' => array( officina_link_mappa(), officina_indirizzo_riga(), ' target="_blank" rel="noopener"' ),
	);
	if ( ! isset( $mappa[ $tipo ] ) || '' === $mappa[ $tipo ][0] ) {
		return '';
	}
	[ $href, $testo, $extra ] = $mappa[ $tipo ];
	if ( '' !== $a['testo'] ) {
		$testo = $a['testo'];
	}
	$classi = trim( 'officina-contatto officina-contatto--' . $tipo . ' ' . sanitize_html_class( $a['classe'] ) );
	return sprintf(
		'<a class="%s" href="%s"%s%s>%s</a>',
		esc_attr( $classi ),
		esc_url( $href, array( 'tel', 'mailto', 'https', 'http' ) ),
		$extra,
		officina_attr_posizione( $a['posizione'] ),
		esc_html( $testo )
	);
}
add_shortcode( 'officina_contatto', 'officina_shortcode_contatto' );

/**
 * [officina_contatti posizione="…"] Elenco dei contatti presenti: telefono, WhatsApp, email, indirizzo.
 *
 * @param array<string, string>|string $atts Attributi.
 */
function officina_shortcode_contatti( $atts ): string {
	$a      = shortcode_atts( array( 'posizione' => '' ), $atts, 'officina_contatti' );
	$voci   = array(
		'telefono'  => 'Telefono',
		'whatsapp'  => 'WhatsApp',
		'email'     => 'Email',
		'indirizzo' => 'Indirizzo',
	);
	$righe = '';
	foreach ( $voci as $tipo => $etichetta ) {
		$testo = 'whatsapp' === $tipo ? (string) officina_dato( 'whatsapp' ) : '';
		$link  = officina_shortcode_contatto(
			array(
				'tipo'  => $tipo,
				'testo' => $testo,
			)
		);
		if ( '' !== $link ) {
			$righe .= '<li><span class="officina-contatti__etichetta">' . esc_html( $etichetta ) . '</span> ' . $link . '</li>';
		}
	}
	return '' === $righe ? '' : '<ul class="officina-contatti"' . officina_attr_posizione( $a['posizione'] ) . '>' . $righe . '</ul>';
}
add_shortcode( 'officina_contatti', 'officina_shortcode_contatti' );

/**
 * [officina_orari] Tabella degli orari, con la nota «solo su appuntamento» e le note agli orari.
 */
function officina_shortcode_orari(): string {
	$orari = officina_orari();
	$righe = '';
	foreach ( $orari as $giorno => $fasce ) {
		$leggibile = static fn( string $ora ): string => (int) substr( $ora, 0, 2 ) . ':' . substr( $ora, 3, 2 );
		$testo     = array() === $fasce
			? 'Chiuso'
			: implode(
				', ',
				array_map(
					static fn( array $f ): string => $leggibile( $f[0] ) . '–' . $leggibile( $f[1] ),
					$fasce
				)
			);
		$righe    .= sprintf(
			'<tr%s><th scope="row">%s</th><td>%s</td></tr>',
			array() === $fasce ? ' class="is-chiuso"' : '',
			esc_html( officina_giorni()[ $giorno ][0] ),
			esc_html( $testo )
		);
	}
	$note = array();
	if ( officina_dato( 'solo_appuntamento' ) ) {
		$note[] = 'Solo su appuntamento.';
	}
	if ( '' !== (string) officina_dato( 'note_orari' ) ) {
		$note[] = (string) officina_dato( 'note_orari' );
	}
	if ( '' === $righe && array() === $note ) {
		return '';
	}
	$html = '' === $righe ? '' : '<table class="officina-orari"><caption class="screen-reader-text">Orari di apertura</caption><tbody>' . $righe . '</tbody></table>';
	foreach ( $note as $nota ) {
		$html .= '<p class="officina-orari__nota">' . esc_html( $nota ) . '</p>';
	}
	return $html;
}
add_shortcode( 'officina_orari', 'officina_shortcode_orari' );

/**
 * [officina_mappa] Mappa di Google che si carica solo quando la persona la chiede:
 * niente richieste a Google e niente cookie prima del clic. Accanto, il link a Google Maps.
 */
function officina_shortcode_mappa(): string {
	$riga = officina_indirizzo_riga();
	if ( '' === $riga ) {
		return '';
	}
	$lat   = (string) officina_dato( 'coordinate.lat' );
	$lng   = (string) officina_dato( 'coordinate.lng' );
	$cerca = ( '' !== $lat && '' !== $lng ) ? $lat . ',' . $lng : trim( (string) officina_dato( 'nome' ) . ', ' . $riga, ', ' );
	$src   = 'https://www.google.com/maps?q=' . rawurlencode( $cerca ) . '&output=embed';

	return sprintf(
		'<div class="officina-mappa" data-officina-mappa="%1$s" data-titolo="%2$s" data-posizione="mappa">'
		. '<p class="officina-mappa__indirizzo">%3$s</p>'
		. '<p><button type="button" class="wp-element-button officina-mappa__carica">Mostra la mappa</button></p>'
		. '<p class="officina-mappa__nota">La mappa è di Google: se la mostri, Google riceve alcuni dati della tua visita. <a href="%4$s" target="_blank" rel="noopener">Apri in Google Maps</a></p>'
		. '</div>',
		esc_attr( $src ),
		esc_attr( 'Mappa: ' . $riga ),
		esc_html( $riga ),
		esc_url( officina_link_mappa() )
	);
}
add_shortcode( 'officina_mappa', 'officina_shortcode_mappa' );

/**
 * [officina_anno] L'anno in corso, per il piè di pagina.
 */
add_shortcode( 'officina_anno', static fn(): string => esc_html( wp_date( 'Y' ) ) );

/**
 * [officina_link_home testo="pagina iniziale"] Link alla pagina iniziale.
 *
 * @param array<string, string>|string $atts Attributi.
 */
function officina_shortcode_link_home( $atts ): string {
	$a = shortcode_atts( array( 'testo' => 'pagina iniziale' ), $atts, 'officina_link_home' );
	return '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html( $a['testo'] ) . '</a>';
}
add_shortcode( 'officina_link_home', 'officina_shortcode_link_home' );
