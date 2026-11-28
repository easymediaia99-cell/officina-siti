<?php
/**
 * Dati dell'attività: opzione `officina_attivita`.
 *
 * Si imposta da WP-CLI con
 *   wp option update officina_attivita '<json>' --format=json
 * oppure da Aspetto → Dati dell'attività. I nomi delle chiavi seguono il modulo brief
 * (vedi LEGGIMI.md del tema base). Da qui escono contatti, dati strutturati, Tag Manager,
 * piè di pagina e pagine legali.
 *
 * @package officina-base
 */

defined( 'ABSPATH' ) || exit;

/**
 * Giorni della settimana con le chiavi del brief.
 *
 * @return array<string, array{0:string,1:string}> chiave => [nome italiano, nome schema.org]
 */
function officina_giorni(): array {
	return array(
		'lun' => array( 'Lunedì', 'Monday' ),
		'mar' => array( 'Martedì', 'Tuesday' ),
		'mer' => array( 'Mercoledì', 'Wednesday' ),
		'gio' => array( 'Giovedì', 'Thursday' ),
		'ven' => array( 'Venerdì', 'Friday' ),
		'sab' => array( 'Sabato', 'Saturday' ),
		'dom' => array( 'Domenica', 'Sunday' ),
	);
}

/**
 * Tutti i dati dell'attività.
 *
 * @return array<string, mixed>
 */
function officina_attivita(): array {
	$valore = get_option( 'officina_attivita', array() );
	if ( is_string( $valore ) ) {
		$decodificato = json_decode( $valore, true );
		$valore       = is_array( $decodificato ) ? $decodificato : array();
	}
	return is_array( $valore ) ? $valore : array();
}

/**
 * Un dato, con il percorso a punti: `telefono`, `indirizzo.citta`, `legale.piva`.
 *
 * @param string $chiave      Percorso del dato.
 * @param mixed  $predefinito Valore se il dato manca o è vuoto.
 * @return mixed
 */
function officina_dato( string $chiave, $predefinito = '' ) {
	$valore = officina_attivita();
	foreach ( explode( '.', $chiave ) as $parte ) {
		if ( ! is_array( $valore ) || ! array_key_exists( $parte, $valore ) ) {
			return $predefinito;
		}
		$valore = $valore[ $parte ];
	}
	if ( null === $valore || '' === $valore || array() === $valore ) {
		return $predefinito;
	}
	return $valore;
}

/**
 * Numero in formato internazionale per i link: "035 123 4567" → "+390351234567".
 * I numeri senza prefisso sono considerati italiani.
 */
function officina_numero_internazionale( string $numero ): string {
	$n = (string) preg_replace( '/[^\d+]/', '', $numero );
	if ( '' === $n ) {
		return '';
	}
	if ( str_starts_with( $n, '00' ) ) {
		$n = '+' . substr( $n, 2 );
	}
	if ( ! str_starts_with( $n, '+' ) ) {
		$n = '+39' . $n;
	}
	return $n;
}

function officina_link_telefono(): string {
	$n = officina_numero_internazionale( (string) officina_dato( 'telefono' ) );
	return '' === $n ? '' : 'tel:' . $n;
}

/**
 * Link WhatsApp (wa.me). Con un testo, il messaggio arriva già scritto.
 */
function officina_link_whatsapp( string $testo = '' ): string {
	$n = officina_numero_internazionale( (string) officina_dato( 'whatsapp' ) );
	if ( '' === $n ) {
		return '';
	}
	$link = 'https://wa.me/' . ltrim( $n, '+' );
	return '' === $testo ? $link : $link . '?text=' . rawurlencode( $testo );
}

function officina_link_email(): string {
	$email = sanitize_email( (string) officina_dato( 'email' ) );
	return '' === $email ? '' : 'mailto:' . $email;
}

/**
 * Indirizzo in parti. Accetta anche una stringa unica (finisce tutta in `via`).
 *
 * @return array{via:string,cap:string,citta:string,provincia:string,paese:string}
 */
