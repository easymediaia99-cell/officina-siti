<?php
/**
 * Title: Prima schermata
 * Slug: officina-base/prima-schermata
 * Categories: officina
 * Keywords: hero, apertura, copertina, titolo
 * Description: Foto a tutta larghezza con il titolo principale (H1), una frase e i pulsanti per chiamare e scrivere su WhatsApp. Va in cima alla home e alle pagine «a sezioni».
 * Viewport Width: 1400
 */
?>
<!-- wp:cover {"dimRatio":60,"overlayColor":"scuro","isUserOverlayColor":true,"minHeight":520,"align":"full","className":"sezione-prima-schermata","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull sezione-prima-schermata" style="min-height:520px"><span aria-hidden="true" class="wp-block-cover__background has-scuro-background-color has-background-dim-60 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Cosa fate e dove, in una riga</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"officina-introduzione"} -->
<p class="officina-introduzione">Una frase con il vantaggio concreto per chi vi sceglie.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"metadata":{"bindings":{"url":{"source":"officina/attivita","args":{"key":"link_telefono"}}}}} -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button">Chiama ora</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline","metadata":{"bindings":{"url":{"source":"officina/attivita","args":{"key":"link_whatsapp"}}}}} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button">Scrivici su WhatsApp</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:cover -->
