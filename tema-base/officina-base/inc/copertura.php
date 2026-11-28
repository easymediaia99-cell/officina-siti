<?php
/**
 * Copertura «presto online».
 *
 * Con la copertura accesa:
 * - chi visita il sito vede la pagina «presto online» (parte `presto-online`: nome, telefono,
 *   indirizzo, WhatsApp, email), senza Tag Manager e senza banner;
 * - il sito vero lo vedono chi ha aperto il link di anteprima (cookie di 30 giorni) e chi
 *   è collegato a WordPress con un ruolo da redattore in su;
 * - tutte le pagine hanno `noindex` (meta e intestazione X-Robots-Tag), l'opzione
 *   «scoraggia i motori di ricerca» è attiva e le intestazioni tengono le pagine fuori dalla
 *   cache (SiteGround: `Cache-Control: no-cache`, controllo con `x-proxy-cache: BYPASS`).
 * Si accende e si spegne con `wp officina copertura accendi|spegni|stato`.
 *
 * @package officina-base
 */

defined( 'ABSPATH' ) || exit;

const OFFICINA_COOKIE_ANTEPRIMA = 'officina_anteprima';

/**
 * @return array{attiva:bool,codice:string,dal:int}
 */
function officina_copertura(): array {
	$c = get_option( 'officina_copertura', array() );
	$c = is_array( $c ) ? $c : array();
	return array(
		'attiva' => ! empty( $c['attiva'] ),
		'codice' => (string) ( $c['codice'] ?? '' ),
		'dal'    => (int) ( $c['dal'] ?? 0 ),
	);
}

function officina_copertura_attiva(): bool {
	return officina_copertura()['attiva'];
}

/**
 * Codice del link di anteprima; con $nuovo se ne crea uno nuovo e i vecchi link smettono di valere.
 */
function officina_codice_anteprima( bool $nuovo = false ): string {
	$c = officina_copertura();
	if ( $nuovo || '' === $c['codice'] ) {
		$c['codice'] = strtolower( wp_generate_password( 16, false, false ) );
		update_option( 'officina_copertura', $c, true );
	}
	return $c['codice'];
}

function officina_link_anteprima( bool $nuovo = false ): string {
	return add_query_arg( 'anteprima', officina_codice_anteprima( $nuovo ), home_url( '/' ) );
}

/**
 * Valore del cookie: firma del codice, così il codice non resta scritto nel browser.
 */
function officina_firma_anteprima( string $codice ): string {
	return hash_hmac( 'sha256', 'anteprima|' . $codice, wp_salt( 'auth' ) );
}

