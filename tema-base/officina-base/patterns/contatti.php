<?php
/**
 * Title: Contatti con modulo
 * Slug: officina-base/contatti
 * Categories: officina
 * Keywords: contatti, modulo, richiesta, telefono, whatsapp
 * Description: Telefono, WhatsApp, email, indirizzo e orari a sinistra, modulo di richiesta a destra. I dati arrivano da Aspetto → Dati dell'attività; il modulo da «wp officina modulo».
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"align":"full","className":"sezione-contatti","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull sezione-contatti" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:heading -->
<h2 class="wp-block-heading">Contattaci</h2>
<!-- /wp:heading -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:paragraph -->
<p>Chiamaci, scrivici su WhatsApp o lasciaci un messaggio: ti rispondiamo appena possibile.</p>
<!-- /wp:paragraph -->

<!-- wp:shortcode -->
[officina_contatti]
<!-- /wp:shortcode -->

<!-- wp:heading {"level":3,"fontSize":"medio"} -->
<h3 class="wp-block-heading has-medio-font-size">Orari</h3>
<!-- /wp:heading -->

<!-- wp:shortcode -->
[officina_orari]
<!-- /wp:shortcode --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"60%"} -->
<div class="wp-block-column" style="flex-basis:60%"><!-- wp:shortcode -->
[officina_modulo]
<!-- /wp:shortcode --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
