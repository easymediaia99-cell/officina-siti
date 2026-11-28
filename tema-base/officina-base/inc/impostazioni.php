<?php
/**
 * Pagina Aspetto → Dati dell'attività: gli stessi dati di `officina_attivita`
 * (l'agente li scrive con WP-CLI, il cliente o l'agenzia li correggono da qui),
 * più lo stato della copertura con il link di anteprima.
 *
 * @package officina-base
 */

defined( 'ABSPATH' ) || exit;

/**
 * Campi della pagina, per sezione: [percorso, etichetta, tipo, aiuto, scelte].
 *
 * @return array<string, array<int, array<int, mixed>>>
 */
function officina_campi_impostazioni(): array {
	return array(
		'Attività'     => array(
			array( 'nome', 'Nome dell\'attività', 'text', 'Come deve comparire sul sito e su Google.' ),
			array( 'tipo', 'Tipo per Google', 'text', 'Tipo schema.org in inglese: LocalBusiness, Restaurant, CafeOrCoffeeShop, Bakery, HairSalon, BeautySalon, Dentist, MedicalClinic, AutoRepair, Plumber, Electrician, Store, ProfessionalService. Se non sai, LocalBusiness.' ),
			array( 'descrizione', 'Descrizione breve', 'textarea', 'Una o due frasi vere sull\'attività: escono nei dati per Google.' ),
			array( 'zona_servita', 'Zona servita', 'text', 'Facoltativo, es. «Bergamo e provincia».' ),
			array( 'prezzi', 'Fascia di prezzo', 'text', 'Facoltativo, es. «€€».' ),
		),
		'Indirizzo'    => array(
			array( 'indirizzo.via', 'Via e numero civico', 'text' ),
			array( 'indirizzo.cap', 'CAP', 'text' ),
			array( 'indirizzo.citta', 'Città', 'text' ),
			array( 'indirizzo.provincia', 'Provincia (sigla)', 'text' ),
			array( 'indirizzo.paese', 'Paese (codice di due lettere)', 'text', 'IT se vuoto.' ),
			array( 'coordinate.lat', 'Latitudine', 'text', 'Facoltativa: rende più precisa la mappa.' ),
			array( 'coordinate.lng', 'Longitudine', 'text' ),
		),
		'Contatti'     => array(
			array( 'telefono', 'Telefono', 'tel' ),
			array( 'whatsapp', 'WhatsApp', 'tel', 'Vuoto se l\'attività non usa WhatsApp: i pulsanti WhatsApp spariscono.' ),
			array( 'email', 'Email', 'email', 'Riceve anche le richieste del modulo.' ),
			array( 'link_google', 'Scheda Google', 'url', 'Link della scheda dell\'attività su Google.' ),
			array( 'social.facebook', 'Facebook', 'url' ),
			array( 'social.instagram', 'Instagram', 'url' ),
			array( 'social.linkedin', 'LinkedIn', 'url' ),
			array( 'social.youtube', 'YouTube', 'url' ),
			array( 'social.tiktok', 'TikTok', 'url' ),
		),
		'Tracciamento' => array(
			array( 'gtm_id', 'ID Google Tag Manager', 'text', 'Formato GTM-XXXXXXX. Vuoto: niente Tag Manager e niente banner dei cookie.' ),
		),
		'Dati legali'  => array(
			array( 'legale.ragione_sociale', 'Ragione sociale', 'text' ),
			array( 'legale.piva', 'Partita IVA', 'text' ),
			array( 'legale.codice_fiscale', 'Codice fiscale', 'text', 'Solo se diverso dalla partita IVA.' ),
			array( 'legale.sede_legale', 'Sede legale', 'text', 'Indirizzo completo, se diverso da quello dell\'attività.' ),
			array( 'legale.pec', 'PEC', 'email' ),
			array( 'legale.email_privacy', 'Email per la privacy', 'email', 'Dove si scrive per esercitare i diritti.' ),
			array( 'legale.rea', 'Numero REA', 'text' ),
			array( 'legale.conservazione_richieste', 'Per quanto si tengono le richieste', 'text', 'Lo decide il cliente, es. «24 mesi dall\'ultimo contatto».' ),
			array( 'legale.gestore_sito', 'Chi gestisce il sito', 'text', 'L\'agenzia che cura il sito per il cliente.' ),
			array( 'legale.hosting', 'Hosting', 'text', 'Es. «SiteGround, server nell\'Unione europea».' ),
			array(
				'legale.pubblicita',
				'Pubblicità online',
				'scelte',
				'Aggiunge i cookie relativi alla cookie policy.',
				array(
					'google' => 'Google Ads',
					'meta'   => 'Facebook e Instagram',
				),
			),
			array(
				'legale.servizi_esterni',
				'Servizi esterni nel sito',
				'scelte',
				'',
				array(
					'mappa'        => 'Mappa di Google',
					'video'        => 'Video YouTube o Vimeo',
					'newsletter'   => 'Newsletter',
					'prenotazioni' => 'Prenotazioni online',
					'chat'         => 'Chat',
				),
			),
		),
	);
}

