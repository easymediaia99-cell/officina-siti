<?php
/**
 * Title: Galleria
 * Slug: officina-base/galleria
 * Categories: officina
 * Keywords: foto, galleria, lavori, immagini
 * Description: Titolo e galleria di foto su tre colonne (due su telefono), ritagliate alla stessa altezza. Le foto si caricano solo quando si scorre fin lì.
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"align":"full","className":"sezione-galleria","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull sezione-galleria" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:heading -->
<h2 class="wp-block-heading">I nostri lavori</h2>
<!-- /wp:heading -->

<!-- wp:gallery {"columns":3,"linkTo":"none","sizeSlug":"large"} -->
<figure class="wp-block-gallery has-nested-images columns-3 is-cropped"><!-- wp:image {"sizeSlug":"large"} -->
<figure class="wp-block-image size-large"><img alt=""/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"large"} -->
<figure class="wp-block-image size-large"><img alt=""/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"large"} -->
<figure class="wp-block-image size-large"><img alt=""/></figure>
<!-- /wp:image --></figure>
<!-- /wp:gallery --></div>
<!-- /wp:group -->
