<?php
/**
 * Officina base: tema padre dei siti vetrina.
 *
 * Il tema padre porta l'impianto uguale per tutti i siti (dati dell'attività, contatti,
 * modulo, eventi, cookie, copertura «presto online», WP-CLI). L'aspetto di ogni cliente
 * sta nel suo tema figlio: theme.json, eventuale assets/css/cliente.css, parti e modelli.
 *
 * @package officina-base
 */

defined( 'ABSPATH' ) || exit;

define( 'OFFICINA_VERSIONE', '0.1.3' );
define( 'OFFICINA_DIR', get_template_directory() );
define( 'OFFICINA_URI', get_template_directory_uri() );

foreach (
	array(
		'attivita',          // opzione officina_attivita e funzioni di lettura
		'contatti',          // collegamenti ai dati nei blocchi e shortcode dei contatti
		'dati-strutturati',  // JSON-LD LocalBusiness
		'copertura',         // «presto online», anteprima, noindex, cache
		'tracciamento',      // Consent Mode v2 e Tag Manager
		'cookie',            // banner dei cookie
		'moduli',            // Contact Form 7 + Flamingo
		'legale',            // dati legali, elenco dei cookie, pagine legali
		'seo',               // base tecnica: descrizione di riserva, sitemap, Yoast
		'risorse',           // CSS, JS, caratteri, pulizia della testata
		'impostazioni',      // Aspetto → Dati dell'attività
	) as $officina_file
) {
	require OFFICINA_DIR . '/inc/' . $officina_file . '.php';
}
unset( $officina_file );

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	require OFFICINA_DIR . '/inc/cli.php';
}

/**
 * Impostazioni del tema e categorie dei pattern.
 */
function officina_setup(): void {
	// I modelli a blocchi stampano il titolo da soli; serve per la pagina PHP «presto online».
	add_theme_support( 'title-tag' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/officina.css' );
	remove_theme_support( 'core-block-patterns' );
	add_post_type_support( 'page', 'excerpt' );

	register_block_pattern_category( 'officina', array( 'label' => 'Officina · sezioni' ) );
	register_block_pattern_category( 'officina-pagine', array( 'label' => 'Officina · pagine' ) );
}
add_action( 'after_setup_theme', 'officina_setup' );

// Niente pattern scaricati da wordpress.org: nell'inseritore restano solo i nostri.
add_filter( 'should_load_remote_block_patterns', '__return_false' );