function officina_indirizzo_parti(): array {
	$vuoto     = array(
		'via'       => '',
		'cap'       => '',
		'citta'     => '',
		'provincia' => '',
		'paese'     => 'IT',
	);
	$indirizzo = officina_dato( 'indirizzo', array() );
	if ( is_string( $indirizzo ) ) {
		$vuoto['via'] = $indirizzo;
		return $vuoto;
	}
	$parti = array_map( 'strval', array_intersect_key( (array) $indirizzo, $vuoto ) );
	return array_merge( $vuoto, array_filter( $parti, 'strlen' ) );
}

/**
 * Indirizzo su una riga: "Via Roma 12, 24121 Bergamo (BG)".
 */
function officina_indirizzo_riga(): string {
	$p     = officina_indirizzo_parti();
	$luogo = trim( $p['cap'] . ' ' . $p['citta'] );
	if ( '' !== $p['provincia'] ) {
		$luogo .= ' (' . $p['provincia'] . ')';
	}
	return implode( ', ', array_filter( array( trim( $p['via'] ), trim( $luogo ) ), 'strlen' ) );
}

/**
 * Link a Google Maps per l'indirizzo (apre l'app sul telefono). Vuoto se manca l'indirizzo.
 */
function officina_link_mappa(): string {
	$riga = officina_indirizzo_riga();
	if ( '' === $riga ) {
		return '';
	}
	$cerca = trim( (string) officina_dato( 'nome' ) . ', ' . $riga, ', ' );
	return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $cerca );
}

/**
 * Orari normalizzati: per ogni giorno le fasce [apre, chiude]; giorno chiuso = [].
 * Accetta la forma del brief ({stato, dalle1, alle1, dalle2, alle2}) o una stringa
 * ("09:00-13:00, 15:00-19:00", "chiuso"). Senza orari restituisce [].
 *
 * @return array<string, array<int, array{0:string,1:string}>>
 */
function officina_orari(): array {
	$orari = officina_dato( 'orari', array() );
	if ( ! is_array( $orari ) || array() === $orari ) {
		return array();
	}
	$risultato = array();
	foreach ( array_keys( officina_giorni() ) as $giorno ) {
		$valore = $orari[ $giorno ] ?? null;
		$fasce  = array();
		if ( is_array( $valore ) ) {
			if ( 'chiuso' !== ( $valore['stato'] ?? 'aperto' ) ) {
				foreach ( array( 1, 2 ) as $n ) {
					$da = officina_ora( (string) ( $valore[ 'dalle' . $n ] ?? '' ) );
					$a  = officina_ora( (string) ( $valore[ 'alle' . $n ] ?? '' ) );
					if ( '' !== $da && '' !== $a ) {
						$fasce[] = array( $da, $a );
					}
				}
			}
		} elseif ( is_string( $valore ) && preg_match_all( '/(\d{1,2}[:.]\d{2})\s*[-–]\s*(\d{1,2}[:.]\d{2})/u', $valore, $m, PREG_SET_ORDER ) ) {
			foreach ( $m as $fascia ) {
				$fasce[] = array( officina_ora( $fascia[1] ), officina_ora( $fascia[2] ) );
			}
		}
		$risultato[ $giorno ] = $fasce;
	}
	return $risultato;
}

/**
 * "9.00" o "9:00" → "09:00". Stringa vuota se non è un'ora.
 */
function officina_ora( string $ora ): string {
	if ( ! preg_match( '/^(\d{1,2})[:.](\d{2})$/', trim( $ora ), $m ) || (int) $m[1] > 24 || (int) $m[2] > 59 ) {
		return '';
	}
	return sprintf( '%02d:%02d', (int) $m[1], (int) $m[2] );
}

/**
 * Pulizia dei dati prima del salvataggio (vale per WP-CLI e per la pagina delle impostazioni).
 *
 * @param mixed $valore Valore in arrivo.
 * @return array<string, mixed>
 */