/**
 * Percorsi gestiti dalla pagina (le altre chiavi dell'opzione restano come sono).
 *
 * @return string[]
 */
function officina_campi_gestiti(): array {
	$percorsi = array( 'solo_appuntamento', 'note_orari' );
	foreach ( officina_campi_impostazioni() as $campi ) {
		foreach ( $campi as $campo ) {
			$percorsi[] = $campo[0];
		}
	}
	foreach ( array_keys( officina_giorni() ) as $g ) {
		foreach ( array( 'stato', 'dalle1', 'alle1', 'dalle2', 'alle2' ) as $k ) {
			$percorsi[] = 'orari.' . $g . '.' . $k;
		}
	}
	return $percorsi;
}

function officina_menu_impostazioni(): void {
	add_theme_page( 'Dati dell\'attività', 'Dati dell\'attività', 'manage_options', 'officina-attivita', 'officina_pagina_impostazioni' );
}
add_action( 'admin_menu', 'officina_menu_impostazioni' );

/**
 * Nome del campo HTML per un percorso a punti: officina_attivita[indirizzo][via].
 */
function officina_nome_campo( string $percorso ): string {
	return 'officina_attivita[' . implode( '][', explode( '.', $percorso ) ) . ']';
}

function officina_pagina_impostazioni(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$copertura = officina_copertura();
	?>
<div class="wrap">
	<h1>Dati dell'attività</h1>
	<p>Da qui escono contatti, orari, dati per Google, Tag Manager, piè di pagina e pagine legali. Gli stessi dati si scrivono da WP-CLI con <code>wp option update officina_attivita '&lt;json&gt;' --format=json</code>.</p>

	<h2>Copertura «presto online»</h2>
	<p><strong><?php echo $copertura['attiva'] ? 'Accesa' : 'Spenta'; ?></strong>.
		<?php echo $copertura['attiva'] ? 'Chi visita il sito vede la pagina «presto online». Il sito vero si vede con il link di anteprima.' : 'Il sito è visibile a tutti.'; ?>
		Motori di ricerca: <?php echo '1' === (string) get_option( 'blog_public' ) ? 'indicizzazione accesa' : 'scoraggiati'; ?>.</p>
	<?php if ( $copertura['attiva'] ) : ?>
		<p><label for="officina-link-anteprima">Link di anteprima</label><br>
		<input id="officina-link-anteprima" type="text" class="large-text code" readonly value="<?php echo esc_attr( officina_link_anteprima() ); ?>" onfocus="this.select()"></p>
	<?php endif; ?>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="officina_copertura">
		<?php wp_nonce_field( 'officina_copertura' ); ?>
		<?php if ( $copertura['attiva'] ) : ?>
			<button class="button" name="azione" value="nuovo-link">Nuovo link di anteprima (i vecchi smettono di funzionare)</button>
			<button class="button button-primary" name="azione" value="spegni" onclick="return confirm('Il sito diventa visibile a tutti e indicizzabile. Confermi?');">Spegni la copertura e pubblica</button>
		<?php else : ?>
			<button class="button" name="azione" value="accendi" onclick="return confirm('Il sito viene coperto da «presto online» e tolto dai motori di ricerca. Confermi?');">Accendi la copertura</button>
		<?php endif; ?>
	</form>

	<form method="post" action="options.php">
		<?php settings_fields( 'officina' ); ?>
		<input type="hidden" name="officina_attivita[_modulo]" value="1">
		<?php foreach ( officina_campi_impostazioni() as $sezione => $campi ) : ?>
			<h2><?php echo esc_html( $sezione ); ?></h2>
			<table class="form-table" role="presentation"><tbody>
			<?php foreach ( $campi as $campo ) : ?>
				<?php
				[ $percorso, $etichetta, $tipo ] = $campo;
				$aiuto  = (string) ( $campo[3] ?? '' );
				$id     = 'officina-' . str_replace( '.', '-', $percorso );
				$valore = officina_dato( $percorso, '' );
				?>
				<tr>
					<th scope="row"><?php if ( 'scelte' !== $tipo ) : ?><label for="<?php echo esc_attr( $id ); ?>"><?php endif; ?><?php echo esc_html( $etichetta ); ?><?php if ( 'scelte' !== $tipo ) : ?></label><?php endif; ?></th>
					<td>
					<?php if ( 'textarea' === $tipo ) : ?>
						<textarea id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( officina_nome_campo( $percorso ) ); ?>" rows="3" class="large-text"><?php echo esc_textarea( (string) $valore ); ?></textarea>
					<?php elseif ( 'scelte' === $tipo ) : ?>
						<fieldset><legend class="screen-reader-text"><?php echo esc_html( $etichetta ); ?></legend>
						<?php foreach ( (array) $campo[4] as $chiave => $testo ) : ?>
							<label><input type="checkbox" name="<?php echo esc_attr( officina_nome_campo( $percorso ) ); ?>[]" value="<?php echo esc_attr( $chiave ); ?>" <?php checked( in_array( $chiave, (array) $valore, true ) ); ?>> <?php echo esc_html( $testo ); ?></label><br>
						<?php endforeach; ?>
						</fieldset>
					<?php else : ?>
						<input id="<?php echo esc_attr( $id ); ?>" type="<?php echo esc_attr( $tipo ); ?>" name="<?php echo esc_attr( officina_nome_campo( $percorso ) ); ?>" value="<?php echo esc_attr( is_scalar( $valore ) ? (string) $valore : '' ); ?>" class="regular-text">
					<?php endif; ?>
					<?php if ( '' !== $aiuto ) : ?><p class="description"><?php echo esc_html( $aiuto ); ?></p><?php endif; ?>
					</td>
				</tr>
			<?php endforeach; ?>
			</tbody></table>
		<?php endforeach; ?>

		<h2>Orari</h2>
		<table class="widefat striped" style="max-width:52rem"><thead><tr><th>Giorno</th><th>Stato</th><th>Dalle</th><th>Alle</th><th>Dalle</th><th>Alle</th></tr></thead><tbody>
		<?php foreach ( officina_giorni() as $g => $nomi ) : ?>
			<tr>
				<th scope="row"><?php echo esc_html( $nomi[0] ); ?></th>
				<td><select name="<?php echo esc_attr( officina_nome_campo( 'orari.' . $g . '.stato' ) ); ?>" aria-label="<?php echo esc_attr( $nomi[0] . ': stato' ); ?>">
					<?php foreach ( array( '' => '—', 'aperto' => 'Aperto', 'chiuso' => 'Chiuso' ) as $v => $t ) : ?>
						<option value="<?php echo esc_attr( $v ); ?>" <?php selected( (string) officina_dato( 'orari.' . $g . '.stato' ), $v ); ?>><?php echo esc_html( $t ); ?></option>
					<?php endforeach; ?>
				</select></td>
				<?php foreach ( array( 'dalle1', 'alle1', 'dalle2', 'alle2' ) as $k ) : ?>
					<td><input type="time" name="<?php echo esc_attr( officina_nome_campo( 'orari.' . $g . '.' . $k ) ); ?>" value="<?php echo esc_attr( (string) officina_dato( 'orari.' . $g . '.' . $k ) ); ?>" aria-label="<?php echo esc_attr( $nomi[0] . ': ' . $k ); ?>"></td>
				<?php endforeach; ?>
			</tr>
		<?php endforeach; ?>
		</tbody></table>
		<p><label><input type="checkbox" name="officina_attivita[solo_appuntamento]" value="1" <?php checked( (bool) officina_dato( 'solo_appuntamento' ) ); ?>> Solo su appuntamento</label></p>
		<p><label for="officina-note-orari">Note agli orari</label><br>
		<input id="officina-note-orari" type="text" class="large-text" name="officina_attivita[note_orari]" value="<?php echo esc_attr( (string) officina_dato( 'note_orari' ) ); ?>"></p>

		<?php submit_button( 'Salva i dati' ); ?>
	</form>
</div>
	<?php
}

/**
 * Pulsanti della copertura nella pagina delle impostazioni.
 */
function officina_azione_copertura(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Permesso negato.', 403 );
	}
	check_admin_referer( 'officina_copertura' );
	$azione = isset( $_POST['azione'] ) ? sanitize_key( wp_unslash( $_POST['azione'] ) ) : '';
	if ( 'accendi' === $azione ) {
		officina_copertura_accendi();
	} elseif ( 'spegni' === $azione ) {
		officina_copertura_spegni();
	} elseif ( 'nuovo-link' === $azione ) {
		officina_codice_anteprima( true );
	}
	wp_safe_redirect( admin_url( 'themes.php?page=officina-attivita' ) );
	exit;
}
add_action( 'admin_post_officina_copertura', 'officina_azione_copertura' );