function officina_ha_anteprima(): bool {
	$codice = officina_copertura()['codice'];
	if ( '' === $codice || empty( $_COOKIE[ OFFICINA_COOKIE_ANTEPRIMA ] ) ) {
		return false;
	}
	return hash_equals( officina_firma_anteprima( $codice ), (string) wp_unslash( $_COOKIE[ OFFICINA_COOKIE_ANTEPRIMA ] ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- confronto con hash_equals.
}

/**
 * Vero se chi visita vede il sito vero (copertura spenta, link di anteprima o redattore collegato).
 */
function officina_vede_il_sito(): bool {
	return ! officina_copertura_attiva() || officina_ha_anteprima() || current_user_can( 'edit_posts' );
}

/**
 * Vero se a chi visita va mostrata la pagina «presto online».
 */
function officina_copertura_mostra(): bool {
	return officina_copertura_attiva() && ! officina_vede_il_sito();
}

function officina_copertura_accendi(): void {
	$c           = officina_copertura();
	$c['attiva'] = true;
	$c['dal']    = time();
	if ( '' === $c['codice'] ) {
		$c['codice'] = strtolower( wp_generate_password( 16, false, false ) );
	}
	update_option( 'officina_copertura', $c, true );
	update_option( 'blog_public', '0' );
	officina_svuota_cache();
	do_action( 'officina_copertura_cambiata', true );
}

function officina_copertura_spegni(): void {
	$c           = officina_copertura();
	$c['attiva'] = false;
	$c['dal']    = time();
	update_option( 'officina_copertura', $c, true );
	update_option( 'blog_public', '1' );
	officina_svuota_cache();
	do_action( 'officina_copertura_cambiata', false );
}

/**
 * Svuota la cache di SiteGround (plugin Speed Optimizer), se c'è.
 */
function officina_svuota_cache(): bool {
	if ( function_exists( 'sg_cachepress_purge_cache' ) ) {
		sg_cachepress_purge_cache();
		return true;
	}
	return false;
}

/**
 * Intestazioni con la copertura accesa: fuori dalla cache e fuori dai motori di ricerca.
 */
function officina_intestazioni_copertura(): void {
	if ( headers_sent() ) {
		return;
	}
	nocache_headers(); // Cache-Control: no-cache, must-revalidate, max-age=0, no-store, private.
	header( 'X-Robots-Tag: noindex, nofollow', true );
	header( 'Vary: Cookie', false );
	header( 'X-Officina-Copertura: accesa', true );
}

/**
 * Cookie dell'anteprima: tecnico, HttpOnly, solo per questo sito.
 */
function officina_cookie_anteprima( string $valore, int $durata ): void {
	setcookie(
		OFFICINA_COOKIE_ANTEPRIMA,
		$valore,
		array(
			'expires'  => $durata > 0 ? time() + $durata : time() - YEAR_IN_SECONDS,
			'path'     => COOKIEPATH ? COOKIEPATH : '/',
			'domain'   => COOKIE_DOMAIN ? COOKIE_DOMAIN : '',
			'secure'   => is_ssl(),
			'httponly' => true,
			'samesite' => 'Lax',
		)
	);
}

/**
 * Smista le richieste del sito con la copertura accesa.
 */
function officina_copertura_richiesta(): void {
	if ( ! officina_copertura_attiva() ) {
		return;
	}
	officina_intestazioni_copertura();

	if ( isset( $_GET['anteprima'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- link di anteprima, nessuna modifica di dati.
		$chiesto = strtolower( sanitize_text_field( wp_unslash( $_GET['anteprima'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$codice  = officina_copertura()['codice'];
		if ( 'esci' === $chiesto ) {
			officina_cookie_anteprima( '', -1 );
			wp_safe_redirect( home_url( '/' ) );
			exit;
		}
		if ( '' !== $codice && hash_equals( $codice, $chiesto ) ) {
			// Cookie per le pagine successive e sito vero già a questa richiesta, senza redirect:
			// PageSpeed Insights sul link di anteprima misura la pagina e non un rimbalzo.
			// Verso altri siti i browser mandano solo il dominio, quindi il codice non esce.
			$firma = officina_firma_anteprima( $codice );
			officina_cookie_anteprima( $firma, 30 * DAY_IN_SECONDS );
			$_COOKIE[ OFFICINA_COOKIE_ANTEPRIMA ] = $firma;
		}
	}

	if ( is_robots() || is_favicon() || officina_vede_il_sito() ) {
		return;
	}

	officina_mostra_copertura();
	exit;
}
add_action( 'template_redirect', 'officina_copertura_richiesta', 0 );

/**
 * Stampa la pagina «presto online» dalla parte del tema `presto-online`
 * (modificabile in Aspetto → Editor; il tema figlio può avere la sua `parts/presto-online.html`).
 */
function officina_mostra_copertura(): void {
	status_header( 200 );
	add_filter(
		'pre_get_document_title',
		static fn(): string => officina_valore( 'nome' ) . ' · Presto online'
	);
	add_filter(
		'body_class',
		static function ( array $classi ): array {
			// `officina-copertura` sul body è il segno che la guardia (strumenti/sito.sh esterno)
			// cerca nell'HTML: sta qui perché la parte «presto online» si può modificare.
			$classi[] = 'officina-copertura';
			$classi[] = 'officina-pagina-copertura';
			return $classi;
		}
	);
	// Si genera prima della testata, come fanno i modelli a blocchi: così gli stili dei blocchi entrano nella testata.
	$officina_parte = do_blocks( '<!-- wp:template-part {"slug":"presto-online","tagName":"div","className":"officina-copertura-contenitore"} /-->' );
	require get_theme_file_path( 'copertura.php' );
}

/**
 * Noindex anche nei meta, con o senza Yoast.
 *
 * @param array<string, bool|string> $robots Direttive.
 * @return array<string, bool|string>
 */
function officina_robots_copertura( array $robots ): array {
	if ( officina_copertura_attiva() ) {
		unset( $robots['max-image-preview'], $robots['index'], $robots['follow'] );
		$robots['noindex']  = true;
		$robots['nofollow'] = true;
	}
	return $robots;
}
add_filter( 'wp_robots', 'officina_robots_copertura', 99 );
add_filter( 'wpseo_robots', static fn( $s ) => officina_copertura_attiva() ? 'noindex, nofollow' : $s, 99 );
add_filter(
	'wpseo_robots_array',
	static function ( $r ) {
		if ( officina_copertura_attiva() && is_array( $r ) ) {
			$r['index']  = 'noindex';
			$r['follow'] = 'nofollow';
		}
		return $r;
	},
	99
);

// SiteGround Speed Optimizer: chi ha il cookie dell'anteprima non riceve pagine dalla cache.
add_filter(
	'sgo_bypass_cookies',
	static function ( $cookie ) {
		$cookie   = is_array( $cookie ) ? $cookie : array();
		$cookie[] = OFFICINA_COOKIE_ANTEPRIMA;
		return $cookie;
	}
);

/**
 * Con la copertura accesa, i contenuti non escono nemmeno dalle API REST di WordPress
 * per chi non vede il sito. Il modulo (Contact Form 7) continua a funzionare.
 *
 * @param mixed           $risultato Risposta già pronta.
 * @param WP_REST_Server  $server    Server.
 * @param WP_REST_Request $richiesta Richiesta.
 * @return mixed
 */
function officina_rest_copertura( $risultato, $server, $richiesta ) {
	if ( null !== $risultato || ! officina_copertura_attiva() || officina_vede_il_sito() ) {
		return $risultato;
	}
	$rotta = (string) $richiesta->get_route();
	if ( str_starts_with( $rotta, '/wp/v2' ) || '/' === $rotta ) {
		return new WP_Error( 'officina_copertura', 'Il sito non è ancora pubblico.', array( 'status' => 401 ) );
	}
	return $risultato;
}
add_filter( 'rest_pre_dispatch', 'officina_rest_copertura', 10, 3 );

/**
 * Per chi guarda dal link di anteprima: una piccola etichetta con l'uscita.
 */
function officina_etichetta_anteprima(): void {
	if ( ! officina_copertura_attiva() || ! officina_ha_anteprima() || is_user_logged_in() ) {
		return;
	}
	printf(
		'<p class="officina-avviso-anteprima">Anteprima: il sito non è ancora pubblico. <a href="%s">Esci</a></p>',
		esc_url( add_query_arg( 'anteprima', 'esci', home_url( '/' ) ) )
	);
}
add_action( 'wp_body_open', 'officina_etichetta_anteprima', 5 );

/**
 * Nella barra di amministrazione: copertura accesa, con il link alle impostazioni.
 *
 * @param WP_Admin_Bar $barra Barra.
 */
function officina_barra_copertura( $barra ): void {
	if ( ! officina_copertura_attiva() || ! current_user_can( 'edit_posts' ) ) {
		return;
	}
	$barra->add_node(
		array(
			'id'    => 'officina-copertura',
			'title' => 'Copertura «presto online» accesa',
			'href'  => current_user_can( 'manage_options' ) ? admin_url( 'themes.php?page=officina-attivita' ) : false,
		)
	);
}
add_action( 'admin_bar_menu', 'officina_barra_copertura', 100 );
