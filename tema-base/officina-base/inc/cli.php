<?php
/**
 * Comandi WP-CLI: `wp officina …`. Esistono solo con il tema (o un suo figlio) attivo.
 *
 * @package officina-base
 */

defined( 'ABSPATH' ) || exit;

/**
 * Copertura «presto online», anteprima, modulo, pagine legali e controlli del tema officina-base.
 */
class Officina_CLI {

	/**
	 * Accende, spegne o mostra la copertura «presto online».
	 *
	 * ## OPTIONS
	 *
	 * <azione>
	 * : Cosa fare.
	 * ---
	 * options:
	 *   - accendi
	 *   - spegni
	 *   - stato
	 * ---
	 *
	 * [--porcelain]
	 * : Con «stato» stampa solo `accesa` o `spenta` (per gli script).
	 *
	 * ## EXAMPLES
	 *
	 *     wp officina copertura accendi
	 *     wp officina copertura stato --porcelain
	 *     wp officina copertura spegni
	 *
	 * @param array<int, string>    $args  Argomenti.
	 * @param array<string, string> $assoc Opzioni.
	 */
	public function copertura( array $args, array $assoc ): void {
		$azione = $args[0];
		if ( 'accendi' === $azione ) {
			officina_copertura_accendi();
			WP_CLI::success( 'Copertura accesa: chi visita il sito vede «presto online».' );
			WP_CLI::log( 'Motori di ricerca: scoraggiati (blog_public = 0) e noindex su tutte le pagine.' );
			WP_CLI::log( 'Link di anteprima: ' . officina_link_anteprima() );
			$this->nota_cache();
			return;
		}
		if ( 'spegni' === $azione ) {
			officina_copertura_spegni();
			WP_CLI::success( 'Copertura spenta: il sito è visibile a tutti.' );
			WP_CLI::log( 'Motori di ricerca: indicizzazione accesa (blog_public = 1), niente più noindex.' );
			WP_CLI::log( 'Ora: mappa del sito a Search Console e controllo dal sito vero senza il cookie di anteprima.' );
			$this->nota_cache();
			return;
		}

		$c = officina_copertura();
		if ( isset( $assoc['porcelain'] ) ) {
			WP_CLI::line( $c['attiva'] ? 'accesa' : 'spenta' );
			return;
		}
		$pubblico = '1' === (string) get_option( 'blog_public' );
		WP_CLI::log( 'Copertura: ' . ( $c['attiva'] ? 'accesa' : 'spenta' ) . ( $c['dal'] ? ' dal ' . wp_date( 'j/n/Y H:i', $c['dal'] ) : '' ) );
		WP_CLI::log( 'Motori di ricerca: ' . ( $pubblico ? 'indicizzazione accesa' : 'scoraggiati (blog_public = 0)' ) );
		if ( $c['attiva'] ) {
			WP_CLI::log( 'Link di anteprima: ' . officina_link_anteprima() );
		}
		if ( ! $c['attiva'] && ! $pubblico ) {
			WP_CLI::warning( 'Copertura spenta ma motori di ricerca scoraggiati: se il sito è pubblicato, wp option update blog_public 1' );
		}
		if ( $c['attiva'] && $pubblico ) {
			WP_CLI::warning( 'Copertura accesa ma blog_public = 1: il noindex c\'è comunque; per allineare, wp officina copertura accendi' );
		}
	}

