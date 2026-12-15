# Note — Il Vicino Pubblicitaria

La memoria del cliente. Si aggiorna appena si decide qualcosa, con la data. Mai password o token.

## Stile scelto
2026-12-04, bozza di trattativa. Spunto chiesto da chi segue la trattativa: publiuno.it (fondo bianco, titoli enormi in maiuscolo stretto, un solo colore forte come blocco dietro una parola, griglie nette). Preso il principio, non l'identità: niente Oswald, niente magenta, niente slider.
- Direzione: «Formato 6×3» — il sito come un cartellone lungo la strada: titoli da manifesto, foto nella proporzione 2:1 dei 6×3, una striscia gialla da evidenziatore incollata su una parola (dal 2026-12-15; prima era rossa).
- Caratteri: Barlow Condensed 800 maiuscolo per i titoli (600 per pulsanti, menu ed etichette) / Barlow 400 e 600 per il testo. Barlow nasce dai cartelli stradali: la strada è dove stanno gli impianti. In locale nel tema, licenza OFL.
- Palette: bianco manifesto #FFFFFF, carta da affissione #F1F0ED, nero inchiostro #161616, grigio del logo #5A5A5A, rosso Vicino #C0332B (dal logo), giallo evidenziatore #EDBD4B solo per la striscia, sempre con testo nero (il bianco sul giallo non si legge). Solo per i circuiti, presi dalle mappe del cliente: blu #1B4F9C, verde #2A7633, arancio Fabro #A65A22, grigio per il 3×2.
- Struttura della home (pagina unica, menu ad ancore): titolo enorme con «idee» sulla striscia gialla e foto 2:1 con le quote 6 m × 3 m → Chi siamo su carta, frase manifesto e luoghi degli impianti → Spazi pubblicitari: circuiti in righe con formato grande nel colore del circuito, postazioni, mappa e PDF → Vele (foto + testo) → Totem LED su fondo nero con la cifra 5.000 nit → Galleria su carta: 8 foto degli impianti in una griglia 4 colonne con la foto grande del Duomo → Servizi in griglia 3×2 con icone a filo e casella rossa «Hai un progetto in mente?» → Recensioni Google su nero, tre colonne con le virgolette gialle → Blog, ultimi 3 articoli → Contatti divisi: invito su rosso, modulo su bianco. Pagina «La Rivista»: titolo e foto, racconto su due colonne con citazione finale, archivio per annate con l'anno in corso sulla striscia rossa.
- Dettaglio distintivo: la «striscia» gialla da evidenziatore incollata su una parola dei titoli, come le fascette sui manifesti, e le quote 6 m × 3 m attorno alla foto d'apertura.
- Evita di proposito: slider, foto tonde, recensioni inventate, stelle o voti in pagina, numeri inventati, schede con ombre, angoli arrotondati.

## Dalla trattativa
- 2026-12-04 — Bozza chiesta in chat da chi segue la trattativa (Francesco), con i materiali del cliente in `materiali/`: logo (`logo ilVicino.pdf`, pagina 1 su bianco, pagina 2 su nero), albero del sito con tutti i testi (`albero SITO Il vicino pubblicitaria.docx`), PDF interattivi dei circuiti 6×3 (4 pagine: Verde, Blu, Rosso, Fabro) e 3×2. Spunto di stile: https://www.publiuno.it/
- Scelte di chi segue la trattativa (2026-12-04): bozza di trattativa; foto di repertorio provvisorie; pagina «La Rivista» con l'archivio per annate da riempire quando arrivano i numeri.
- Struttura chiesta nell'albero: menu Chi siamo / Spazi pubblicitari / Servizi / Contatti / La Rivista; home a pagina unica; la rivista con una pagina sua «con descrizione e archivio… com'è ora ma ordinato e diviso in colonne».
- Telefono 0763 393024 e sito www.ilvicino.it: dal piè di pagina dei PDF dei circuiti. Città: Orvieto (stessa fonte).
- Postazioni dei circuiti: dai PDF dei circuiti (testo delle pagine). Ogni impianto nei PDF ha un link a Street View; i PDF divisi per circuito tengono i link (`materiali/pdf-circuiti/`).
- Rivista free press distribuita nell'Orvietano dal 2005: dall'albero del sito.
- Totem LED P3 con 5.000 nit, vele bifacciali 6×3 illuminate: dall'albero del sito.
- https://www.ilvicino.it/ letto il 2026-12-04: pagina segnaposto vuota (solo il nome del dominio), nessun contenuto da riprendere.
- Ricerche web del 2026-12-04 su nome, città e telefono: nessuna scheda Google trovata.
- 2026-12-15 — Scheda Google trovata su Google Maps (cercando «Il Vicino Pubblicitaria Orvieto»): «IlVicino Pubblicitaria», agenzia di pubblicità, Via Angelo Costanzi 98/B, 05018 Orvieto TR, tel. 0763 393024, sito ilvicino.it, aperto lun-ven 9-18, sabato e domenica chiuso; 4,9 su 9 recensioni (5 con testo). Link: https://maps.google.com/?cid=11311510809036162520 (in `attivita.json` come `link_google`).
- 2026-12-15 — Le 8 foto della galleria vengono dalla scheda Google, tutte caricate con il nome dell'attività (nov 2023, mag 2022, apr 2025, feb 2023, giu 2022, dic 2023, apr 2022, apr 2023). Originali in `materiali/sito-01..08`, versioni per il sito in `materiali/galleria/`.

