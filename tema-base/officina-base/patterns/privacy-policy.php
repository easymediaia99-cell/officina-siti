<?php
/**
 * Title: Privacy policy (modello)
 * Slug: officina-base/privacy-policy
 * Categories: officina-pagine
 * Keywords: privacy, informativa, gdpr, dati personali
 * Post Types: page
 * Description: Modello di informativa (art. 13 GDPR) per un sito vetrina con modulo di contatto. I dati del titolare arrivano da Aspetto → Dati dell'attività; quelli mancanti escono come [DA CHIEDERE]. Da far verificare all'agenzia e al cliente.
 * Viewport Width: 1000
 */
?>
<?php
// Il testo segue il sito: con l'ID di Tag Manager (quindi il banner) parla di statistiche e pubblicità, senza solo di cookie tecnici.
// Le pagine si creano da qui con «wp officina pagine-legali»: se Tag Manager arriva dopo, si rifanno con --sovrascrivi.
$officina_traccia = function_exists( 'officina_gtm_id' ) && '' !== officina_gtm_id(); // l'impostazione del sito, non la richiesta: da WP-CLI con la copertura accesa il banner risulta sempre spento
$officina_mappa   = function_exists( 'officina_dato' ) && in_array( 'mappa', array_map( 'strval', (array) officina_dato( 'legale.servizi_esterni', array() ) ), true );
?>
<!-- wp:paragraph -->
<p>Questa pagina spiega quali dati personali raccoglie il sito, perché, per quanto tempo e quali diritti hai. Ultimo aggiornamento: [officina_data_aggiornamento].</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Chi tratta i tuoi dati</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Il titolare del trattamento è [officina_dato chiave="legale.ragione_sociale"], con sede in [officina_dato chiave="legale.sede_legale"], partita IVA [officina_dato chiave="legale.piva"]. Per qualsiasi domanda sulla privacy puoi scrivere a [officina_dato chiave="legale.email_privacy"].</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Quali dati raccogliamo</h2>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><strong>Dati che ci scrivi tu</strong>: nome, email, telefono e il testo del messaggio, quando usi il modulo di contatto, ci chiami, ci scrivi su WhatsApp o per email. Nel messaggio scrivi solo quello che serve: non scrivere informazioni sulla salute o altri dati delicati.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Dati di navigazione</strong>: il server che ospita il sito registra in automatico alcune informazioni tecniche (indirizzo IP, data e ora, pagina visitata, tipo di browser). Servono a far funzionare il sito e a proteggerlo.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Cookie</strong>: <?php echo $officina_traccia ? 'quelli tecnici sempre; quelli per le statistiche e per la pubblicità solo se li accetti.' : 'solo quelli tecnici, che servono a far funzionare il sito.'; ?> Tutti i dettagli sono nella cookie policy.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Perché li usiamo</h2>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Per rispondere alle tue richieste e, se lo chiedi, prepararti un preventivo o fissare un appuntamento. La base è la tua richiesta (art. 6.1.b del Regolamento UE 2016/679, il GDPR).</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Per tenere il sito sicuro e funzionante. La base è il nostro interesse legittimo (art. 6.1.f del GDPR).</li>
<!-- /wp:list-item --><?php if ( $officina_traccia ) : ?>

<!-- wp:list-item -->
<li>Per le statistiche sulle visite e per misurare la pubblicità, solo con il tuo consenso (art. 6.1.a del GDPR), che puoi ritirare quando vuoi da «Preferenze cookie» in fondo a ogni pagina.</li>
<!-- /wp:list-item --><?php endif; ?></ul>
<!-- /wp:list -->

<!-- wp:paragraph -->
<p>Darci i tuoi dati è libero, ma senza nome e un recapito non possiamo risponderti.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Per quanto tempo</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Le richieste e i messaggi li teniamo per [officina_dato chiave="legale.conservazione_richieste"], poi li cancelliamo, a meno che non diventino un lavoro: in quel caso li teniamo per il tempo previsto dalla legge (per esempio per gli obblighi fiscali). La scelta sui cookie si ripresenta dopo 6 mesi.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">A chi li affidiamo</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>I dati non vengono venduti né diffusi. Li vedono solo le persone che lavorano con noi e i fornitori che ci servono per il sito, che li trattano per nostro conto e seguendo le nostre istruzioni:</p>
<!-- /wp:paragraph -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>chi gestisce il sito: [officina_dato chiave="legale.gestore_sito"];</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>chi lo ospita: [officina_dato chiave="legale.hosting"];</li>
<!-- /wp:list-item --><?php if ( $officina_traccia ) : ?>

<!-- wp:list-item -->
<li>se accetti i cookie facoltativi, Google (Google Ireland Ltd) e, se il sito fa pubblicità su Facebook e Instagram, Meta (Meta Platforms Ireland Ltd). Questi fornitori possono trasferire dati negli Stati Uniti, che partecipano al quadro UE-USA per la protezione dei dati (EU-US Data Privacy Framework).</li>
<!-- /wp:list-item --><?php elseif ( $officina_mappa ) : ?>

<!-- wp:list-item -->
<li>se apri la mappa, Google (Google Ireland Ltd), che può trasferire dati negli Stati Uniti, che partecipano al quadro UE-USA per la protezione dei dati (EU-US Data Privacy Framework).</li>
<!-- /wp:list-item --><?php endif; ?></ul>
<!-- /wp:list -->

<!-- wp:heading -->
<h2 class="wp-block-heading">I tuoi diritti</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Puoi chiederci in ogni momento di vedere i tuoi dati, correggerli, cancellarli, limitarne l'uso, riceverli in un formato leggibile o opporti al loro uso (articoli 15-22 del GDPR). Scrivi a [officina_dato chiave="legale.email_privacy"]: ti rispondiamo entro un mese. Se pensi che i tuoi dati siano trattati in modo scorretto puoi presentare un reclamo al Garante per la protezione dei dati personali (<a href="https://www.garanteprivacy.it" target="_blank" rel="noreferrer noopener">www.garanteprivacy.it</a>).</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Modifiche</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Se cambia qualcosa (per esempio un nuovo servizio sul sito), aggiorniamo questa pagina e la data in alto.</p>
<!-- /wp:paragraph -->
