<?php
/**
 * Consent Mode v2 e Google Tag Manager.
 *
 * Nella testata, prima del contenitore:
 *   gtag('consent','default',{ad_storage, ad_user_data, ad_personalization, analytics_storage: 'denied', wait_for_update: 500})
 * Se la persona ha già scelto (cookie `officina_consenso`), subito dopo
 *   gtag('consent','update', …)
 * sempre prima del contenitore, così i tag della prima pagina vedono già la scelta.
 * Alla scelta nel banner (assets/js/officina.js): gtag('consent','update', …) e
 * dataLayer.push({event: 'consenso_aggiornato', consenso_statistiche, consenso_marketing}).
 *
 * Tag Manager si carica solo con un ID valido in officina_attivita.gtm_id e mai a chi vede
 * la pagina «presto online». Niente <noscript>: senza JavaScript non c'è il banner, quindi
 * non c'è consenso.
 *
 * Gli eventi del tema (modulo_inviato, clic_telefono, clic_whatsapp, clic_email) finiscono
 * nel dataLayer sempre: Tag Manager decide cosa inviare in base al consenso.
 *
 * @package officina-base
 */

defined( 'ABSPATH' ) || exit;

/**
 * ID del contenitore, se ha il formato giusto (GTM-XXXXXXX). Altrimenti stringa vuota.
 */
function officina_gtm_id(): string {
	$id = strtoupper( trim( (string) officina_dato( 'gtm_id' ) ) );
	return preg_match( '/^GTM-[A-Z0-9]{4,12}$/', $id ) ? $id : '';
}

/**
 * Versione delle scelte sui cookie: se cambia, il banner si ripresenta a tutti.
 * Si cambia con il filtro `officina_versione_consenso` (per esempio quando si aggiunge
 * la pubblicità a un sito che prima aveva solo le statistiche).
 */
function officina_versione_consenso(): string {
	return (string) preg_replace( '/[^0-9a-z]/', '', (string) apply_filters( 'officina_versione_consenso', '1' ) );
}

/**
 * Indirizzo dello script del contenitore. Il filtro `officina_gtm_src` serve per un
 * Tag Manager servito da un dominio proprio (server-side) o per le prove in locale.
 */
function officina_gtm_src(): string {
	return esc_url_raw( (string) apply_filters( 'officina_gtm_src', 'https://www.googletagmanager.com/gtm.js' ) );
}

/**
 * Vero se in questa pagina si carica Tag Manager.
 */
function officina_tracciamento_attivo(): bool {
	if ( '' === officina_gtm_id() || is_admin() || is_customize_preview() || officina_copertura_mostra() ) {
		return false;
	}
	return (bool) apply_filters( 'officina_tracciamento_attivo', true );
}

/**
 * Consenso predefinito, scelta già data e contenitore, in cima alla testata.
 */
function officina_stampa_consenso_e_gtm(): void {
	if ( ! officina_tracciamento_attivo() ) {
		return;
	}
	$versione = officina_versione_consenso();
	$id       = officina_gtm_id();

	$consenso = "window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}\n"
		. "gtag('consent','default',{ad_storage:'denied',ad_user_data:'denied',ad_personalization:'denied',analytics_storage:'denied',functionality_storage:'granted',personalization_storage:'denied',security_storage:'granted',wait_for_update:500});\n"
		. "gtag('set','ads_data_redaction',true);\n"
		. "(function(d){var m=d.cookie.match(/(?:^|; )officina_consenso=([^;]*)/),p=m?decodeURIComponent(m[1]).split('.'):[];"
		. "if(p.length===3&&p[0]==='" . $versione . "'){var s=p[1]==='1'?'granted':'denied',k=p[2]==='1'?'granted':'denied';"
		. "gtag('consent','update',{analytics_storage:s,ad_storage:k,ad_user_data:k,ad_personalization:k});d.documentElement.setAttribute('data-consenso','dato');}"
		. "else{d.documentElement.setAttribute('data-consenso','da-chiedere');}})(document);";

	$gtm = "(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});"
		. "var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;"
		. 'j.src=' . wp_json_encode( officina_gtm_src() . '?id=' ) . "+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','" . $id . "');";

	wp_print_inline_script_tag( $consenso, array( 'id' => 'officina-consenso' ) );
	wp_print_inline_script_tag( $gtm, array( 'id' => 'officina-gtm' ) );
}
add_action( 'wp_head', 'officina_stampa_consenso_e_gtm', 1 );

/**
 * Collegamento anticipato a Tag Manager: il contenitore arriva prima.
 *
 * @param array<int, mixed> $url    Indirizzi.
 * @param string            $tipo   Tipo di collegamento.
 * @return array<int, mixed>
 */
function officina_preconnect_gtm( array $url, string $tipo ): array {
	if ( 'preconnect' === $tipo && officina_tracciamento_attivo() ) {
		$host = wp_parse_url( officina_gtm_src(), PHP_URL_HOST );
		if ( $host && wp_parse_url( home_url(), PHP_URL_HOST ) !== $host ) {
			$url[] = 'https://' . $host;
		}
	}
	return $url;
}
add_filter( 'wp_resource_hints', 'officina_preconnect_gtm', 10, 2 );