## Decisioni e preferenze del cliente
- 2026-12-04: il sito della bozza è nato come ilvicino.easymedia-communication.it (senza trattino); la cartella del cliente resta `il-vicino`.
- 2026-12-15 (Francesco): striscia dell'evidenziatore in giallo #EDBD4B; in home una galleria fotografica, un blocco di recensioni Google e un blocco blog.
- 2026-12-15 (Francesco): blog come blocco pronto con gli ultimi 3 articoli, che scrive e pubblica il cliente; finché non ce ne sono si vede una riga di presentazione. Articoli scritti da noi no (fuori listino).
- 2026-12-15 (Francesco): la rivista esce ogni mese. Nella pagina La Rivista il 2026 è diviso in 12 mesi, da gennaio a dicembre, ognuno con il PDF del numero da scaricare. Finché il PDF di un mese non c'è, la casella dice «PDF in arrivo»; quando arriva, al suo posto va il link «Scarica il PDF» (classe `vi-freccia vi-mese__scarica`, stile già pronto nel tema).

## Cose da non fare
- 

## Da sistemare prima di pubblicare
Per i siti nati da una bozza di trattativa: foto di repertorio o prese dal web, dati presi da fonti pubbliche e non confermati dal cliente, dati che mancano. `pubblica` non parte finché qui c'è qualcosa.
- Foto di repertorio Pexels, da sostituire con foto vere degli impianti, delle vele, dei totem e della rivista:
  - `repertorio-01.jpg` → `vi-cartellone.webp` (prima schermata) ← https://www.pexels.com/photo/20856990/
  - `repertorio-02.jpg` → `vi-vela.webp` (vele) ← https://www.pexels.com/photo/40952511/
  - `repertorio-03.jpg` → `vi-led.webp` (totem LED) ← https://www.pexels.com/photo/18187188/
  - `repertorio-04.jpg` → `vi-rivista.webp` (pagina La Rivista) ← https://www.pexels.com/photo/4206796/
  - `repertorio-05.jpg` → `vi-cartellone-strada.webp` (di scorta, non in pagina) ← https://www.pexels.com/photo/36519146/
- Indirizzo (Via Angelo Costanzi 98/B, 05018 Orvieto) e orari (lun-ven 9-18): presi dalla scheda Google il 2026-12-15, da confermare con il cliente.
- Email, WhatsApp, social: mancanti.
- Galleria: 8 foto prese dalla scheda Google del cliente. Chiedere l'ok a usarle e, se li ha, gli originali; mostrano campagne di altri marchi (Orsolini, Veneta Cucine, Saxa, Fedeli Michele, Tenuta Morciano, Articoli Termoidraulici, un'ottica): il cliente conferma che si possono mostrare.
- Recensioni: tre recensioni Google (Andrea Petrangeli, Alessio Sforza, Lara Selva), testo come scritto, con solo spazi e apostrofi sistemati e la parte finale tagliata; da far vedere al cliente.
- Blog: nessun articolo. Quando gli articoli sono più di tre serve una pagina «Blog» con l'archivio (impostazione Pagina articoli) e il link dalla sezione.
- Dati legali per il piè di pagina, privacy e cookie: ragione sociale, P.IVA, sede legale, PEC. Mancano tutti.
- Circuito Verde: l'albero dice «Orvieto Scalo, Ciconia e Sferracavallo», ma le tre postazioni del PDF sono a Orvieto Scalo (due) e Sferracavallo. Nella bozza: «tra Orvieto Scalo e Sferracavallo». Da confermare.
- Archivio della rivista: servono i numeri (PDF o link, es. Issuu) e quanti numeri escono l'anno. «Com'è ora» nell'albero fa pensare a un archivio già online: chiedere dove sta. Nella bozza le annate 2005-2025 sono un elenco senza link; il 2026 ha i 12 mesi, tutti ancora senza PDF: servono i 12 PDF del 2026.
- Testi della home e della rivista: dall'albero del cliente, appena riscritti. Da far rileggere.
- Il modulo ha il link «informativa privacy» verso una pagina che nella bozza non c'è (pagine legali al completamento).
- Icona del sito: manca (il logo è orizzontale; serve una versione quadrata del marchio fatta dal cliente o dal suo grafico, non ricavata da noi).
- Pagina «La Rivista», galleria, recensioni Google e sezione blog: aggiunte al sito tipo del listino, da mettere nel preventivo.
- Hosting: http non reindirizza a https (Site Tools → Security → HTTPS Enforce, da accendere). Sul sito SiteGround ha installato anche SiteGround Starter e AI Studio, fuori dallo Stack: decidere con Lara se toglierli.

## Accessi (senza password)
- Dominio: ilvicino.it (del cliente; dettagli a trattativa chiusa)
- Indirizzo temporaneo (cliente con un sito già online, o bozza di trattativa): ilvicino.easymedia-communication.it
- Link di anteprima: https://ilvicino.easymedia-communication.it/?anteprima=cweojd77ngcvursb
- Riga in `agenzia/siti.txt`: aggiunta il 2026-12-04 (sito su gnldm1133, utente u760-ylpuouureco8; cartella ~/www/ilvicino.easymedia-communication.it, senza trattino)
- Link del brief: 
- ID Google Tag Manager: nessuno per ora (bozza): niente tracciamento e niente banner
- Plugin in più approvati: 

## Pubblicazione
- Data: 
- URL: 
