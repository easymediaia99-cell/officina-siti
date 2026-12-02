<?php
/**
 * Title: Case study (modello)
 * Slug: easy-media/case-study
 * Categories: officina-sezioni
 * Description: Modello per raccontare un progetto: apertura, contesto, scelta, materiali, risultati, servizio collegato e invito. Si usa solo con nomi, materiali e dati autorizzati dal cliente.
 *
 * @package easy-media
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"sezione-intestazione-pagina em-caso-apertura","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<section class="wp-block-group alignfull sezione-intestazione-pagina em-caso-apertura" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:paragraph {"className":"em-occhiello"} -->
<p class="em-occhiello"><a href="/progetti/">Progetti</a> · [Settore]</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">[Nome del progetto]</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"officina-introduzione"} -->
<p class="officina-introduzione">[Sintesi dell'incarico in una o due frasi: cosa ci ha chiesto il cliente e cosa abbiamo fatto.]</p>
<!-- /wp:paragraph -->

<!-- wp:columns {"className":"em-caso-testa","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns em-caso-testa"><!-- wp:column {"width":"64%"} -->
<div class="wp-block-column" style="flex-basis:64%"><!-- wp:html -->
<div class="em-pannello em-pannello--grande" aria-hidden="true"><span class="em-pannello__nome">[Visual chiave del progetto]</span><ul class="em-pannello__canali"><li>[Canale]</li></ul></div>
<!-- /wp:html --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"36%"} -->
<div class="wp-block-column" style="flex-basis:36%"><!-- wp:paragraph {"className":"em-voce"} -->
<p class="em-voce"><span class="em-voce__nome">Cliente</span>[Nome]</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"em-voce"} -->
<p class="em-voce"><span class="em-voce__nome">Settore</span>[Settore]</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"em-voce"} -->
<p class="em-voce"><span class="em-voce__nome">Servizi</span>[Servizi]</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"em-voce"} -->
<p class="em-voce"><span class="em-voce__nome">Periodo</span>[DA CHIEDERE]</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"sezione-caso em-chiara","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<section class="wp-block-group alignfull sezione-caso em-chiara" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"className":"em-caso-blocco","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns em-caso-blocco"><!-- wp:column {"width":"34%"} -->
<div class="wp-block-column" style="flex-basis:34%"><!-- wp:paragraph {"className":"em-occhiello"} -->
<p class="em-occhiello">01 · Contesto</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Il punto di partenza</h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"66%"} -->
<div class="wp-block-column" style="flex-basis:66%"><!-- wp:paragraph -->
<p>[Chi è il cliente, in che mercato lavora, qual era l'obiettivo.]</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"className":"em-caso-blocco","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns em-caso-blocco"><!-- wp:column {"width":"34%"} -->
<div class="wp-block-column" style="flex-basis:34%"><!-- wp:paragraph {"className":"em-occhiello"} -->
<p class="em-occhiello">02 · Scelta</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Cosa abbiamo deciso, e perché</h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"66%"} -->
<div class="wp-block-column" style="flex-basis:66%"><!-- wp:paragraph -->
<p>[La scelta strategica e le ragioni.]</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"sezione-materiali","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<section class="wp-block-group alignfull sezione-materiali" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:paragraph {"className":"em-occhiello"} -->
<p class="em-occhiello">03 · Materiali</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Reel, annunci, landing</h2>
<!-- /wp:heading -->

<!-- wp:html -->
<div class="em-materiali">
	<figure class="em-slot em-slot--reel"><span class="em-slot__vuoto">Reel verticale<br>in attesa del materiale</span><figcaption>Reel</figcaption></figure>
	<figure class="em-slot em-slot--annuncio"><span class="em-slot__vuoto">Annuncio<br>in attesa del materiale</span><figcaption>Annuncio</figcaption></figure>
	<figure class="em-slot em-slot--landing"><span class="em-slot__vuoto">Landing<br>in attesa del materiale</span><figcaption>Landing</figcaption></figure>
</div>
<!-- /wp:html --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"sezione-risultati em-chiara","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<section class="wp-block-group alignfull sezione-risultati em-chiara" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"className":"em-caso-blocco","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns em-caso-blocco"><!-- wp:column {"width":"34%"} -->
<div class="wp-block-column" style="flex-basis:34%"><!-- wp:paragraph {"className":"em-occhiello"} -->
<p class="em-occhiello">04 · Risultati</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Cosa è cambiato</h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"66%"} -->
<div class="wp-block-column" style="flex-basis:66%"><!-- wp:paragraph -->
<p>[Solo risultati documentati. Ogni numero con periodo e contesto.]</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"sezione-invito em-invito","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<section class="wp-block-group alignfull sezione-invito em-invito" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:paragraph {"className":"em-occhiello"} -->
<p class="em-occhiello">Servizio collegato · <a href="/servizi/">[Servizio]</a></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Hai un obiettivo simile?</h2>
<!-- /wp:heading -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/contatti/">Parliamo del tuo progetto</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></section>
<!-- /wp:group -->
