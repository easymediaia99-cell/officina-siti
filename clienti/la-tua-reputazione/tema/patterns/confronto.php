<?php
/**
 * Title: Confronto: senza cura, seguita da noi
 * Slug: la-tua-reputazione/confronto
 * Categories: officina-sezioni
 * Description: La stessa scheda in due stati, con due pulsanti (assets/js/reputazione.js).
 *
 * @package la-tua-reputazione
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:html -->
<div class="scelta" role="group" aria-label="Confronta la scheda"><button type="button" aria-pressed="true" data-v="prima">Senza cura</button><button type="button" aria-pressed="false" data-v="dopo">Seguita da noi</button></div>
    <div class="scheda" aria-live="polite">
      <h3>La tua attività</h3>
      <div data-s="prima">
        <dl><div><dt>Orari</dt><dd class="manca">Non aggiornati</dd></div><div><dt>Servizi</dt><dd class="manca">Non indicati</dd></div><div><dt>Risposte alle recensioni</dt><dd class="manca">Nessuna</dd></div></dl>
        <p class="rec"><strong>Marco</strong><br>Bravi, ma ho aspettato quaranta minuti nonostante l’appuntamento.</p>
        <p class="risp vuota">Nessuna risposta del titolare</p>
      </div>
      <div data-s="dopo" hidden>
        <dl><div><dt>Orari</dt><dd class="ok">Aggiornati</dd></div><div><dt>Servizi</dt><dd class="ok">Descritti uno per uno</dd></div><div><dt>Risposte alle recensioni</dt><dd class="ok">A tutte</dd></div></dl>
        <p class="rec"><strong>Marco</strong><br>Bravi, ma ho aspettato quaranta minuti nonostante l’appuntamento.</p>
        <p class="risp"><strong>Risposta del titolare</strong><br>Ciao Marco, hai ragione e ci dispiace. Ci scrivi quando sei passato? Vogliamo capire cosa non ha funzionato.</p>
      </div>
    </div>
<!-- /wp:html -->
