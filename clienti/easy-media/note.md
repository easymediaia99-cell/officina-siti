# Note — Easy Media

La memoria del cliente. Si aggiorna appena si decide qualcosa, con la data. Mai password o token.

## Stile scelto
Indicata da Francesco il 2026-12-02 con una specifica scritta per la nuova home (sostituisce «Orbita» e la proposta «Vetrina», non applicata).
- Direzione: «Percorso» — futuristica di taglio editoriale. Easy Media raccontata dal percorso che costruisce per i clienti: creatività social → campagne a pagamento → landing o contatto misurabile, con l'AI dove interviene davvero (idee, varianti, automazioni).
- Caratteri: Space Grotesk 400-600 (titoli ed etichette) / Inter 400-600 (testo), in locale nel tema
- Palette: grafite #16171B (fondo), grafite chiara #202127 (blocchi), avorio #F1ECE2 (testo; fondo delle sezioni chiare), pietra #A8A49B (testo secondario), rosso elettrico #FF3B45 (unico accento, dalla stella del logo: bottoni con testo grafite, segni, una parola nei titoli grandi sullo scuro; sul chiaro mai testo)
- Struttura della home: intestazione con Servizi, Progetti, Metodo, Contatti e invito → apertura scura con titolo e composizione illustrativa reel → annuncio → landing animata → progetti su avorio (pannello e scheda obiettivo/scelta/risultato, alternati) → 4 servizi con esempio → metodo in 4 passaggi su avorio con «Cosa ricevi» ed etichetta AI → contatti con foto uffici e modulo breve
- Dettaglio distintivo: il percorso in tre schermi con lo stesso motivo creativo, il passaggio attivo che si alza e il punto rosso che corre sul filo (fermo con «riduci movimento»)
- Evita: robot, cervelli digitali, neon diffuso, schermate con metriche decorative, foto di repertorio
- Su telefono: invito fisso nella barra in basso («Parliamo del tuo progetto» e «Chiama»)

## Decisioni e preferenze del cliente
- 2026-12-01: sito tipo del listino, nessuna aggiunta (Francesco).
- 2026-12-01: esperienza scritta come «dal 1997», senza numero di anni (Francesco).
- 2026-12-01: Chi siamo con il team del sito attuale, 13 persone con nome, ruolo e foto: confermato aggiornato (Francesco).
- 2026-12-01: atmosfera non indicata, la propone Claude partendo dal logo; serve l'ok di una persona prima della fase 2.
- 2026-12-02: ruoli del team presi dal sito attuale (Cristina «Amministrazione» ricavato dalla descrizione); da far rileggere a Francesco con la bozza.
- 2026-12-02: testi dei servizi riscritti dalle descrizioni del brief, senza aggiunte; «Social Media Ads» = Facebook e Instagram.
- 2026-12-02: grafica più elegante, moderna e futuristica: scelta la direzione «Orbita» al posto di «deciso»; testi e foto restano (Francesco).
- 2026-12-02: chiesto poi uno stile «come apple.com»: preparata l'anteprima `design/d-vetrina.html` (fondo bianco, tutto centrato, barra semitrasparente, foto grande, servizi in riquadri grigi arrotondati, Inter Tight / Inter, rosso scuro #C8102E per bottoni e link). NON ancora approvata né applicata: sul sito resta «Orbita». Da decidere con Francesco; se sì, sostituisce Orbita (note, registro, tema).
- 2026-12-02: nuova home da specifica di Francesco (stile «Percorso», sopra). Aggiunte approvate da Francesco: sezione «Progetti» e sezione «Metodo» in home; menu Servizi, Progetti, Metodo, Contatti con link alle sezioni della home, Chi siamo nel piè di pagina. Servizi in home: Meta e Google Ads, contenuti social e video, creatività con AI, landing page e automazioni (confermati dalla brochure, tranne «creatività con AI»: da confermare). Reputation e Siti web restano nella pagina Servizi.
- 2026-12-02: progetti in home presi dalla brochure dell'agenzia (`materiali/documento-brochure.pdf`): Bolsena Yachting, Discopiù, Mente Autism. Pubblicata una sola metrica, Discopiù +63% di fatturato nel primo anno di collaborazione. Autorizzazione dei nomi e anno da confermare (vedi sotto).
- 2026-12-02: modulo su misura «Parliamo del tuo progetto» (Contact Form 7, ID 34, `modulo.txt`): nome, azienda, email, obiettivo, consenso privacy; arriva a info@easy-media.it con risposta all'indirizzo di chi scrive.
- 2026-12-02 (sera): da seconda specifica di Francesco il sito diventa multipagina, stesso stile «Percorso» con riferimento di ritmo a framedigitalagency.com (solo ritmo, niente testi o grafica copiati). Pagine approvate da Francesco: Home; Servizi con 4 pagine (digital-advertising, social-media-content, ai-automazioni, landing-page-tracciamento); Progetti con un case study per pagina (/progetti/<nome>/, modello `easy-media/case-study` nel tema); Agenzia (era Chi siamo, ID 25, slug `agenzia`); Contatti. Menu: Servizi, Progetti, Agenzia, Contatti. Le pagine si rigenerano con `pagine/genera.py`.
- 2026-12-02: «Reputazione online» e «Siti web ed e-commerce» del brief restano in Servizi come «Facciamo anche», senza pagina propria.
- 2026-12-02: i tre case study sono pubblicati solo dietro la copertura (anteprima) per poterli rivedere; prima di `pubblica` o arrivano autorizzazione e materiali, o vanno messi in bozza.
- Blog, loghi dei clienti, certificazioni e recensioni del sito attuale: nessuna scelta. [DA CHIEDERE] a Lara prima di `pubblica`: con il nuovo sito gli articoli del blog spariscono.

