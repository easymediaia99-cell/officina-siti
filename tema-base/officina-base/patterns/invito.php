<?php
/**
 * Title: Invito a contattarci
 * Slug: officina-base/invito
 * Categories: officina
 * Keywords: invito, chiamata, contatto, banda
 * Description: Fascia colorata con una frase e i pulsanti per chiamare e scrivere su WhatsApp. Utile prima del piè di pagina o tra due sezioni lunghe.
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"align":"full","className":"sezione-invito is-style-sezione-primaria","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull sezione-invito is-style-sezione-primaria" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:heading -->
<h2 class="wp-block-heading">Una domanda che porta all'azione?</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Una frase che dice cosa succede quando ci contatti.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"metadata":{"bindings":{"url":{"source":"officina/attivita","args":{"key":"link_telefono"}}}}} -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button">Chiama ora</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline","metadata":{"bindings":{"url":{"source":"officina/attivita","args":{"key":"link_whatsapp"}}}}} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button">Scrivici su WhatsApp</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
