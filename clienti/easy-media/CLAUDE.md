# Easy Media — contesto per Claude

Attività: agenzia web e marketing (è il sito dell'agenzia stessa), Orvieto Scalo (TR)
Sito: quello tipo di `agenzia/listino.md`; aggiunte concordate (Francesco, 2026-12-02): sito multipagina — 4 pagine servizio, Progetti con case study, Agenzia (vedi `note.md`)
Referente: Francesco, titolare (dal brief)
Fase: sito interno dell'agenzia, aperto il 2026-12-01

## Dominio
- Dominio: [DA CHIEDERE] — nel repository compaiono `easy-media.it` (sottodomini delle bozze, email del team) e `easymedia-communication.it` (modulo brief); quale dei due ospita il sito va confermato — intestato a: [DA CHIEDERE] — registrato presso: [DA CHIEDERE], accesso di: [DA CHIEDERE]
- Sito già online da tenere acceso fino alla pubblicazione: sì, https://easy-media.it/ (dal brief) → si lavora sul dominio temporaneo — `agenzia/hosting.md` parla di un «sito principale dell'agenzia» già su SiteGround: se è online e va tenuto acceso, vale l'eccezione del dominio temporaneo
- Posta sul dominio: [DA CHIEDERE] — su `easy-media.it` c'è posta (indirizzi del team)

## Stato
- 2026-12-01: cliente aperto.
- 2026-12-01: link del brief creato (in `note.md`), da compilare per l'agenzia.
- 2026-12-01: brief arrivato e scaricato, `brief.md` scritto; foto di uffici e team prese dal sito attuale easy-media.it.
- 2026-12-01: fase 1 fatta, stile «deciso — la stella che orienta» approvato. Sito su SiteGround non ancora creato.
- 2026-12-02: sito creato su demo.easymedia-communication.it, coperto; fase 2 fatta (tema, dati, pulizia).
- 2026-12-02: fasi 3 e 4 fatte: quattro pagine, menu, pagine legali, foto, logo.
- 2026-12-02: grafica rifatta con lo stile «Orbita» (scuro, Unbounded / Geist): tema figlio 2.0.0, nuova apertura della home con le orbite e foto-uffici-04 in bianco e nero.
- 2026-12-02: proposta in sospeso lo stile «Vetrina» ispirato ad apple.com (anteprima in `design/`), da approvare prima di applicarlo.
- 2026-12-02: nuova home da specifica di Francesco, stile «Percorso» (grafite e avorio, Space Grotesk / Inter): tema figlio 3.0.0, progetti dalla brochure, modulo su misura (Contact Form 7 e Flamingo installati).
- 2026-12-02: sito multipagina (12 pagine) da seconda specifica di Francesco; tema figlio 3.1.1; pagine generate da `pagine/genera.py`.
- Prossimo passo: far rivedere l'anteprima a Francesco e chiudere «Da sistemare prima di pubblicare» in `note.md`; poi controllo qualità e fase 5, modulo, cookie, Yoast, Tag Manager («continua il sito di Easy Media»). Mancano i dati legali; blog e dominio da chiedere a Lara prima di pubblicare.

## File
- `brief.md` — chi è il cliente e cosa vuole. Si cambia solo con informazioni nuove del cliente.
- `note.md` — memoria: decisioni, stile scelto, accessi (senza password), cose da non fare.
- `cantiere.md` — fasi di `crea-sito`, spuntate man mano.
- `attivita.json` — dati dell'attività caricati nel sito (nome, indirizzo, telefono, orari, ID Tag Manager).
- `brief-ricevuto/` — le risposte del modulo brief, originali. Le foto qui e in `materiali/` non vanno su GitHub.
- `design/` — anteprime delle direzioni di stile, se fatte.
- `tema/` — il tema figlio del sito, sempre in git. `pagine/` — il contenuto delle pagine in blocchi.
- `controlli/` — esiti di `controllo-qualita` e rapporti, uno per data.
- `handoff/` — un file per sessione, il più recente in fondo all'elenco.
