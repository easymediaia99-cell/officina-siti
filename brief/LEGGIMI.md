# Modulo brief

La pagina che il cliente finale compila prima che si costruisca il suo sito: chi è, servizi, contatti e orari, dove è già online, stile, foto e logo, pagine e testi, dati legali. Funziona da telefono, salva da sola e si riprende dallo stesso link anche da un altro dispositivo. Quando il cliente invia, all'agenzia arriva un avviso email e l'agente scarica tutto nella cartella del cliente (procedura `brief-cliente`).

Nessun database e nessun servizio esterno: HTML, CSS, JavaScript e un file PHP, sull'hosting dell'agenzia.

## Come è fatto
```
brief/
├── public_html/        → la cartella pubblica del sottodominio (es. brief.agenzia.it)
│   ├── index.html      il modulo (10 passi)
│   ├── stile.css       aspetto; il colore principale arriva da config.json
│   ├── modulo.js       passi, salvataggio, foto alleggerite prima dell'invio, riepilogo
│   ├── api.php         ricevitore: bozze, file, invio, avviso email
│   ├── esempio.js      dati di un'attività inventata, solo per la dimostrazione
│   ├── bozza.html      modulo interno «Richiesta di bozza», solo per il team (con bozza.js)
│   ├── richiesta.php   ricevitore delle richieste di bozza
│   └── .htaccess       niente elenco file né indicizzazione, intestazioni di sicurezza
├── strumenti/link.php  crea, elenca, chiude i link personali (solo da SSH)
├── dati/               FUORI dalla cartella pubblica: config.json, link.json, squadra.json, brief/<cliente>/, richieste/<id>/
└── esempio-config.json modello di dati/config.json
```

