# Note — La Tua Reputazione

Mai password o token.

## Stile scelto (approvato in chat il 2026-12-23)
- Direzione: «Cinque stelle, cinque lavori». La stella del logo diventa la guida: una per ogni lavoro, si riempiono scorrendo.
- Caratteri: Onest per titoli e testo.
- Palette: blu notte #17213C (dalla presentazione), oro del logo #FFCA02, nebbia #F1F4F9, testo #46506A, bianco.
- Struttura della home: apertura con il percorso di una recensione → confronto «Senza cura / Seguita da noi» → cinque lavori con indice a stelle → vantaggi su blu → tabella dei dati di partenza → demo su oro → clienti → domande → contatti con modulo.
- Da Climbo si prende il ritmo (bianco, pulsanti a pillola, riquadri che mostrano il servizio), non testi né grafica.

## Decisioni e preferenze
- 2026-12-23: redesign moderno e pulito, UX semplice e intuitiva; contenuti dalla presentazione «La Tua Reputazione».
- 2026-12-23: approvata `design/home.html` come direzione; il sito si fa in WordPress su SiteGround (non sulla piattaforma attuale). `app.latuareputazione.it` resta dov'è.

- 2026-12-23: prova dei file del tema fatta in locale con una pagina ricomposta (non un WordPress vero): va ricontrollato tutto sul sito coperto, soprattutto menu a icona, modulo e piè di pagina.
- 2026-12-23: nella home non ci sono foto (regola 4 di `CLAUDE.md`): la pagina mostra il servizio con riquadri dimostrativi, come nella proposta approvata.
- 2026-12-23: anteprima WordPress rivista, «va bene così»: grafica e struttura non si toccano. Non è l'ok a pubblicare né a provare il modulo.

## Cose da non fare
- Non scrivere che le recensioni negative vengono «frenate» o deviate, come fa il sito attuale: filtrare chi può recensire è vietato dalle norme di Google. Il feedback privato è «un canale in più», come nella presentazione.
- Non nominare Abbadia Medica: i numeri della tabella vengono dal suo report ed è una trattativa aperta (`agenzia/trattative.md`).

## Da sistemare prima di pubblicare
- Tabella «Prima guardiamo dove sei»: ok all'uso dei numeri del report del 1° dicembre 2026, anche senza nome.
- Pulsante «Richiedi un'analisi» e testo dei contatti («la cerchiamo come farebbe un cliente»): confermare che l'offerta è questa e se è gratuita.
- Telefono, email e orari sono quelli di Easy Media (`clienti/easy-media/attivita.json`): confermare che valgono anche qui.
- Domande e risposte: scritte da noi, da rileggere.
- Tre clienti (Ontaneta, Barbaro, Bolsena Yachting): testi accorciati dal sito attuale; confermare l'autorizzazione.
- Logo: la versione su bianco è quella bianca della presentazione con il bianco ricolorato in blu; se esiste l'originale, sostituirla.
- Prezzi: non ci sono.
- Privacy e cookie policy: si creano dal modello del tema; mancano codice fiscale, sede legale, PEC ed email privacy di EasyMedia srl.
- Demo: carica `app.latuareputazione.it` solo al clic; verificare se quella piattaforma usa cookie da citare nella cookie policy.
- Certificato Let's Encrypt installato il 2026-12-23. HTTPS Enforce ancora spento: `http://` non rimanda a `https://` (Site Tools → Security → HTTPS Enforce).
- Modulo: fare una prova di invio vera (arriva a info@easy-media.it) e controllare che non finisca nello spam. **Non inviarla senza un ok: chiesto il 2026-12-23, risposta «Non ancora».**
- Tag Manager: nessun ID, quindi niente tracciamento e niente banner dei cookie.

## Accessi (senza password)
- Indirizzo temporaneo: https://latuareputazione.easymedia-communication.it (sito SiteGround a sé, creato il 2026-12-23)
- Link di anteprima: https://latuareputazione.easymedia-communication.it/?anteprima=xxv2ypsjtr6s5vgb
- Riga in `agenzia/siti.txt`: aggiunta il 2026-12-23 (ambiente provvisorio)
- Dominio: latuareputazione.it usa i DNS di SiteGround e ha la posta attiva (record MX da non toccare); il sito attuale resta acceso fino alla pubblicazione
- Modulo dei contatti: Contact Form 7, ID 13 (`officina_modulo_id`)
- Plugin in più approvati: nessuno; tolti SG AI Studio e WordPress Starter
