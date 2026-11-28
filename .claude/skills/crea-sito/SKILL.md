---
name: crea-sito
description: Il prompt unico — costruisce da zero il sito di un cliente sul suo dominio, coperto da «presto online», partendo dal brief, che scarica da solo - direzione di stile, tema figlio, pagine, testi, foto, modulo, cookie, Yoast di base, Tag Manager - poi controllo qualità, rapporto e messaggio per il cliente con il link di anteprima. Completa anche i siti nati da una bozza di trattativa venduta. Va a fasi segnate in cantiere.md, così si riprende in una sessione nuova. Usala con «crea il sito di…», «continua il sito di…».
---

# Crea sito

## Come funziona
Sei fasi. Lo stato sta in `clienti/<cliente>/cantiere.md` (se manca, copialo da `clienti/_modello/cantiere.md`). Leggilo per primo e riparti dalla prima fase non spuntata: con «continua il sito di…» non si rifà niente di già fatto.

A fine fase: spunta la casella, scrivi una riga su cosa è fatto e cosa resta. Se la conversazione è già lunga o la persona dice che il limite è vicino, proponi «chiudiamo» (`fine-sessione`) e di ripartire in una sessione nuova con «continua il sito di <cliente>».

Comandi pronti in `comandi.md`, in questa cartella: leggi solo la sezione che serve. Sul sito tutto passa da `bash strumenti/sito.sh <cliente> bozza …`.

## Prima di partire
Arrivata l'email «Brief ricevuto», la persona scrive solo «crea il sito di…». Quello che puoi preparare tu lo prepari tu: non mandarla a chiamare altre procedure.
1. **Brief.** Se `clienti/<cliente>/brief.md` non c'è, o `bash strumenti/brief.sh elenco` mostra un invio più recente di quello in `brief-ricevuto/`, segui «Scaricare il brief» di `brief-cliente` (passi 1-6); a sito già iniziato, di' cosa è cambiato. Se il cliente non ha ancora inviato, dillo e fermati (la bozza del modulo si usa solo se la persona lo chiede). Se la persona ti scrive in chat quello che mancava, aggiungilo a `brief.md`. Eccezione: un sito nato da una bozza di trattativa e venduto «come la bozza» non ha bisogno del brief (sezione qui sotto).
2. **Foto** in `clienti/<cliente>/materiali/`. Se la cartella manca (lavoro iniziato su un altro computer): `bash strumenti/brief.sh scarica <cliente>` e il passo 3 di `brief-cliente`.
3. **Sito attuale.** Se il cliente ha già un sito (`online.sito_esiste` o `online.dominio` nel brief), leggilo prima di scrivere: servizi, contatti, orari, testi, storia, persone, logo e foto dell'attività. Quello che il brief non dice si prende da lì, con la fonte in `note.md`; se sito e brief non sono d'accordo, vince il brief. Le immagini con `bash strumenti/scarica-immagini.sh <cliente> sito <indirizzi…>`, solo quelle dell'attività.
4. **Cosa manca.** Con un buco bloccante (foto insufficienti, nome, contatti, dati legali) fermati e dai alla persona il messaggio pronto per il cliente. Le scelte del passo 6 di `brief-cliente` chiedile in un messaggio solo. Il resto non blocca: elencalo in due righe e vai avanti.
5. **Sito su SiteGround.** Riga del cliente in `agenzia/siti.txt` e `bash strumenti/sito.sh <cliente> stato` che risponde. Se no: agente `gestore-hosting`, «nuovo sito su SiteGround per <cliente>», e aspetta che la persona abbia finito nel pannello.

## Se il sito nasce da una bozza di trattativa
`cantiere.md` dice «Origine: bozza di trattativa» e ha le fasi 1-4 spuntate con «(bozza)»; `CLAUDE.md` dice «Fase: venduto» e il percorso scelto. Il sito su SiteGround c'è già (ambiente `provvisorio`): non si rifà. Se la fase è ancora «trattativa», fermati: prima «trattativa chiusa con <cliente>» (`bozza-trattativa`).
- **Con il brief** (più su misura): rifai la fase 1 se il brief chiede uno stile diverso da quello della bozza, altrimenti tienila e aggiungi quello che il brief precisa; nella fase 3 riscrivi i testi con le parole del brief; nella fase 4 metti le foto del brief. Togli la spunta alle fasi che rifai.
- **Come la bozza** (modifiche a parole): le fasi 1-4 restano. Sistema solo quello che c'è in «Da sistemare prima di pubblicare» di `note.md`, con quello che il cliente ha mandato, e scrivi in `brief.md` i dati confermati.
- In tutti e due i casi: l'`email` del cliente in `attivita.json` (da lì il modulo scrive a lui e non più all'agenzia), i dati legali, la riga del registro degli stili senza «(bozza)», poi le fasi 5 e 6 come sempre. A fine fase 6 «Da sistemare prima di pubblicare» è vuota; quello che resta lo chiede il messaggio per il cliente.

