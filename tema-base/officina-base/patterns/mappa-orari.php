<?php
/**
 * Title: Mappa e orari
 * Slug: officina-base/mappa-orari
 * Categories: officina
 * Keywords: mappa, dove siamo, orari, indirizzo, indicazioni
 * Description: Mappa di Google che si carica solo su richiesta (niente cookie prima del clic), orari e pulsante per le indicazioni stradali.
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"align":"full","className":"sezione-mappa is-style-sezione-tenue","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull sezione-mappa is-style-sezione-tenue" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:heading -->
<h2 class="wp-block-heading">Dove siamo</h2>
<!-- /wp:heading -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"width":"60%"} -->
<div class="wp-block-column" style="flex-basis:60%"><!-- wp:shortcode -->
[officina_mappa]
<!-- /wp:shortcode --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:heading {"level":3,"fontSize":"medio"} -->
<h3 class="wp-block-heading has-medio-font-size">Indirizzo</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"officina/attivita","args":{"key":"indirizzo"}}}}} -->
<p></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline","metadata":{"bindings":{"url":{"source":"officina/attivita","args":{"key":"link_mappa"}}}}} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" target="_blank" rel="noreferrer noopener">Indicazioni stradali</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:heading {"level":3,"fontSize":"medio"} -->
<h3 class="wp-block-heading has-medio-font-size">Orari</h3>
<!-- /wp:heading -->

<!-- wp:shortcode -->
[officina_orari]
<!-- /wp:shortcode --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
