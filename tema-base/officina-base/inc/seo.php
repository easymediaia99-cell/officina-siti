<?php
/**
 * Solo la base tecnica della SEO. Il resto (titoli, descrizioni, mappa del sito avanzata)
 * lo fa Yoast, che installa l'agente e cura l'agenzia.
 *
 * - Un H1 per pagina: lo mettono i modelli (titolo della pagina) o la prima sezione
 *   (modello «Pagina a sezioni» e pagina iniziale). `wp officina controlla` li conta.
 * - Il tema non stampa titolo, canonical, Open Graph né meta robots propri: niente doppioni con Yoast.
 * - Senza un plugin SEO: descrizione di riserva dal riassunto della pagina o dai dati dell'attività.
 * - Mappa del sito di WordPress senza l'elenco degli utenti; archivi degli autori chiusi.
 *
 * @package officina-base
 */

defined( 'ABSPATH' ) || exit;

/**
 * Vero se è attivo un plugin SEO che scrive già titoli e descrizioni.
 */
function officina_plugin_seo_attivo(): bool {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'AIOSEO_VERSION' );
}

/**
 * Descrizione di riserva: riassunto della pagina, per la pagina iniziale la descrizione
 * dell'attività, altrimenti l'inizio del testo. Massimo 160 caratteri.
 */
function officina_testo_descrizione(): string {
	if ( is_404() || is_search() ) {
		return '';
	}
	$testo = '';
	if ( is_singular() ) {
		$post = get_queried_object();
		if ( $post instanceof WP_Post && '' !== trim( $post->post_excerpt ) ) {
			$testo = $post->post_excerpt;
		}
	}
	if ( '' === $testo && ( is_front_page() || is_home() ) ) {
		$testo = (string) officina_dato( 'descrizione' );
	}
	if ( '' === $testo && is_singular() ) {
		$testo = (string) get_the_excerpt( get_queried_object_id() );
	}
	$testo = trim( (string) preg_replace( '/\s+/', ' ', wp_strip_all_tags( strip_shortcodes( $testo ) ) ) );
	if ( mb_strlen( $testo ) > 160 ) {
		$testo = rtrim( mb_substr( $testo, 0, 157 ), ' ,.;:' ) . '…';
	}
	return $testo;
}

/**
 * Senza plugin SEO: il tema scrive la descrizione di riserva.
 */
function officina_descrizione_riserva(): void {
	if ( officina_plugin_seo_attivo() ) {
		return;
	}
	$testo = officina_testo_descrizione();
	if ( '' !== $testo ) {
		echo '<meta name="description" content="' . esc_attr( $testo ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'officina_descrizione_riserva', 2 );

/**
 * Con Yoast: se la pagina non ha una descrizione scritta in Yoast, si usa quella di riserva.
 * Quella scritta dall'agenzia in Yoast vince sempre.
 *
 * @param mixed $descrizione Descrizione di Yoast.
 * @return mixed
 */
function officina_descrizione_riserva_yoast( $descrizione ) {
	return ( is_string( $descrizione ) && '' !== trim( $descrizione ) ) ? $descrizione : officina_testo_descrizione();
}
add_filter( 'wpseo_metadesc', 'officina_descrizione_riserva_yoast', 20 );

/**
 * Un solo <title> con Yoast. WordPress aggiunge il suo titolo quando sceglie il modello a blocchi,
 * cioè dopo che Yoast l'ha tolto: senza questo la pagina ne avrebbe due (verificato con
 * WordPress 7.1 e Yoast 28.9).
 */
function officina_un_solo_titolo(): void {
	if ( defined( 'WPSEO_VERSION' ) && has_action( 'wpseo_head' ) ) {
		remove_action( 'wp_head', '_block_template_render_title_tag', 1 );
	}
}
add_action( 'wp_head', 'officina_un_solo_titolo', 0 );

// Riassunti automatici chiusi da «…» invece di «[…]».
add_filter( 'excerpt_more', static fn(): string => '…' );

/**
 * La mappa del sito di WordPress non elenca gli utenti (i loro nomi servono solo per entrare).
 *
 * @param WP_Sitemaps_Provider $provider Fornitore.
 * @param string               $nome     Nome.
 * @return WP_Sitemaps_Provider|false
 */
function officina_sitemap_senza_utenti( $provider, string $nome ) {
	return 'users' === $nome ? false : $provider;
}
add_filter( 'wp_sitemaps_add_provider', 'officina_sitemap_senza_utenti', 10, 2 );

/**
 * Gli archivi degli autori non servono a un sito vetrina: si torna alla pagina iniziale.
 */
function officina_chiudi_archivi_autori(): void {
	if ( is_author() ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'officina_chiudi_archivi_autori', 5 );