## Fase 1 — Direzione di stile
1. Leggi in `brief.md` la parte sullo stile (atmosfera, colori, siti piaciuti, da evitare) e guarda 4-6 foto di `materiali/`, piccole.
2. Leggi `agenzia/registro-stili.md` e `.claude/skills/no-ai-design-slop/SKILL.md`.
3. Scegli una direzione. L'atmosfera del brief dà il punto di partenza (tabella); foto, logo e settore la rendono del cliente. Scrivi: l'idea in una frase legata al cliente («la bottega vista da vicino», non «moderno e pulito»), caratteri per titoli e testo (Google Fonts), palette di 4-5 colori presi anche da foto e logo, ordine delle sezioni della home, un dettaglio distintivo, cosa evita di proposito.
4. Controlla che la combinazione non sia nel registro. Scrivila in `note.md` («Stile scelto») e aggiungi la riga al registro.
5. Se la persona vuole scegliere tra più idee: `design-su-misura`, poi si torna qui.

| Atmosfera nel brief | Punto di partenza | Playbook da leggere (uno) |
|---|---|---|
| essenziale | molto spazio, una sola tinta forte, griglia rigorosa | `agency-grid-layout-minimal` |
| artigianale | toni di terra e carta, foto di mani e lavori | `clean-minimal-beige-light-mode` |
| elegante | serif raffinato, contrasti morbidi, pochi accenti | `editorial-service-booking` |
| deciso | titoli grandi, colori pieni, blocchi scuri netti | `nested-container-clean-agency` |
| classico | struttura chiara, toni sobri, schede ordinate | `nested-container-clean-agency` |
| naturale | foto luminose a tutta pagina, verdi e toni morbidi | `image-first-grid-layout` |

Con due atmosfere la prima comanda e la seconda dà un dettaglio. Per attività su appuntamento (saloni, estetica, studi medici) `editorial-service-booking` va bene con quasi ogni atmosfera. La tabella è un inizio: due clienti con la stessa atmosfera non hanno lo stesso sito. I playbook mostrano esempi in HTML e Tailwind: prendi composizione, tipografia, spaziature e ritmo, e traducili in `theme.json` e CSS del tema, senza Tailwind.

