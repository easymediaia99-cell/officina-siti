<?php
/**
 * Title: Cookie policy (modello)
 * Slug: officina-base/cookie-policy
 * Categories: officina-pagine
 * Keywords: cookie, consenso, tracciamento, policy
 * Post Types: page
 * Description: Modello di cookie policy allineato al banner del tema: l'elenco dei cookie si compila da solo in base a Tag Manager e alla pubblicità indicata nei dati legali. Da far verificare all'agenzia e al cliente.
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
<p>Questa pagina spiega quali cookie usa il sito e come puoi sceglierli. Ultimo aggiornamento: [officina_data_aggiornamento]. Il titolare è [officina_dato chiave="legale.ragione_sociale"]: tutti i suoi dati sono nella privacy policy.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Cosa sono i cookie</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Sono piccoli file che il sito salva nel tuo browser. Alcuni servono a far funzionare il sito (cookie tecnici) e non hanno bisogno del tuo consenso. <?php echo $officina_traccia ? 'Altri servono per le statistiche o per la pubblicità: questi li usiamo solo se li accetti.' : 'Questo sito usa solo cookie tecnici.'; ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">I cookie di questo sito</h2>
<!-- /wp:heading -->

<!-- wp:shortcode -->
[officina_elenco_cookie]
<!-- /wp:shortcode -->

<?php if ( $officina_traccia ) : ?>
<!-- wp:paragraph -->
<p>Le statistiche e la pubblicità passano da Google Tag Manager con il «Consent Mode» di Google: finché non accetti, Google non salva cookie per queste categorie.</p>
<!-- /wp:paragraph -->
<?php endif; ?>

<!-- wp:heading -->
<h2 class="wp-block-heading">Come scegliere</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>[officina_come_scegliere]</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Puoi anche cancellare o bloccare i cookie dalle impostazioni del browser. Se blocchi anche quelli tecnici, alcune parti del sito potrebbero non funzionare.</p>
<!-- /wp:paragraph -->
