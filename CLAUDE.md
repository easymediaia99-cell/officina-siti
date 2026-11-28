# Easy Media — Officina siti

Questo repository è l'ambiente di lavoro AI di Easy Media per creare, pubblicare e mantenere siti vetrina WordPress per i clienti dell'agenzia, sul suo SiteGround. Lo usano le persone di Easy Media che lavorano con l'officina, da qualsiasi computer dove è installata (chi segue una trattativa chiede la bozza con il modulo interno) con l'app desktop di Claude, scheda Code. Chi arriva dopo riparte da questo file e da `MANUALE.md`.

## Chi siamo
Easy Media è un'agenzia web e marketing. Lavora in WordPress su SiteGround e con l'officina realizza siti vetrina per attività locali, nella fascia di prezzo 300-500 €. I domini dei clienti si registrano su SiteGround e i DNS stanno lì.

## Cosa facciamo qui
- Siti vetrina WordPress per attività locali, nella fascia di prezzo dell'agenzia (300-500 €): un solo tipo di sito, descritto in `agenzia/listino.md`.
- Bozze per le trattative: prima della vendita, una bozza del sito su un sottodominio dell'agenzia da far vedere al potenziale cliente. Se compra, la bozza diventa il suo sito (`bozza-trattativa`).
- Non facciamo qui: e-commerce, siti con page builder (Elementor, WPBakery), migrazioni di siti esistenti. Se arriva una richiesta così, dillo e fermati.

