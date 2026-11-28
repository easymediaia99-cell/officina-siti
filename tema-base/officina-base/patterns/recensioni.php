<?php
/**
 * Title: Recensioni
 * Slug: officina-base/recensioni
 * Categories: officina
 * Keywords: recensioni, opinioni, clienti, testimonianze
 * Description: Tre recensioni vere (copiate dalla scheda Google o date dal cliente, mai inventate) e il pulsante per leggerle tutte su Google. Il pulsante sparisce se manca il link alla scheda.
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"align":"full","className":"sezione-recensioni","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull sezione-recensioni" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:heading -->
<h2 class="wp-block-heading">Cosa dicono di noi</h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"officina-schede","layout":{"type":"grid","minimumColumnWidth":"16rem"}} -->
<div class="wp-block-group officina-schede"><!-- wp:quote {"className":"officina-scheda officina-recensione"} -->
<blockquote class="wp-block-quote officina-scheda officina-recensione"><!-- wp:paragraph -->
<p>Testo della recensione, così come l'ha scritto il cliente.</p>
<!-- /wp:paragraph --><cite>Nome, su Google</cite></blockquote>
<!-- /wp:quote -->

<!-- wp:quote {"className":"officina-scheda officina-recensione"} -->
<blockquote class="wp-block-quote officina-scheda officina-recensione"><!-- wp:paragraph -->
<p>Testo della recensione, così come l'ha scritto il cliente.</p>
<!-- /wp:paragraph --><cite>Nome, su Google</cite></blockquote>
<!-- /wp:quote -->

<!-- wp:quote {"className":"officina-scheda officina-recensione"} -->
<blockquote class="wp-block-quote officina-scheda officina-recensione"><!-- wp:paragraph -->
<p>Testo della recensione, così come l'ha scritto il cliente.</p>
<!-- /wp:paragraph --><cite>Nome, su Google</cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:group -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline","metadata":{"bindings":{"url":{"source":"officina/attivita","args":{"key":"link_google"}}}}} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" target="_blank" rel="noreferrer noopener">Leggi tutte le recensioni su Google</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
