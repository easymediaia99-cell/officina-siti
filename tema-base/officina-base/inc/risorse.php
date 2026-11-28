<?php
/**
 * CSS, JS, caratteri e pulizia della testata.
 *
 * - officina.css (componenti) e, se c'è, assets/css/cliente.css del tema figlio: piccoli,
 *   quindi WordPress li scrive dentro la pagina (niente file che bloccano la prima schermata).
 * - officina.js (eventi e banner): uno solo, in fondo, `defer`. Non c'è nella pagina «presto online».
 * - Stili dei blocchi solo per i blocchi presenti nella pagina.
 * - Precaricamento del primo file di ogni carattere di theme.json (testo e titoli),
 *   letto dal theme.json attivo: con il tema figlio si precaricano i suoi caratteri.
 * - Niente emoji, embed, generatore e altri link che un sito vetrina non usa.
 *
 * @package officina-base
 */

defined( 'ABSPATH' ) || exit;

/**
 * Versione di un file: versione del tema + data di modifica (le cache prendono subito la copia nuova).
 */
function officina_versione_file( string $percorso ): string {
	$data = file_exists( $percorso ) ? (int) filemtime( $percorso ) : 0;
	return OFFICINA_VERSIONE . ( $data ? '.' . $data : '' );
}

function officina_risorse(): void {
	$css = OFFICINA_DIR . '/assets/css/officina.css';
	wp_enqueue_style( 'officina-base', OFFICINA_URI . '/assets/css/officina.css', array(), officina_versione_file( $css ) );
	wp_style_add_data( 'officina-base', 'path', $css );

	if ( is_child_theme() ) {
		$cliente = get_stylesheet_directory() . '/assets/css/cliente.css';
		if ( file_exists( $cliente ) ) {
			wp_enqueue_style( 'officina-cliente', get_stylesheet_directory_uri() . '/assets/css/cliente.css', array( 'officina-base' ), officina_versione_file( $cliente ) );
			wp_style_add_data( 'officina-cliente', 'path', $cliente );
		}
	}

	if ( ! officina_copertura_mostra() ) {
		$js = OFFICINA_DIR . '/assets/js/officina.js';
		wp_enqueue_script(
			'officina-base',
			OFFICINA_URI . '/assets/js/officina.js',
			array(),
			officina_versione_file( $js ),
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
	}

	wp_dequeue_style( 'classic-theme-styles' );
}
add_action( 'wp_enqueue_scripts', 'officina_risorse' );

// Un file di stile per blocco, solo per i blocchi presenti nella pagina.
add_filter( 'should_load_separate_core_block_assets', '__return_true' );

// I fogli di stile piccoli (blocchi, tema, modulo) vanno dentro la pagina: nessuna richiesta
// che blocca la prima schermata. 100 KB bastano per una pagina con tutte le sezioni (misurato).
add_filter( 'styles_inline_size_limit', static fn(): int => 100000 );

// Solo la prima immagine della pagina (di solito la foto della prima schermata) si carica subito
// e con priorità alta; le altre aspettano lo scorrimento e lasciano la banda alla prima schermata.
add_filter( 'wp_omit_loading_attr_threshold', static fn(): int => 1 );

/**
 * Misura intermedia delle foto (480 px di larghezza): su telefono galleria e schede non
 * devono scaricare la versione da 768 px. Vale per le foto caricate con il tema attivo
 * (per le altre: wp media regenerate).
 */
function officina_misure_foto(): void {
	add_image_size( 'officina-480', 480, 0 );
}
add_action( 'after_setup_theme', 'officina_misure_foto' );

/**
 * Finché il sito non ha la sua icona (Aspetto → Editor → Identità del sito, o
 * `wp option update site_icon <ID>`), un'icona vuota evita la richiesta di /favicon.ico
 * che finirebbe in errore 404.
 */
function officina_icona_di_riserva(): void {
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" href="data:,">' . "\n";
	}
}
add_action( 'wp_head', 'officina_icona_di_riserva', 99 );

/**
 * Precarica il primo file dei caratteri «testo» e «titoli» del theme.json attivo.
 */
function officina_precarica_caratteri(): void {
	$famiglie = wp_get_global_settings( array( 'typography', 'fontFamilies' ) );
	$file     = array();
	foreach ( array( 'theme', 'custom' ) as $origine ) {
		foreach ( (array) ( $famiglie[ $origine ] ?? array() ) as $famiglia ) {
			if ( ! in_array( $famiglia['slug'] ?? '', array( 'testo', 'titoli' ), true ) || empty( $famiglia['fontFace'][0]['src'] ) ) {
				continue;
			}
			$src = (array) $famiglia['fontFace'][0]['src'];
			$src = (string) reset( $src );
			if ( str_starts_with( $src, 'file:./' ) ) {
				$src = get_theme_file_uri( substr( $src, 7 ) );
			}
			if ( str_ends_with( strtolower( (string) wp_parse_url( $src, PHP_URL_PATH ) ), '.woff2' ) ) {
				$file[ $src ] = true;
			}
		}
	}
	foreach ( array_keys( $file ) as $src ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( $src ) );
	}
}
add_action( 'wp_head', 'officina_precarica_caratteri', 1 );

/**
 * Toglie dalla testata quello che il sito non usa.
 */
function officina_pulisci_testata(): void {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	remove_action( 'wp_head', 'feed_links_extra', 3 );
	remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
	remove_action( 'wp_head', 'rest_output_link_wp_head' );
	remove_action( 'template_redirect', 'rest_output_link_header', 11 );
}
add_action( 'init', 'officina_pulisci_testata' );