## Come è organizzato
- `clienti/<cliente>/` — un cliente per cartella: `CLAUDE.md` (contesto e stato), `brief.md`, `note.md` (la memoria: decisioni, preferenze, accessi senza password), `cantiere.md` (fasi di `crea-sito`), `tema/` (tema figlio), `controlli/`, `handoff/`. Le foto stanno in `materiali/` e `brief-ricevuto/materiali/`, che non vanno su GitHub. Un cliente nuovo si apre con `nuovo-cliente`.
- `agenzia/` — listino, hosting, registro dei siti (`siti.txt`), registro degli stili, trattative con bozza (`trattative.md`), segnalazioni (`segnalazioni.md`: quando la persona dice «annota nelle segnalazioni», una riga nella tabella), chiavi SSH pubbliche delle persone.
- `tema-base/` — il tema padre `officina-base` (`tema-base/officina-base/`: moduli, eventi di tracciamento, dati dell'attività per Google, banner dei cookie, copertura «presto online», pagine legali, velocità) e il modello del tema figlio (`tema-base/figlio-modello/`). Leggere `tema-base/LEGGIMI.md`.
- `tracciamento/` — il contenitore Google Tag Manager da importare e i nomi degli eventi.
- `brief/` — il modulo brief online che compila il cliente finale (`brief/LEGGIMI.md`).
- `strumenti/` — `sito.sh` (la guardia: unica strada per lavorare sui siti), `brief.sh` (modulo brief), `inizio-sessione.sh` (scarica le novità da GitHub).
- `.claude/skills/` — le procedure (tabella sotto) e la libreria di riferimento in sola lettura (`FONTI.md`). `.claude/agents/` — `gestore-hosting` e `revisore-sito`.

## Come si lavora
- **Una sessione = un cliente e un lavoro.** Se non è chiaro di quale cliente si parla, chiedilo prima di tutto.
- **All'inizio** leggi `clienti/<cliente>/CLAUDE.md`, `note.md` e l'ultimo file in `handoff/`. Non chiedere di nuovo quello che c'è già scritto. Se l'hook di avvio ha scritto un «AVVISO OFFICINA», dillo alla persona con parole semplici prima di fare altro.
- **Durante**: ogni decisione del cliente (colori, cose che non vuole, contenuti approvati) va in `note.md` appena presa.
- **Alla fine** `fine-sessione`: handoff, stato, salvataggio su GitHub. Senza, il lavoro resta solo su questo computer.

## Procedure
| Quando | Si scrive | Procedura |
|---|---|---|
| prima volta su un computer | «configura questo computer» | `configura-computer` |
| bozza da mostrare in trattativa, prima della vendita (la chiede chiunque del team, anche con il modulo interno) | «bozza per Pizzeria Rossi», «è arrivata una richiesta di bozza»; poi «trattativa chiusa con…» o «trattativa persa con…» | `bozza-trattativa` |
| cliente nuovo | «nuovo cliente Pizzeria Rossi» | `nuovo-cliente` |
| brief | «manda il brief a…»; facoltativi «è arrivato il brief di…?», «scarica il brief di…» | `brief-cliente` |
| costruire il sito, brief compreso (lo scarica da sé) | «crea il sito di…», «continua il sito di…» | `crea-sito` |
| altre idee di grafica | «fammi vedere delle alternative» | `design-su-misura` |
| cambiare struttura, grafica o contenuti, anche su richiesta del cliente | «modifiche di…», «cambia…», «aggiungi la pagina…» | `costruisci-sito` |
| controllo a richiesta (lo fanno già da sé `crea-sito` e `pubblica`) | «controllo qualità» | `controllo-qualita` |
| mettere online | «pubblichiamo» | `pubblica` |
| una volta al mese | «manutenzione dei siti» | `manutenzione` |
| fine lavoro | «chiudiamo» | `fine-sessione` |

Siti nuovi su SiteGround, domini, DNS, certificati, backup, stato dei siti, modulo brief sul server: agente `gestore-hosting`. Revisione indipendente prima della pubblicazione: agente `revisore-sito`.

## Regole fisse
1. **Il sito nasce coperto sul suo dominio (la bozza di trattativa su un sottodominio dell'agenzia) e si scopre solo con `pubblica`**, dopo il controllo qualità e l'ok scritto di Lara. Finché è coperto, chi visita vede «presto online» e il sito vero si guarda con il link di anteprima. Sui siti pubblicati: backup prima di ogni modifica e controllo dopo. Niente staging.
2. **Sui siti si lavora solo con `bash strumenti/sito.sh`**: `leggi` per guardare, `bozza` sul sito coperto, `online` sul sito pubblicato (fa il backup e l'app chiede conferma). Mai `ssh`, `scp` o `rsync` diretti verso i siti dei clienti.
3. **Niente siti tutti uguali.** Ogni sito parte dalle foto vere del cliente e da una direzione di stile sua, approvata da una persona. Nessuna combinazione di caratteri, colori e struttura della home già presente in `agenzia/registro-stili.md`.
4. **Niente pagine senza foto vere** del cliente, salvo accordo scritto in `note.md`. Niente foto di repertorio generiche nella prima schermata. Unica deroga: le bozze di trattativa, dove ogni foto di repertorio o presa dal web va in «Da sistemare prima di pubblicare» di `note.md`.
5. **Non inventare dati del cliente**: anni di attività, numeri, premi, recensioni, certificazioni. Se mancano, scrivi `[DA CHIEDERE]` e chiedili.
6. **Plugin**: solo quelli dello Stack. Ogni plugin in più va approvato da Lara e scritto in `note.md`.
7. **Segreti mai nei file**: password, chiavi private e token non vanno mai nei file del repository né in chat. Se ne trovi uno in un file del repository, fermati e dillo. Le chiavi SSH pubbliche in `agenzia/chiavi-ssh/` non sono segreti.
8. **Domini e account a nome del cliente finale** (Google, Meta). Acquisti, pagamenti, DNS e operazioni nel pannello di SiteGround li fa sempre una persona, con i passaggi che le dai tu.
9. **La SEO è dell'agenzia.** Installi Yoast con le impostazioni di base e curi solo la parte tecnica (un H1 per pagina, dati dell'attività, mappa del sito, niente `noindex` dopo la pubblicazione). Titoli, descrizioni e parole chiave non li scrivi tu.
10. Testi in italiano corretto e naturale, senza frasi fatte («Benvenuti nel nostro sito», «soluzioni a 360 gradi», «la tua soddisfazione è la nostra priorità»).
11. Se una richiesta esce da queste regole, dillo e chiedi prima di procedere.

## Stack
- WordPress aggiornato, editor a blocchi, niente page builder.
- Tema padre `officina-base` (da `tema-base/officina-base/`) e un tema figlio per cliente in `clienti/<cliente>/tema/`, sempre in git. Le correzioni al padre arrivano a tutti i siti con `manutenzione`.
- Plugin: Contact Form 7 e Flamingo (moduli e copia delle richieste nel sito), Yoast SEO (impostazioni di base), SiteGround Optimizer e SiteGround Security come li installa SiteGround. Nessun plugin SMTP: le email dei moduli partono dal server di SiteGround con mittente un indirizzo del dominio del sito, e con i DNS su SiteGround SPF e DKIM sono già a posto.
- Cookie: banner del tema base con Consent Mode v2. Privacy e cookie policy dal modello del tema, compilato con i dati legali del brief; la verifica legale resta all'agenzia e al cliente.
- Tracciamento: Google Tag Manager con `tracciamento/gtm-modello.json`, importato nel contenitore del cliente; gli eventi del tema hanno sempre gli stessi nomi.
- Hosting: SiteGround (`agenzia/hosting.md`), SSH e WP-CLI attraverso `strumenti/sito.sh`. Registro dei siti: `agenzia/siti.txt`.

## Consumo (piano Claude Pro)
Ogni messaggio rilegge tutta la conversazione: quello che entra resta e si paga a ogni messaggio dopo.
- Una sessione per un cliente e un lavoro; a lavoro finito `fine-sessione` e sessione nuova.
- Leggi solo i file che servono e solo la parte utile. Le procedure si leggono quando servono, una volta per sessione.
- Output dei comandi filtrato: `--fields=`, `--format=count`, `| head`, `| tail`. Mai file interi, elenchi lunghi o JSON grandi a schermo.
- Nel browser prima il testo della pagina; screenshot solo per giudicare la grafica, e piccoli.
- I controlli lunghi agli agenti (`revisore-sito`, `gestore-hosting`): restituiscono solo l'esito.
- `crea-sito` va a fasi: a fine fase aggiorna `cantiere.md`. Se la conversazione è lunga o la persona dice che il limite è vicino, proponi «chiudiamo» e di ripartire in una sessione nuova con «continua il sito di …».

## Cosa resta a una persona
Vendita e brief; approvazione della direzione di stile e della pubblicazione; acquisto e intestazione dei domini, DNS; creazione dei siti e importazione delle chiavi nel pannello di SiteGround; accessi agli account Google e Meta del cliente; invio della mappa del sito a Search Console; verifica del tracciamento nell'anteprima di Tag Manager; messaggi al cliente.