## Fase 2 — Sito coperto e tema
1. `bash strumenti/sito.sh <cliente> stato`.
2. Tema padre `officina-base`: caricalo da `tema-base/officina-base/` se manca o se la versione sul sito è più vecchia (comandi.md § Tema padre), e attivalo.
3. **Subito** `wp officina copertura accendi`, poi `bash strumenti/sito.sh <cliente> esterno`: da fuori si deve vedere «presto online» con `noindex`. Se no, fermati.
4. Tema figlio: se `clienti/<cliente>/tema/` non c'è, copialo da `tema-base/figlio-modello/` (comandi.md § Tema figlio) con slug `<cliente>`. In `theme.json` caratteri, palette, spaziature e stili dei blocchi della direzione scelta, con gli slug del padre (`tema-base/LEGGIMI.md`); in `style.css` solo quello che `theme.json` non fa. Caratteri in locale nel tema.
5. Carica e attiva il figlio. Scrivi `clienti/<cliente>/attivita.json` dal brief e caricalo (comandi.md § Dati dell'attività): servono a copertura, contatti, dati per Google e Tag Manager.
6. Pulizia e impostazioni (comandi.md § Pulizia): contenuti e plugin d'esempio, italiano, fuso orario, permalink.

## Fase 3 — Pagine e testi
1. Pagine secondo `agenzia/listino.md` e le aggiunte nel `CLAUDE.md` del cliente. Quello che il cliente ha segnato nel brief (`contenuti.pagine`: galleria, domande frequenti, pagina del servizio principale) è un'aggiunta del listino: si fa se è tra le aggiunte del `CLAUDE.md` del cliente; se no, chiedilo alla persona nel messaggio del passo 4 di «Prima di partire» e scrivi la risposta in `CLAUDE.md`. Una galleria vuole almeno 6-8 foto del cliente diverse da quelle già in pagina: con meno, rimandala e chiedi le foto nel messaggio per il cliente. Contenuto in blocchi con i pattern del tema, scritto in `clienti/<cliente>/pagine/<slug>.html` e caricato da lì (comandi.md § Pagine). Home come pagina statica; menu come da `tema-base/LEGGIMI.md`.
2. Testi scritti per questo cliente partendo dalle sue parole nel brief: titoli concreti, l'azione principale del brief sempre a portata, frasi brevi. Riferimento: `.claude/skills/copywriting/SKILL.md`. Mai dati inventati: se manca, `[DA CHIEDERE]` e lo segni nel rapporto.
3. Privacy e cookie policy: metti i dati legali del brief in `attivita.json` (`legale`), ricaricalo e crea le pagine dal modello del tema con `wp officina pagine-legali` (comandi.md § Pagine legali). Quello che manca esce `[DA CHIEDERE]`. Ragione sociale e P.IVA vanno nel piè di pagina da sole.

## Fase 4 — Foto
1. Scegli le foto per sezione dalle categorie del brief. Nella prima schermata la foto migliore del cliente, mai di repertorio.
2. Caricale e importale una per una con un testo alternativo descrittivo in italiano (comandi.md § Foto). WordPress crea le misure; per il WebP vale `tema-base/LEGGIMI.md`.
3. Logo e icona del sito, se ci sono.

## Fase 5 — Modulo, cookie, Yoast, Tag Manager
1. **Modulo**: Contact Form 7 e Flamingo, poi il modulo standard del tema con `wp officina modulo` (destinatario: l'email delle richieste in `attivita.json`); campi in più solo se il brief li chiede (comandi.md § Modulo). Le email partono dal server di SiteGround, senza plugin SMTP. Se i DNS del dominio del cliente non stanno su SiteGround, di' alla persona di controllare dopo la pubblicazione che le email del modulo arrivino e non finiscano nello spam.
2. **Cookie**: il banner è nel tema. Controlla che i servizi esterni del brief (mappe, video, recensioni) siano nella cookie policy.
3. **Yoast** installato con le impostazioni di base (comandi.md § Yoast). Titoli e descrizioni li cura l'agenzia: non scriverli.
4. **Tag Manager**: se il brief o `note.md` hanno l'ID GTM del cliente, mettilo in `attivita.json` (`gtm_id`) e ricaricalo. Se non c'è, annotalo: il sito funziona anche senza.

## Fase 6 — Controllo e consegna
1. Link di anteprima: `bash strumenti/sito.sh <cliente> leggi -- wp officina anteprima`. Guarda il sito nel browser a 375 px e a 1440 px, poi correggi.
2. `controllo-qualita` (parte da `wp officina controlla`); prima della prima pubblicazione anche l'agente `revisore-sito`.
3. Rapporto in `clienti/<cliente>/controlli/AAAA-MM-GG-rapporto.md`: cosa c'è, stile scelto, cosa manca (`[DA CHIEDERE]`), esito del controllo.
4. Messaggio per il cliente, che manda la persona: due righe, il link di anteprima, «per ora il sito lo vede solo chi ha questo link», come chiedere le modifiche, cosa ci serve ancora da lui.
5. Aggiorna `note.md`, lo stato in `clienti/<cliente>/CLAUDE.md` e `cantiere.md`. Poi `fine-sessione`.

## Regole
- La copertura si accende prima di ogni contenuto e qui non si spegne: la spegne solo `pubblica`.
- Se `sito.sh` rifiuta un comando `bozza` perché il sito risulta pubblicato, fermati e dillo. Non passare a `online` da solo.
- Prima di comandi che cancellano o sovrascrivono contenuti già approvati, spiega cosa fanno e chiedi.
- Niente plugin fuori dallo Stack senza ok scritto in `note.md`.
- Riferimenti tecnici: `.claude/skills/wp-block-themes`, `wp-patterns`, `wp-wpcli-and-ops`, `wp-performance`.
