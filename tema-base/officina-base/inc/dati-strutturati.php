<?php
/**
 * Dati strutturati dell'attività (JSON-LD LocalBusiness) sulla pagina iniziale.
 *
 * Solo dati veri presi da officina_attivita: niente recensioni né valutazioni (Google
 * non mostra le stelle per le recensioni pubblicate dall'attività stessa).
 * Con Yoast attivo il nodo entra nel grafo di Yoast, così c'è un solo blocco JSON-LD.
 *
 * @package officina-base
 */

defined( 'ABSPATH' ) || exit;

/**
 * Nodo LocalBusiness. Vuoto se manca il nome.
 *
 * @return array<string, mixed>
 */
function officina_dati_strutturati(): array {
	$nome = (string) officina_dato( 'nome' );
	if ( '' === $nome ) {
		return array();
	}

	$tipo = (string) officina_dato( 'tipo', 'LocalBusiness' );
	$dati = array(
		'@context' => 'https://schema.org',
		'@type'    => preg_match( '/^[A-Z][A-Za-z]+$/', $tipo ) ? $tipo : 'LocalBusiness',
		'@id'      => home_url( '/#attivita' ),
		'name'     => $nome,
		'url'      => home_url( '/' ),
	);

	$descrizione = (string) officina_dato( 'descrizione' );
	if ( '' !== $descrizione ) {
		$dati['description'] = $descrizione;
	}

	$telefono = officina_numero_internazionale( (string) officina_dato( 'telefono' ) );
	if ( '' !== $telefono ) {
		$dati['telephone'] = $telefono;
	}

	$email = sanitize_email( (string) officina_dato( 'email' ) );
	if ( '' !== $email ) {
		$dati['email'] = $email;
	}

	$logo_id = (int) get_theme_mod( 'custom_logo' );
	$logo    = $logo_id ? (string) wp_get_attachment_image_url( $logo_id, 'full' ) : '';
	$foto    = (string) officina_dato( 'immagine', $logo );
	if ( '' === $foto && has_post_thumbnail( (int) get_option( 'page_on_front' ) ) ) {
		$foto = (string) get_the_post_thumbnail_url( (int) get_option( 'page_on_front' ), 'full' );
	}
	if ( '' !== $foto ) {
		$dati['image'] = $foto;
	}
	if ( '' !== $logo ) {
		$dati['logo'] = $logo;
	}

	$p = officina_indirizzo_parti();
	if ( '' !== $p['via'] || '' !== $p['citta'] ) {
		$dati['address'] = array_filter(
			array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => $p['via'],
				'postalCode'      => $p['cap'],
				'addressLocality' => $p['citta'],
				'addressRegion'   => $p['provincia'],
				'addressCountry'  => $p['paese'],
			),
			'strlen'
		);
	}

	$lat = (string) officina_dato( 'coordinate.lat' );
	$lng = (string) officina_dato( 'coordinate.lng' );
	if ( is_numeric( $lat ) && is_numeric( $lng ) ) {
		$dati['geo'] = array(
			'@type'     => 'GeoCoordinates',
			'latitude'  => (float) $lat,
			'longitude' => (float) $lng,
		);
	}

	$zona = (string) officina_dato( 'zona_servita' );
	if ( '' !== $zona ) {
		$dati['areaServed'] = $zona;
	}

	$prezzi = (string) officina_dato( 'prezzi' );
	if ( '' !== $prezzi ) {
		$dati['priceRange'] = $prezzi;
	}

	$orari = officina_orari_schema();
	if ( array() !== $orari ) {
		$dati['openingHoursSpecification'] = $orari;
	}

	$profili = array_values(
		array_filter(
			array_merge(
				array( (string) officina_dato( 'link_google' ) ),
				array_map( 'strval', (array) officina_dato( 'social', array() ) )
			),
			static fn( string $u ): bool => (bool) wp_http_validate_url( $u )
		)
	);
	if ( array() !== $profili ) {
		$dati['sameAs'] = $profili;
	}

	$piva = (string) officina_dato( 'legale.piva' );
	if ( '' !== $piva ) {
		$dati['vatID'] = $piva;
	}

	/**
	 * Il tema figlio può aggiungere o correggere dati (es. menu, servizi offerti).
	 *
	 * @param array<string, mixed> $dati Nodo LocalBusiness.
	 */
	return (array) apply_filters( 'officina_dati_strutturati', $dati );
}

/**
 * Orari per schema.org: i giorni con le stesse fasce sono raggruppati.
 *
 * @return array<int, array<string, mixed>>
 */
function officina_orari_schema(): array {
	$gruppi = array();
	foreach ( officina_orari() as $giorno => $fasce ) {
		foreach ( $fasce as $fascia ) {
			$chiave = $fascia[0] . '-' . $fascia[1];
			if ( ! isset( $gruppi[ $chiave ] ) ) {
				$gruppi[ $chiave ] = array(
					'@type'     => 'OpeningHoursSpecification',
					'dayOfWeek' => array(),
					'opens'     => $fascia[0],
					'closes'    => '24:00' === $fascia[1] ? '23:59' : $fascia[1],
				);
			}
			$gruppi[ $chiave ]['dayOfWeek'][] = officina_giorni()[ $giorno ][1];
		}
	}
	return array_values( $gruppi );
}

/**
 * Con Yoast: il nodo entra nel grafo di Yoast (un solo JSON-LD nella pagina).
 *
 * @param array<int, array<string, mixed>> $grafo Grafo di Yoast.
 * @return array<int, array<string, mixed>>
 */
function officina_dati_nel_grafo_yoast( $grafo ) {
	if ( ! is_array( $grafo ) || ! is_front_page() ) {
		return $grafo;
	}
	$nodo = officina_dati_strutturati();
	if ( array() !== $nodo ) {
		unset( $nodo['@context'] );
		$grafo[] = $nodo;
	}
	return $grafo;
}
add_filter( 'wpseo_schema_graph', 'officina_dati_nel_grafo_yoast', 20 );

/**
 * Senza Yoast: blocco JSON-LD nella testata della pagina iniziale.
 */
function officina_stampa_dati_strutturati(): void {
	if ( ! is_front_page() || defined( 'WPSEO_VERSION' ) ) {
		return;
	}
	$dati = officina_dati_strutturati();
	if ( array() === $dati ) {
		return;
	}
	$json = wp_json_encode( $dati, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP );
	if ( $json ) {
		echo '<script type="application/ld+json">' . $json . "</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON con JSON_HEX_TAG.
	}
}
add_action( 'wp_head', 'officina_stampa_dati_strutturati', 20 );