## Dal sito attuale (https://easy-media.it/, letto il 2026-12-01)
- Indirizzo e telefono come nel brief; c'è anche un secondo numero, 0763 300677 (non nel brief).
- Servizi sul sito: Algoritmo esclusivo «Robot AMV T11», Social, Advertising online, Funnel, Siti web, Web analytics. Il brief ne elenca altri: vale il brief.
- Esperienza: il sito dice «20 anni» e «esperienza ventennale»; il brief «27 anni» e apertura 1997.
- Uffici: reparti amministrazione, web marketing, pubblicità, commerciale e strategico.
- Team: 13 persone con nome e ruolo (Tiziano CEO, Claudio COO, Simone, Cristina, Leandro, Letizia, Silvia, Damiano, Francesco, Flavio, Mario, Giorgio, Stefano). Da confermare chi c'è oggi prima di metterlo in Chi siamo.
- Sul sito ci sono anche un blog, loghi dei clienti, certificazioni e recensioni: non fanno parte del sito tipo.
- Foto scaricate in `materiali/`: `foto-uffici-01…04.jpg` (2016×1512, del 2019) e `foto-team-<nome>` (400×400, ritagliate a cerchio).
- `foto-altro-01.webp` del brief è un'immagine di repertorio, non dell'agenzia. `foto-altro-02.webp` è l'ufficio, ma ha in basso a destra il simbolo ✦ tipico delle immagini modificate con l'AI: chiedere se è ritoccata.

## Cose da non fare
- 2026-12-02: tolti i plugin di SiteGround fuori dallo Stack (SG AI Studio, WordPress Starter); restano Optimizer e Security.

## Da sistemare prima di pubblicare
Per i siti nati da una bozza di trattativa: foto di repertorio o prese dal web, dati presi da fonti pubbliche e non confermati dal cliente, dati che mancano. `pubblica` non parte finché qui c'è qualcosa.
- Home, Progetti: conferma scritta che Bolsena Yachting, Discopiù e Mente Autism autorizzano nome e racconto del lavoro sul sito; anno del +63% di Discopiù; fonte e anno di «primo rivenditore in Europa di Hobie Kayak».
- Home, Progetti: creatività vere dei tre lavori (reel, annunci, landing) da mettere al posto dei pannelli tipografici.
- Home, Servizi: confermare che «creatività con AI» (varianti di titolo, testo e immagine) è un'offerta attiva.
- Home, apertura: la composizione (reel, fotogrammi, varianti) è grafica e lo dice nella didascalia; non usa materiali di clienti.
- Case study (Bolsena Yachting, Discopiù, Mente Autism): «Periodo» e periodo dei numeri sono [DA CHIEDERE]; reel, annunci e landing «in attesa del materiale»; nessun video disponibile. Senza autorizzazione e materiali si mettono in bozza prima di pubblicare.
- Agenzia: far rileggere a Francesco chi decide cosa (Silvia art director, Francesco strategia e testi, Simone Google Ads, Damiano Facebook e Instagram, Leandro e Letizia account, Flavio AI, chatbot e automazioni; «quello che l'AI produce lo rivede sempre una persona»).
- Servizi, AI e automazioni: confermare ideazione e varianti creative con AI come offerta dimostrabile (la brochure cita il sistema T11, chatbot e automazioni).
- Metadati: titoli distinti per pagina; descrizioni e titoli SEO li scrive l'agenzia in Yoast (non ancora installato, fase 5).

## Accessi (senza password)
- Dominio: [DA CHIEDERE]
- Link del brief (creato il 2026-12-01): https://brief.easymedia-communication.it/?c=a2b3474c7b94fc0c2512643361531c30
- Indirizzo temporaneo (cliente con un sito già online, o bozza di trattativa): https://demo.easymedia-communication.it (sito SiteGround a sé, creato il 2026-12-02; un primo tentativo era un sottodominio dentro il sito del brief: da verificare che sia stato tolto da Site Tools del brief)
- Link di anteprima: https://demo.easymedia-communication.it/?anteprima=laetpy4uurf98qht
- Riga in `agenzia/siti.txt`: aggiunta il 2026-12-02 (ambiente provvisorio)
- Link del brief: 
- ID Google Tag Manager: 
- Modulo dei contatti: Contact Form 7, ID 34 (`officina_modulo_id`)
- Plugin in più approvati: 

## Pubblicazione
- Data: 
- URL: 