	/**
	 * Stampa il link di anteprima del sito coperto.
	 *
	 * ## OPTIONS
	 *
	 * [--nuovo]
	 * : Crea un codice nuovo: i link di anteprima già mandati smettono di funzionare.
	 *
	 * ## EXAMPLES
	 *
	 *     wp officina anteprima
	 *     wp officina anteprima --nuovo
	 *
	 * @param array<int, string>    $args  Argomenti.
	 * @param array<string, string> $assoc Opzioni.
	 */
	public function anteprima( array $args, array $assoc ): void {
		$link = officina_link_anteprima( isset( $assoc['nuovo'] ) );
		WP_CLI::line( $link );
		if ( ! officina_copertura_attiva() ) {
			fwrite( STDERR, "Nota: la copertura è spenta, il sito si vede già senza anteprima.\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fwrite
		}
	}

	/**
	 * Crea il modulo di contatto standard di Contact Form 7 e ne salva l'ID (shortcode [officina_modulo]).
	 *
	 * ## OPTIONS
	 *
	 * [--sovrascrivi]
	 * : Riscrive campi ed email del modulo standard (perde le modifiche fatte a mano).
	 *
	 * @param array<int, string>    $args  Argomenti.
	 * @param array<string, string> $assoc Opzioni.
	 */
	public function modulo( array $args, array $assoc ): void {
		$prima = (int) get_option( 'officina_modulo_id' );
		$id    = officina_crea_modulo( isset( $assoc['sovrascrivi'] ) );
		if ( is_wp_error( $id ) ) {
			WP_CLI::error( $id->get_error_message() );
		}
		WP_CLI::success( ( $prima === $id && ! isset( $assoc['sovrascrivi'] ) ? 'Modulo già presente' : 'Modulo pronto' ) . ': ID ' . $id . '. Le richieste vanno a ' . officina_cf7_tag_speciali( null, '_officina_email' ) . '.' );
		if ( ! class_exists( 'Flamingo_Inbound_Message' ) ) {
			WP_CLI::warning( 'Flamingo non è attivo: le richieste non restano nel sito. wp plugin install flamingo --activate' );
		}
	}

	/**
	 * Crea le pagine «Privacy policy» e «Cookie policy» dai modelli del tema.
	 *
	 * I dati del titolare arrivano da officina_attivita.legale; quelli mancanti escono come
	 * [DA CHIEDERE]. La verifica legale resta all'agenzia e al cliente.
	 *
	 * ## OPTIONS
	 *
	 * [--sovrascrivi]
	 * : Riscrive il testo di pagine già esistenti.
	 *
	 * @subcommand pagine-legali
	 *
	 * @param array<int, string>    $args  Argomenti.
	 * @param array<string, string> $assoc Opzioni.
	 */
	public function pagine_legali( array $args, array $assoc ): void {
		foreach ( officina_crea_pagine_legali( isset( $assoc['sovrascrivi'] ) ) as $tipo => $esito ) {
			WP_CLI::log( sprintf( '%s: %s (ID %d, %s)', 'privacy' === $tipo ? 'Privacy policy' : 'Cookie policy', $esito['azione'], $esito['id'], get_permalink( $esito['id'] ) ) );
		}
		$mancanti = $this->da_chiedere_legali();
		if ( array() !== $mancanti ) {
			WP_CLI::warning( 'Dati mancanti, escono come [DA CHIEDERE]: ' . implode( ', ', $mancanti ) );
		}
		WP_CLI::log( 'Ricorda: è un modello. La verifica legale la fanno l\'agenzia e il cliente.' );
	}

	/**
	 * Controlli tecnici del tema prima di mostrare o pubblicare il sito.
	 *
	 * Dati dell'attività, copertura e indicizzazione, dati strutturati, un H1 per pagina,
	 * [DA CHIEDERE] rimasti, immagini senza testo alternativo, modulo, pagine legali, Tag Manager.
	 * Esce con errore se c'è almeno un punto rosso.
	 *
	 * ## OPTIONS
	 *
	 * [--pubblicazione]
	 * : Controlla come per un sito pubblicato: copertura e noindex accesi sono punti rossi.
	 *
	 * @param array<int, string>    $args  Argomenti.
	 * @param array<string, string> $assoc Opzioni.
	 */
	public function controlla( array $args, array $assoc ): void {
		$righe  = array();
		$rossi  = 0;
		$segna  = static function ( string $punto, string $esito, string $nota ) use ( &$righe, &$rossi ): void {
			$righe[] = array(
				'punto' => $punto,
				'esito' => $esito,
				'nota'  => $nota,
			);
			if ( 'NO' === $esito ) {
				++$rossi;
			}
		};
		$pubblicazione = isset( $assoc['pubblicazione'] );

		// Dati dell'attività.
		$mancano = array();
		foreach ( array( 'nome', 'telefono', 'email' ) as $k ) {
			if ( '' === (string) officina_dato( $k ) ) {
				$mancano[] = $k;
			}
		}
		if ( '' === officina_indirizzo_riga() ) {
			$mancano[] = 'indirizzo';
		}
		$segna( 'Dati dell\'attività', array() === $mancano ? 'ok' : 'NO', array() === $mancano ? officina_valore( 'nome' ) : 'mancano: ' . implode( ', ', $mancano ) );

		// Copertura e indicizzazione.
		$coperta  = officina_copertura_attiva();
		$pubblico = '1' === (string) get_option( 'blog_public' );
		if ( $pubblicazione ) {
			$segna( 'Copertura e indicizzazione', ( ! $coperta && $pubblico ) ? 'ok' : 'NO', ( $coperta ? 'copertura accesa' : 'copertura spenta' ) . ', ' . ( $pubblico ? 'indicizzazione accesa' : 'motori scoraggiati' ) );
		} else {
			$segna( 'Copertura e indicizzazione', 'info', ( $coperta ? 'copertura accesa' : 'copertura spenta' ) . ', ' . ( $pubblico ? 'indicizzazione accesa' : 'motori scoraggiati' ) );
		}

		// Dati strutturati.
		$dati = officina_dati_strutturati();
		$segna( 'Dati strutturati', ( array() !== $dati && ! empty( $dati['address'] ) ) ? 'ok' : 'NO', array() === $dati ? 'manca il nome' : $dati['@type'] . ( empty( $dati['address'] ) ? ', manca l\'indirizzo' : '' ) . ( empty( $dati['openingHoursSpecification'] ) ? ', senza orari' : '' ) );

		// Pagina iniziale statica.
		$home = (int) get_option( 'page_on_front' );
		$segna( 'Pagina iniziale', ( 'page' === get_option( 'show_on_front' ) && $home ) ? 'ok' : 'NO', ( 'page' === get_option( 'show_on_front' ) && $home ) ? get_the_title( $home ) : 'impostare una pagina statica: wp option update show_on_front page; wp option update page_on_front <ID>' );

		// Pagine: H1, [DA CHIEDERE], immagini senza alt.
		$pagine = get_posts(
			array(
				'post_type'   => 'page',
				'post_status' => 'publish',
				'numberposts' => 200,
			)
		);
		$h1_errati = array();
		$chiedere  = array();
		$senza_alt = array();
		foreach ( $pagine as $p ) {
			$html  = do_shortcode( do_blocks( $p->post_content ) );
			$h1    = preg_match_all( '/<h1[\s>]/i', $html ) + ( $this->modello_ha_titolo( $p ) ? 1 : 0 );
			if ( 1 !== $h1 ) {
				$h1_errati[] = $p->post_name . ' (' . $h1 . ')';
			}
			if ( str_contains( $html, '[DA CHIEDERE]' ) || str_contains( $p->post_content, '[DA CHIEDERE]' ) ) {
				$chiedere[] = $p->post_name;
			}
			// Le foto di sfondo della prima schermata sono decorative: alt vuoto è giusto.
			if ( preg_match_all( '/<img\b(?![^>]*\balt="[^"]+")(?![^>]*wp-block-cover__image-background)[^>]*>/i', $html ) ) {
				$senza_alt[] = $p->post_name;
			}
		}
		$segna( 'Un H1 per pagina', array() === $h1_errati ? 'ok' : 'NO', array() === $h1_errati ? count( $pagine ) . ' pagine' : implode( ', ', $h1_errati ) );
		$segna( 'Testi da chiedere', array() === $chiedere ? 'ok' : 'NO', array() === $chiedere ? 'nessun [DA CHIEDERE]' : implode( ', ', $chiedere ) );
		$segna( 'Testo alternativo delle immagini', array() === $senza_alt ? 'ok' : 'attenzione', array() === $senza_alt ? 'tutte con alt' : 'controllare: ' . implode( ', ', $senza_alt ) . ' (alt vuoto solo per immagini decorative)' );

		// Modulo.
		$cf7      = class_exists( 'WPCF7_ContactForm' );
		$flamingo = class_exists( 'Flamingo_Inbound_Message' );
		$modulo   = (int) get_option( 'officina_modulo_id' );
		$ok_mod   = $cf7 && $flamingo && $modulo && wpcf7_contact_form( $modulo );
		$segna( 'Modulo', $ok_mod ? 'ok' : 'NO', $ok_mod ? 'ID ' . $modulo . ', richieste a ' . officina_cf7_tag_speciali( null, '_officina_email' ) : trim( ( $cf7 ? '' : 'Contact Form 7 non attivo; ' ) . ( $flamingo ? '' : 'Flamingo non attivo; ' ) . ( $modulo ? '' : 'wp officina modulo' ) ) );

		// Pagine legali.
		$privacy = (int) get_option( 'wp_page_for_privacy_policy' );
		$cookie  = (int) get_option( 'officina_pagina_cookie' );
		$ok_leg  = $privacy && 'publish' === get_post_status( $privacy ) && $cookie && 'publish' === get_post_status( $cookie );
		$segna( 'Privacy e cookie policy', $ok_leg ? 'ok' : 'NO', $ok_leg ? 'pubblicate' : 'wp officina pagine-legali' );

		// Tag Manager e banner.
		$grezzo = (string) officina_dato( 'gtm_id' );
		if ( '' === $grezzo ) {
			$segna( 'Tag Manager', 'attenzione', 'nessun ID: niente tracciamento e niente banner (annotarlo in note.md)' );
		} else {
			$segna( 'Tag Manager', '' !== officina_gtm_id() ? 'ok' : 'NO', '' !== officina_gtm_id() ? officina_gtm_id() . ', banner dei cookie attivo' : 'ID non valido: ' . $grezzo );
		}

		// Yoast.
		$segna( 'Yoast SEO', defined( 'WPSEO_VERSION' ) ? 'ok' : 'attenzione', defined( 'WPSEO_VERSION' ) ? 'attivo (titoli e descrizioni li cura l\'agenzia)' : 'non attivo: wp plugin install wordpress-seo --activate' );

		WP_CLI\Utils\format_items( 'table', $righe, array( 'punto', 'esito', 'nota' ) );
		if ( $rossi > 0 ) {
			WP_CLI::error( $rossi . ' punti da sistemare prima di andare avanti.' );
		}
		WP_CLI::success( 'Controlli tecnici del tema superati.' );
	}

	/**
	 * Vero se il modello della pagina stampa già il titolo come H1.
	 */
	private function modello_ha_titolo( WP_Post $p ): bool {
		if ( (int) get_option( 'page_on_front' ) === $p->ID && 'page' === get_option( 'show_on_front' ) ) {
			$slug = 'front-page';
		} else {
			$slug = (string) get_page_template_slug( $p );
			$slug = '' === $slug ? 'page' : $slug;
		}
		$modello = get_block_template( get_stylesheet() . '//' . $slug );
		if ( ! $modello && 'front-page' === $slug ) {
			$modello = get_block_template( get_stylesheet() . '//page' );
		}
		return $modello && preg_match( '/<!-- wp:post-title \{[^}]*"level":1/', (string) $modello->content );
	}

	/**
	 * Dati legali che mancano.
	 *
	 * @return string[]
	 */
	private function da_chiedere_legali(): array {
		$mancanti = array();
		foreach ( array( 'ragione_sociale', 'piva', 'sede_legale', 'email_privacy', 'conservazione_richieste', 'gestore_sito', 'hosting' ) as $k ) {
			if ( '' === officina_valore( 'legale.' . $k ) ) {
				$mancanti[] = 'legale.' . $k;
			}
		}
		return $mancanti;
	}

	private function nota_cache(): void {
		if ( function_exists( 'sg_cachepress_purge_cache' ) ) {
			WP_CLI::log( 'Cache di SiteGround svuotata.' );
		}
	}
}

WP_CLI::add_command( 'officina', 'Officina_CLI' );