function officina_pulisci_attivita( $valore ): array {
	if ( is_string( $valore ) ) {
		$decodificato = json_decode( $valore, true );
		$valore       = is_array( $decodificato ) ? $decodificato : array();
	}
	if ( ! is_array( $valore ) ) {
		return array();
	}

	// Dal modulo delle impostazioni: si aggiornano i campi del modulo, le altre chiavi restano.
	if ( ! empty( $valore['_modulo'] ) ) {
		unset( $valore['_modulo'] );
		$valore = officina_unisci_da_modulo( officina_attivita(), $valore );
	}

	return officina_pulisci_ricorsivo( $valore, '' );
}

/**
 * @param array<int|string, mixed> $dati     Dati.
 * @param string                   $percorso Percorso a punti fin qui.
 * @return array<int|string, mixed>
 */
function officina_pulisci_ricorsivo( array $dati, string $percorso ): array {
	$pulito = array();
	foreach ( $dati as $chiave => $v ) {
		$chiave = is_int( $chiave ) ? $chiave : (string) preg_replace( '/[^a-z0-9_]/', '', strtolower( (string) $chiave ) );
		if ( '' === $chiave ) {
			continue;
		}
		$p = '' === $percorso ? (string) $chiave : $percorso . '.' . $chiave;
		if ( is_array( $v ) ) {
			$v = officina_pulisci_ricorsivo( $v, $p );
			if ( array() !== $v ) {
				$pulito[ $chiave ] = $v;
			}
			continue;
		}
		if ( is_bool( $v ) || is_int( $v ) || is_float( $v ) ) {
			$pulito[ $chiave ] = $v;
			continue;
		}
		$v = trim( (string) $v );
		if ( in_array( $p, array( 'email', 'legale.email_privacy', 'legale.pec' ), true ) ) {
			$v = sanitize_email( $v );
		} elseif ( 'gtm_id' === $p ) {
			$v = strtoupper( sanitize_text_field( $v ) ); // si controlla quando si usa: officina_gtm_id().
		} elseif ( in_array( $p, array( 'link_google', 'immagine' ), true ) || str_starts_with( $p, 'social.' ) ) {
			$v = esc_url_raw( $v );
		} elseif ( in_array( $p, array( 'descrizione', 'note_orari' ), true ) ) {
			$v = sanitize_textarea_field( $v );
		} else {
			$v = sanitize_text_field( $v );
		}
		if ( '' !== $v ) {
			$pulito[ $chiave ] = $v;
		}
	}
	return $pulito;
}

/**
 * Unisce i campi del modulo delle impostazioni ai dati salvati: i campi gestiti dal modulo
 * prendono il valore nuovo (anche vuoto), le chiavi che il modulo non conosce restano.
 *
 * @param array<string, mixed> $vecchio Dati salvati.
 * @param array<string, mixed> $nuovo   Dati dal modulo.
 * @return array<string, mixed>
 */
function officina_unisci_da_modulo( array $vecchio, array $nuovo ): array {
	foreach ( officina_campi_gestiti() as $percorso ) {
		$parti   = explode( '.', $percorso );
		$valore  = $nuovo;
		$trovato = true;
		foreach ( $parti as $parte ) {
			if ( ! is_array( $valore ) || ! array_key_exists( $parte, $valore ) ) {
				$trovato = false;
				break;
			}
			$valore = $valore[ $parte ];
		}
		$rif = &$vecchio;
		foreach ( array_slice( $parti, 0, -1 ) as $parte ) {
			if ( ! isset( $rif[ $parte ] ) || ! is_array( $rif[ $parte ] ) ) {
				$rif[ $parte ] = array();
			}
			$rif = &$rif[ $parte ];
		}
		$ultima = end( $parti );
		if ( $trovato ) {
			$rif[ $ultima ] = $valore;
		} else {
			unset( $rif[ $ultima ] );
		}
		unset( $rif );
	}
	return $vecchio;
}

/**
 * Registra l'opzione con la sua pulizia: vale anche per `wp option update`.
 */
function officina_registra_opzioni(): void {
	register_setting(
		'officina',
		'officina_attivita',
		array(
			'type'              => 'object',
			'default'           => array(),
			'sanitize_callback' => 'officina_pulisci_attivita',
			'show_in_rest'      => false,
		)
	);
}
add_action( 'init', 'officina_registra_opzioni' );