Sul server, per ogni cliente, `dati/brief/<cliente>/` contiene `bozza.json` (l'ultima versione salvata), `materiali.json` e `materiali/` (logo, foto, documenti con nome casuale), e un `inviato-AAAAMMGG-HHMMSS.json` per ogni invio. Vale sempre l'ultimo invio.

## Installazione su SiteGround (la fa l'agente `gestore-hosting`, una volta)
1. Su SiteGround un sito separato per il modulo, per esempio `brief.<dominio-agenzia>`. Separato dal sito dell'agenzia, così la chiave SSH dell'officina non entra nel sito principale.
2. Importare le chiavi di `agenzia/chiavi-ssh/` nel sito (Site Tools → Devs → SSH Keys Manager) e aggiungere la riga `_brief|brief|<host>|<utente>|18765|~/www/<dominio>/public_html` in `agenzia/siti.txt`.
3. Compilare `esempio-config.json` (nome e colore dell'agenzia, `url_modulo`, link all'informativa privacy, `email_notifica` chi riceve l'avviso, `email_mittente` un indirizzo del dominio dell'agenzia, domanda sul prodotto dell'agenzia se c'è) e mettere il logo in `public_html/` (es. `logo.svg`).
4. `bash strumenti/brief.sh installa` dalla cartella dell'officina: copia `public_html/` nella cartella pubblica, `strumenti/` e una cartella `dati/` accanto a `public_html` (non dentro), e scrive `dati/config.json` da `esempio-config.json` se non c'è già. Si rifiuta se `esempio-config.json` ha ancora segnaposto.
5. Prova: `php strumenti/link.php nuovo prova "Prova"`, aprire il link, caricare una foto, inviare, controllare che arrivi l'email, poi `php strumenti/link.php chiudi prova` e cancellare `dati/brief/prova/`.
6. Richiesta di bozza: `bash strumenti/brief.sh squadra`, aprire il link, inviare una richiesta di prova con una foto, controllare che arrivi l'email «Richiesta di bozza», poi cancellare `dati/richieste/<id>/`. Il link va alla persona, che lo gira al team.

## Uso di tutti i giorni
- **Nuovo link**: `php strumenti/link.php nuovo <cliente> "<Nome attività>"`. Il nome del cliente è quello della sua cartella nell'officina. Se ha già un link attivo, lo stesso comando lo ristampa.
- **Chi ha inviato**: `php strumenti/link.php elenco`.
- **Scaricare**: la procedura `brief-cliente` copia `dati/brief/<cliente>/` in `clienti/<cliente>/brief-ricevuto/` e scrive `brief.md`.
- **Chiudere**: a sito pubblicato, `php strumenti/link.php chiudi <cliente>` e si cancella la cartella del cliente sul server: i dati restano nel repository dell'officina, sul server non servono più.

## Richiesta di bozza (uso interno)
Una pagina breve per chi segue una trattativa: nome dell'attività, settore, città, chi la chiede; facoltativi sito attuale, profili, cosa ha detto il cliente, gusti, logo e fino a 15 foto (ridotte nel telefono prima di partire). Serve alla procedura `bozza-trattativa`.
- **Link del team**: `bash strumenti/brief.sh squadra` lo stampa (lo crea la prima volta). È uno solo per tutta l'agenzia, senza scadenza. `bash strumenti/brief.sh squadra nuovo` cambia il codice e il link vecchio smette di funzionare.
- **All'invio**: la richiesta va in `dati/richieste/<data-ora>-<attività>/` e parte l'avviso «Richiesta di bozza: …» a `email_notifica`, con la frase da scrivere in Claude.
- **Scaricare**: `bash strumenti/brief.sh richieste` elenca quelle arrivate; `bash strumenti/brief.sh scarica-richiesta <id> <cliente>` le porta in `clienti/<cliente>/richiesta-bozza.json` e `materiali/`, poi le cancella dal server.
- Al massimo 30 invii l'ora per tutto il team. Un link sbagliato riceve solo «Link non valido».
- Prova in locale: `php strumenti/link.php squadra` e si apre il link stampato (con il server di prova della dimostrazione).

## Privacy
- Nella pagina c'è il link all'informativa dell'agenzia e il consenso è obbligatorio per inviare. L'informativa deve citare il modulo brief e il tempo di conservazione.
- I dati stanno fuori dalla cartella pubblica; le anteprime delle foto si vedono solo con il link personale; i file SVG e i documenti non vengono mai mostrati dal server.
- Ogni link accetta al massimo 900 richieste l'ora e 60 file da 15 MB (modificabili in `config.json`). Le foto vengono ridotte a 2400 px nel browser prima di partire, quindi pesano poco anche dal telefono.

## Dimostrazione in locale
Dalla cartella `brief/`:
```bash
php -S 127.0.0.1:8095 -t public_html
```
- `http://127.0.0.1:8095/?demo=1` — tutto nel browser; all'invio scarica `brief.json`.
- `…/?demo=1&esempio=1&nome=Trattoria%20Il%20Ponte` — precompilato con l'attività inventata; `&passo=6` apre un passo preciso.
- Con il server reale in locale: `php strumenti/link.php nuovo prova "Prova"` e si apre il link stampato. Serve un `dati/config.json` (copiare `esempio-config.json`).
- Aprendo `public_html/index.html` direttamente dal disco funziona in modalità dimostrazione, senza salvataggio sul server.

## Formato del brief inviato (versione 1)
Chiavi principali: `meta` (cliente, nome, date), `compilato_da`, `attivita`, `servizi` (`elenco` con `nome`, `descrizione`, `prezzo`, `principale`; `azione`), `contatti` (`sede`, `indirizzo`, `telefono`, `whatsapp_uso`, `email_richieste`, `orari.<lun…dom>` con `stato`, `dalle1`, `alle1`, `dalle2`, `alle2`; `solo_appuntamento`), `online` (`sito_esiste`, `dominio`, `email_dominio`, `social`, `scheda_google`, `prodotto_agenzia`), `stile` (`logo_assente`, `colori_scelta`, `colore_1…3`, `atmosfera`, `siti_piaciuti`, `da_evitare`), `materiali` (`file` con `id`, `nome`, `tipo` logo/foto/documento, `categoria`; `stock_ok`, `video`), `contenuti` (`pagine`, `testi`, `storia`, `team`, `faq`, `testimonianze`, `lingue`), `legale` (`ragione_sociale`, `piva`, `codice_fiscale`, `sede_legale`, `pec`, `email_privacy`, `rea`, `servizi_esterni`, `pubblicita`, `gtm_id`, `ga4_id`, `meta_pixel_id`), `note_finali`, `consenso_privacy`. I campi non compilati non compaiono.
